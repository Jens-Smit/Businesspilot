<?php

namespace App\Messenger\Handler;

use App\Entity\VoiceSession;
use App\Enum\VoiceSessionStatus;
use App\Message\ProcessVoiceInputMessage;
use App\Repository\VoiceSessionRepository;
use App\Service\Voice\SpeechToTextInterface;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/**
 * Transkribiert eine Sprachsitzung asynchron im Worker.
 * Audio-Rohdaten werden nach der Transkription geloescht (Retention-Policy);
 * das Transkript bleibt zur Pruefung gespeichert, bevor es als Nachricht gesendet wird.
 */
#[AsMessageHandler]
final readonly class ProcessVoiceInputMessageHandler
{
    public function __construct(
        private VoiceSessionRepository $sessions,
        private EntityManagerInterface $em,
        private SpeechToTextInterface $speechToText,
        private LoggerInterface $logger,
    ) {
    }

    public function __invoke(ProcessVoiceInputMessage $message): void
    {
        $session = $this->sessions->find($message->voiceSessionId);
        if (!$session instanceof VoiceSession) {
            $this->logger->warning('Sprach-Nachricht für unbekannte Sitzung verworfen.', ['voiceSessionId' => $message->voiceSessionId]);

            return;
        }

        if (VoiceSessionStatus::Recorded !== $session->status) {
            $this->logger->info('Sprachsitzung nicht (mehr) aufgezeichnet, Transkription verworfen.', ['voiceSessionId' => $session->id, 'status' => $session->status->value]);

            return;
        }

        $session->status = VoiceSessionStatus::Processing;
        $this->em->flush();

        $audioPath = $session->audioFile;
        try {
            $transcript = null !== $audioPath && null !== $session->mimeType
                ? $this->speechToText->transcribe($audioPath, $session->mimeType)
                : '';
            if ('' === trim($transcript)) {
                throw new \RuntimeException('Die Transkription lieferte kein Ergebnis.');
            }

            $session->transcript = trim($transcript);
            $session->status = VoiceSessionStatus::Transcribed;
            $session->transcribedAt = new \DateTimeImmutable();
        } catch (\Throwable $e) {
            $session->status = VoiceSessionStatus::Failed;
            $this->logger->error('Transkription fehlgeschlagen: '.$e->getMessage(), ['voiceSessionId' => $session->id]);
        } finally {
            // Audio-Rohdaten immer loeschen (Retention-Policy), auch im Fehlerfall
            if (null !== $audioPath && is_file($audioPath)) {
                @unlink($audioPath);
            }
            $session->audioFile = null;
            $this->em->flush();
        }
    }
}
