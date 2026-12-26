<?php

namespace App\Service\Voice;

/**
 * Adapter fuer Speech-to-Text (Transkription von Meeting-Audio).
 * Die Meeting-Domain bleibt unabhaengig vom konkreten Anbieter.
 */
interface SpeechToTextInterface
{
    /**
     * @param string $audioPath Pfad zur temporären Audiodatei
     *
     * @return string Transkript als Klartext
     *
     * @throws \RuntimeException wenn die Transkription fehlschlägt
     */
    public function transcribe(string $audioPath, string $mimeType): string;
}
