<?php

namespace App\Tests\Functional;

use App\Entity\Meeting;
use App\Enum\MeetingStatus;
use App\Message\ModerateMeetingMessage;
use App\Repository\AgentEventRepository;
use App\Repository\MeetingMessageRepository;
use App\Repository\MeetingParticipantRepository;
use App\Repository\MeetingRepository;
use App\Tests\Support\AuthenticatedClientTrait;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * E2E: Meeting anlegen, starten, Nachricht senden (asynchron vorgemerkt),
 * pausieren, fortsetzen und abbrechen - alles persistent mit Event-Historie.
 */
final class MeetingFlowTest extends WebTestCase
{
    use AuthenticatedClientTrait;



    private function meetingStatusInDb(int $meetingId): string
    {
        $connection = static::getContainer()->get('doctrine.dbal.default_connection');

        return (string) $connection->fetchOne('SELECT status FROM meeting WHERE id = ?', [$meetingId]);
    }

    private function countQueuedAsync(): int
    {
        $connection = static::getContainer()->get('doctrine.dbal.default_connection');

        return (int) $connection->fetchOne('SELECT COUNT(*) FROM messenger_messages WHERE queue_name = ?', ['async']);
    }

    public function testFullMeetingLifecycle(): void
    {
        $client = static::createClient();
        $client->followRedirects(true);
        $user = $this->loginTestUser($client);
        $title = 'Vertriebsanalyse '.uniqid();

        $connection = static::getContainer()->get('doctrine.dbal.default_connection');
        if ($connection->createSchemaManager()->tablesExist(['messenger_messages'])) {
            $connection->executeStatement('DELETE FROM messenger_messages WHERE queue_name = ?', ['async']);
        }

        // 1. Anlegen ueber die UI
        $crawler = $client->request('GET', '/meetings');
        self::assertResponseIsSuccessful();
        $token = $crawler->filter('input[name="_token"]')->attr('value');

        $client->request('POST', '/meetings', [
            '_token' => $token,
            'title' => $title,
            'goal' => 'Die groessten Schwachstellen im Vertriebsprozess identifizieren.',
        ]);
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', $title);

        $meetings = static::getContainer()->get(MeetingRepository::class);
        $meeting = $meetings->findOneBy(['title' => $title]);
        self::assertNotNull($meeting);
        self::assertSame(MeetingStatus::Created, $meeting->status);
        self::assertSame($user->id, $meeting->createdBy->id);

        // Teilnehmer: Ersteller + Moderator
        $participants = static::getContainer()->get(MeetingParticipantRepository::class);
        $keys = array_map(static fn ($p) => $p->participantKey, $participants->findBy(['meeting' => $meeting]));
        self::assertContains('user:'.$user->id, $keys);
        self::assertContains('moderator', $keys);

        // 2. Starten (plant Moderation asynchron ein)
        $showPath = '/meetings/'.$meeting->id;
        $crawler = $client->request('GET', $showPath);
        $token = $crawler->filter('form[action="'.$showPath.'/start"] input[name="_token"]')->attr('value');
        $client->request('POST', $showPath.'/start', ['_token' => $token]);
        self::assertResponseIsSuccessful();

        self::assertSame(MeetingStatus::Running->value, $this->meetingStatusInDb((int) $meeting->id));

        // Async-Queue: Der Start muss eine Moderations-Nachricht in den
        // Doctrine-Transport geschrieben haben (Transport-Tabelle, keine KI-Ausfuehrung im Test).
        $queued = $this->countQueuedAsync();
        self::assertGreaterThanOrEqual(1, $queued, 'Nach dem Start muss eine Moderations-Nachricht asynchron vorliegen.');

        // 3. Nutzer-Nachricht senden (erneute Moderation)
        $crawler = $client->request('GET', $showPath);
        $token = $crawler->filter('form[action="'.$showPath.'/messages"] input[name="_token"]')->attr('value');
        $client->request('POST', $showPath.'/messages', [
            '_token' => $token,
            'content' => 'Bitte fokussiert zuerst auf die Antwortraten.',
        ]);
        self::assertResponseIsSuccessful();

        $messages = static::getContainer()->get(MeetingMessageRepository::class);
        $thread = $messages->findThread($meeting);
        self::assertCount(1, $thread);
        self::assertSame('Bitte fokussiert zuerst auf die Antwortraten.', $thread[0]->content);

        // 4. Pause -> Fortsetzen
        $crawler = $client->request('GET', $showPath);
        $token = $crawler->filter('form[action="'.$showPath.'/pause"] input[name="_token"]')->attr('value');
        $client->request('POST', $showPath.'/pause', ['_token' => $token]);
        self::assertSame(MeetingStatus::Paused->value, $this->meetingStatusInDb((int) $meeting->id));

        $crawler = $client->request('GET', $showPath);
        $token = $crawler->filter('form[action="'.$showPath.'/resume"] input[name="_token"]')->attr('value');
        $client->request('POST', $showPath.'/resume', ['_token' => $token]);
        self::assertSame(MeetingStatus::Running->value, $this->meetingStatusInDb((int) $meeting->id));

        // 5. Abbrechen: Nachricht an beendetes Meeting ist nicht moeglich
        $crawler = $client->request('GET', $showPath);
        $token = $crawler->filter('form[action="'.$showPath.'/cancel"] input[name="_token"]')->attr('value');
        $client->request('POST', $showPath.'/cancel', ['_token' => $token]);
        self::assertSame(MeetingStatus::Cancelled->value, $this->meetingStatusInDb((int) $meeting->id));

        $crawler = $client->request('GET', $showPath);
        self::assertCount(0, $crawler->filter('form[action="'.$showPath.'/messages"]'));

        // 6. Events persistent mit fortlaufender Sequenz
        $events = static::getContainer()->get(AgentEventRepository::class);
        $byMeeting = $events->findBy(['meeting' => $meeting], ['sequence' => 'ASC']);
        $sequences = array_map(static fn ($e) => $e->sequence, $byMeeting);
        self::assertSame($sequences, array_values(array_unique($sequences)), 'Sequenzen muessen eindeutig sein.');
        self::assertNotEmpty($byMeeting);
    }
}
