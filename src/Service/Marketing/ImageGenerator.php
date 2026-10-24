<?php

namespace App\Service\Marketing;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Erzeugt Beitragsbilder ueber die kostenlose Pollinations-API
 * (https://image.pollinations.ai, kein API-Key noetig) und speichert
 * sie unter public/uploads/marketing/ fuer die Vorschau und den
 * Upload beim Veroeffentlichen (Blog-Titelbild, LinkedIn-Bild).
 */
final class ImageGenerator
{
    public function __construct(
        #[Autowire(service: 'marketing.pollinations.client')]
        private readonly HttpClientInterface $http,
        #[Autowire('%kernel.project_dir%')]
        private readonly string $projectDir,
    ) {
    }

    /**
     * @return string relativer Pfad unter public/ (z. B. uploads/marketing/xyz.jpg)
     */
    public function generate(string $prompt, string $name): string
    {
        $prompt = trim($prompt);
        if ('' === $prompt) {
            throw new \RuntimeException('Keine Bildbeschreibung vorhanden.');
        }

        $dir = $this->projectDir.'/public/uploads/marketing';
        if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new \RuntimeException('Upload-Verzeichnis konnte nicht angelegt werden.');
        }

        $response = $this->http->request('GET', '/prompt/'.rawurlencode(mb_substr($prompt, 0, 700)), [
            'query' => ['width' => 1200, 'height' => 630, 'nologo' => 'true', 'model' => 'flux', 'seed' => (string) random_int(1, 999_999)],
            'timeout' => 120,
        ]);

        $code = $response->getStatusCode();
        if (200 !== $code) {
            throw new \RuntimeException('Bildgenerierung fehlgeschlagen (HTTP '.$code.').');
        }

        $type = $response->getHeaders()['content-type'][0] ?? '';
        if (!str_starts_with($type, 'image/')) {
            throw new \RuntimeException('Pollinations hat kein Bild geliefert ('.mb_substr($type, 0, 60).').');
        }

        $data = $response->getContent();
        if (\strlen($data) < 1000) {
            throw new \RuntimeException('Das generierte Bild ist ungueltig.');
        }

        $ext = str_contains($type, 'png') ? 'png' : 'jpg';
        $file = preg_replace('/[^a-z0-9-]/', '-', mb_strtolower($name)).'-'.bin2hex(random_bytes(3)).'.'.$ext;
        if (false === @file_put_contents($dir.'/'.$file, $data)) {
            throw new \RuntimeException('Bild konnte nicht gespeichert werden.');
        }

        return 'uploads/marketing/'.$file;
    }
}
