<?php

namespace App\Tests\Functional;

use App\Entity\Meeting;
use App\Repository\MeetingRepository;
use App\Service\Meeting\MeetingService;
use App\Tests\Support\AuthenticatedClientTrait;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Realtime-/API-Endpunkte des Meetings: Event-Replay (Datenbank ist die
 * Wahrheit), HTML-Updates und Zugriffschutz fremder Meetings.
 */
final class MeetingApiTest extends WebTestCase
{
    use AuthenticatedClientTrait;

    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
    }

    public function testEventsReplayWithAfterCursor(): void
    {
        $user = $this->loginTestUser($this->client);
        $meeting = $this->createMeeting($user);

        $this->client->request('GET', '/meetings/'.$meeting->id.'/events');
        self::assertResponseIsSuccessful();
        $data = json_decode((string) $this->client->getResponse()->getContent(), true);
        self::assertNotEmpty($data['events'], 'Meeting-Events muessen replaybar sein.');

        $last = end($data['events']);
        self::assertSame('meeting.created', $data['events'][0]['type']);
        self::assertGreaterThan(0, $last['sequence']);

        // after-Cursor: nur neuere Events
        $this->client->request('GET', '/meetings/'.$meeting->id.'/events?after='.$last['sequence']);
        $data = json_decode((string) $this->client->getResponse()->getContent(), true);
        self::assertSame([], $data['events']);
    }

    public function testUpdatesReturnsThreadAndTaskHtml(): void
    {
        $user = $this->loginTestUser($this->client);
        $meeting = $this->createMeeting($user);

        $this->client->request('GET', '/meetings/'.$meeting->id.'/updates');
        self::assertResponseIsSuccessful();
        $data = json_decode((string) $this->client->getResponse()->getContent(), true);
        self::assertArrayHasKey('thread', $data);
        self::assertArrayHasKey('tasks', $data);
        self::assertArrayHasKey('status', $data);
        self::assertSame('created', $data['status']);
    }

    public function testForeignMeetingAccessIsDenied(): void
    {
        $owner = $this->loginTestUser($this->client);
        $meeting = $this->createMeeting($owner);

        // Neuen, anderen Benutzer anlegen und einloggen
        $container = static::getContainer();
        $users = $container->get(\App\Repository\UserRepository::class);
        $hasher = $container->get(\Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface::class);
        $other = new \App\Entity\User();
        $other->email = 'intruder-'.uniqid().'@example.com';
        $other->name = 'Intruder';
        $other->password = $hasher->hashPassword($other, 'passwort-1234');
        $em = $container->get('doctrine')->getManager();
        $em->persist($other);
        $em->flush();
        $this->client->loginUser($other);

        foreach (['/events', '/updates', '/stream'] as $suffix) {
            $this->client->request('GET', '/meetings/'.$meeting->id.$suffix);
            self::assertSame(403, $this->client->getResponse()->getStatusCode(), 'Fremdes Meeting darf nicht lesbar sein: '.$suffix);
        }
        self::assertNotSame($other->id, $users->find($owner->id)->id);
    }

    private function createMeeting(\App\Entity\User $user): Meeting
    {
        $meeting = static::getContainer()->get(MeetingService::class)
            ->create($user, 'API-Test '.uniqid(), 'Ziel des API-Tests');

        return $meeting;
    }
}
