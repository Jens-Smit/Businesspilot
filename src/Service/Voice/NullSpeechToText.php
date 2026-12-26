<?php

namespace App\Service\Voice;

/**
 * Standard-Adapter, wenn kein STT-Anbieter konfiguriert ist.
 * Die Sprachpipeline bleibt damit vollstaendig testbar und die Fehlermeldung
 * ist fuer den Benutzer nachvollziehbar; ein echter Anbieter wird als
 * Service mit dem Interface SpeechToTextInterface angebunden.
 */
final class NullSpeechToText implements SpeechToTextInterface
{
    public function transcribe(string $audioPath, string $mimeType): string
    {
        throw new \RuntimeException('Kein Spracherkennungs-Anbieter konfiguriert (STT_ADAPTER in .env.local setzen und als Service registrieren). Der Textchat bleibt voll nutzbar.');
    }
}
