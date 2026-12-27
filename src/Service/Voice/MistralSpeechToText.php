<?php

namespace App\Service\Voice;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class MistralSpeechToText implements SpeechToTextInterface
{
    private const ENDPOINT = 'https://api.mistral.ai/v1/audio/transcriptions';
    private const EXTENSIONS = [
        'audio/webm' => 'webm',
        'audio/ogg' => 'ogg',
        'audio/wav' => 'wav',
        'audio/mpeg' => 'mp3',
        'audio/mp4' => 'm4a',
        'video/webm' => 'webm',
    ];

    public function __construct(
        private readonly HttpClientInterface $httpClient,
        #[Autowire('%app.mistral_api_key%')]
        private readonly string $apiKey,
        #[Autowire('%app.stt_model%')]
        private readonly string $model,
        #[Autowire('%app.stt_language%')]
        private readonly string $language,
        private readonly string $endpoint = self::ENDPOINT,
    ) {
    }

    public function transcribe(string $audioPath, string $mimeType): string
    {
        if ('' === trim($this->apiKey)) {
            throw new \RuntimeException('MISTRAL_API_KEY ist nicht gesetzt – die Sprach-Transkription ist nicht konfiguriert. Der Textchat bleibt voll nutzbar.');
        }
        if (!is_file($audioPath)) {
            throw new \RuntimeException('Die Audiodatei wurde nicht gefunden.');
        }

        $extension = self::EXTENSIONS[strtolower($mimeType)] ?? 'audio';
        $tempPath = tempnam(sys_get_temp_dir(), 'stt_');
        if (false === $tempPath) {
            throw new \RuntimeException('Temporäre Datei konnte nicht angelegt werden.');
        }

        $uploadPath = $tempPath.'.'.$extension;
        if (!@rename($tempPath, $uploadPath) || !@copy($audioPath, $uploadPath)) {
            @unlink($tempPath);
            @unlink($uploadPath);

            throw new \RuntimeException('Die Audiodatei konnte nicht für den Upload vorbereitet werden.');
        }

        $stream = fopen($uploadPath, 'r');
        if (false === $stream) {
            @unlink($uploadPath);

            throw new \RuntimeException('Die Audiodatei konnte nicht gelesen werden.');
        }

        $body = [
            'model' => trim($this->model),
            'file' => $stream,
        ];
        if ('' !== trim($this->language)) {
            $body['language'] = trim($this->language);
        }

        try {
            $response = $this->httpClient->request('POST', $this->endpoint, [
                'headers' => [
                    'Authorization' => 'Bearer '.trim($this->apiKey),
                    'Accept' => 'application/json',
                ],
                'body' => $body,
                'timeout' => 120.0,
            ]);

            $statusCode = $response->getStatusCode();
            if (200 !== $statusCode) {
                throw new \RuntimeException('Mistral-Transkription fehlgeschlagen (HTTP '.$statusCode.'): '.mb_substr($response->getContent(false), 0, 300));
            }

            $data = $response->toArray();
        } catch (TransportExceptionInterface $e) {
            throw new \RuntimeException('Mistral-API nicht erreichbar: '.$e->getMessage(), 0, $e);
        } finally {
            fclose($stream);
            @unlink($uploadPath);
        }

        $text = trim((string) ($data['text'] ?? ''));
        if ('' === $text) {
            throw new \RuntimeException('Die Transkription ist leer – ggf. wird das Audioformat nicht unterstützt oder die Aufnahme enthält keine Sprache.');
        }

        return $text;
    }
}
