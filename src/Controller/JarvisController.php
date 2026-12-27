<?php

namespace App\Controller;

use App\Entity\VoiceSession;
use App\Service\Ai\JarvisResponder;
use App\Service\Voice\SpeechToTextInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/jarvis')]
final class JarvisController extends AbstractController
{
    #[Route('/ask', name: 'app_jarvis_ask', methods: ['POST'])]
    public function ask(Request $request, JarvisResponder $jarvis, SpeechToTextInterface $stt): Response
    {
        set_time_limit(0);

        if (!$this->isCsrfTokenValid('jarvis', (string) $request->request->get('_token'))) {
            return $this->json(['error' => 'Ungültiges Token.'], 403);
        }

        $question = trim((string) $request->request->get('message', ''));

        $file = $request->files->get('audio');
        if ($file instanceof UploadedFile) {
            $mimeType = strtolower((string) $file->getClientMimeType());
            if (str_starts_with(strtolower((string) $file->getMimeType()), 'text/') || !\in_array($mimeType, VoiceSession::ALLOWED_MIME, true)) {
                return $this->json(['error' => 'Ungültiges Audioformat.'], 415);
            }
            if ($file->getSize() > VoiceSession::MAX_BYTES) {
                return $this->json(['error' => 'Aufnahme zu groß (maximal 5 MiB).'], 413);
            }

            try {
                $question = $stt->transcribe($file->getPathname(), $mimeType);
            } catch (\RuntimeException $e) {
                return $this->json(['error' => $e->getMessage()], 422);
            }
        }

        if ('' === $question) {
            return $this->json(['error' => 'Bitte stelle eine Frage oder sprich eine Nachricht ein.'], 422);
        }

        try {
            $answer = $jarvis->ask($question);
        } catch (\RuntimeException $e) {
            return $this->json(['error' => $e->getMessage()], 422);
        }

        return $this->json(['question' => $question, 'answer' => $answer]);
    }
}
