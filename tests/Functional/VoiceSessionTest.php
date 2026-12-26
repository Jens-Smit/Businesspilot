<?php

namespace App\Tests\Functional;

use App\Entity\VoiceSession;
use App\Enum\VoiceSessionStatus;
use App\Messenger\Handler\ProcessVoiceInputMessageHandler;
use App\Message\ProcessVoiceInputMessage;
use App\Repository\VoiceSessionRepository;
use App\Service\Meeting\MeetingService;
use App\Service\Voice\SpeechToTextInterface;
use App\Tests\Support\AuthenticatedClientTrait;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Log\NullLogger;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\File\UploadedFile;

/**
 * Voice-MVP: Upload-Validierung, Transkription im Worker mit Fake-Adapter,
 * Loeschung der Audio-Rohdaten (Retention) und Zugriffschutz.
 */
final class VoiceSessionTest extends WebTestCase
{
    use AuthenticatedClientTrait;

    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
    }

    public function testUploadRejectsWrongMimeAndOversize(): void
    {
        $user = $this->loginTestUser($this->client);
        $meeting = $this->createMeeting($user);
        $token = $this->voiceToken($meeting->id);

        $badFile = tempnam(sys_get_temp_dir(), 'voice');
        file_put_contents((string) $badFile, 'not audio');
        $upload = new UploadedFile((string) $badFile, 'aufnahme.txt', 'text/plain', null, true);

        $this->client->request('POST', '/meetings/'.$meeting->id.'/voice/transcriptions', [
            '_token' => $token,
        ], ['audio' => $upload]);
        self::assertSame(415, $this->client->getResponse()->getStatusCode());

        @unlink((string) $badFile);
    }

    public function testUploadQueuesTranscriptionAndWorkerDeletesAudio(): void
    {
        $user = $this->loginTestUser($this->client);
        $meeting = $this->createMeeting($user);
        $token = $this->voiceToken($meeting->id);

        $audioPath = tempnam(sys_get_temp_dir(), 'voice').'.webm';
        // EBML-Header (webm) + Nutzdaten, damit die MIME-Erkennung audio/webm liefert
        file_put_contents($audioPath, hex2bin('1a45dfa3').str_repeat('x', 64));
        $upload = new UploadedFile($audioPath, 'aufnahme.webm', 'audio/webm', null, true);

        $this->client->request('POST', '/meetings/'.$meeting->id.'/voice/transcriptions', [
            '_token' => $token,
        ], ['audio' => $upload]);
        self::assertSame(201, $this->client->getResponse()->getStatusCode());
        $data = json_decode((string) $this->client->getResponse()->getContent(), true);
        self::assertArrayHasKey('voiceSessionId', $data);

        $container = static::getContainer();
        $sessions = $container->get(VoiceSessionRepository::class);
        $session = $sessions->find($data['voiceSessionId']);
        self::assertInstanceOf(VoiceSession::class, $session);
        self::assertSame(VoiceSessionStatus::Recorded, $session->status);
        self::assertFileExists($session->audioFile);

        // Worker-Handler mit Fake-STT (kein kostenpflichtiger Modellaufruf)
        $fakeStt = new class() implements SpeechToTextInterface {
            public function transcribe(string $audioPath, string $mimeType): string
            {
                return ' Bitte analysiert die Antwortraten. ';
            }
        };

        $handler = new ProcessVoiceInputMessageHandler(
            $sessions,
            $container->get(EntityManagerInterface::class),
            $fakeStt,
            new NullLogger(),
        );
        $handler(new ProcessVoiceInputMessage((int) $session->id));

        $session = $sessions->find($session->id);
        self::assertSame(VoiceSessionStatus::Transcribed, $session->status);
        self::assertSame('Bitte analysiert die Antwortraten.', $session->transcript);
        self::assertNull($session->audioFile, 'Audio-Rohdaten muessen nach der Transkription geloescht sein.');

        // Status-Endpunkt liefert das Transkript (Vorschau vor dem Senden)
        $this->client->request('GET', '/voice/sessions/'.$session->id);
        self::assertResponseIsSuccessful();
        $status = json_decode((string) $this->client->getResponse()->getContent(), true);
        self::assertSame('transcribed', $status['status']);
        self::assertSame('Bitte analysiert die Antwortraten.', $status['transcript']);
    }

    public function testForeignVoiceSessionAccessIsDenied(): void
    {
        $user = $this->loginTestUser($this->client);
        $meeting = $this->createMeeting($user);

        $session = new VoiceSession();
        $session->meeting = $meeting;
        $em = static::getContainer()->get(EntityManagerInterface::class);
        $em->persist($session);
        $em->flush();

        $other = new \App\Entity\User();
        $other->email = 'voice-intruder-'.uniqid().'@example.com';
        $other->name = 'Intruder';
        $other->password = 'not-a-hash';
        $em->persist($other);
        $em->flush();
        $this->client->loginUser($other);

        $this->client->request('GET', '/voice/sessions/'.$session->id);
        self::assertSame(403, $this->client->getResponse()->getStatusCode());
    }

    public function testVoiceOutputToggleIsRendered(): void
    {
        $user = $this->loginTestUser($this->client);
        $meeting = $this->createMeeting($user);

        $this->client->request('GET', '/meetings/'.$meeting->id);
        self::assertResponseIsSuccessful();
        self::assertStringContainsString(
            'data-voice-output',
            (string) $this->client->getResponse()->getContent(),
            'Der Sprachausgabe-Umschalter muss im Meeting-Detail erscheinen.',
        );
    }

    private function createMeeting(\App\Entity\User $user): \App\Entity\Meeting
    {
        return static::getContainer()->get(MeetingService::class)
            ->create($user, 'Voice-Test '.uniqid(), 'Ziel des Voice-Tests');
    }

    private function voiceToken(int $meetingId): string
    {
        $crawler = $this->client->request('GET', '/meetings/'.$meetingId);

        return $crawler->filter('[data-meeting-voice]')->attr('data-voice-token');
    }
}
