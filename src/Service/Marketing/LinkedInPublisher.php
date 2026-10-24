<?php

namespace App\Service\Marketing;

use App\Entity\MarketingPost;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * EINZIGE Stelle, die LinkedIn-Posts veroeffentlicht. Nutzt die LinkedIn
 * REST-API (Posts + Bilder-Upload, Produkt "Share on LinkedIn" /
 * w_member_social): Bild registrieren, Binardaten hochladen, Post mit
 * Bild anlegen. Der Access-Token wird per Refresh-Token automatisch
 * erneuert (Token-Rotation wird in var/ persistiert).
 * Aufgerufen wird der Publisher ausschliesslich vom Marketing-Scheduler
 * zum freigegebenen Ausfuehrungsdatum oder vom Retry-Button (POST + CSRF).
 */
final class LinkedInPublisher
{
    private const API_VERSION = '202506';

    public function __construct(
        #[Autowire(service: 'marketing.linkedin.client')]
        private readonly HttpClientInterface $http,
        #[Autowire(service: 'marketing.linkedin.auth.client')]
        private readonly HttpClientInterface $authHttp,
        private readonly LinkedInTokenStore $store,
        #[Autowire('%app.linkedin_client_id%')]
        private readonly string $clientId,
        #[Autowire('%app.linkedin_client_secret%')]
        private readonly string $clientSecret,
        #[Autowire('%app.linkedin_access_token%')]
        private readonly string $accessToken,
        #[Autowire('%app.linkedin_refresh_token%')]
        private readonly string $refreshToken,
        #[Autowire('%app.linkedin_person_urn%')]
        private readonly string $personUrn,
        #[Autowire('%kernel.project_dir%')]
        private readonly string $projectDir,
    ) {
    }

    public function isConfigured(): bool
    {
        return '' !== trim($this->personUrn)
            && ('' !== trim($this->accessToken) || '' !== trim($this->refreshToken) || '' !== (string) ($this->store->get()['access_token'] ?? ''));
    }

    /**
     * @return string URN des erstellten Posts (z. B. urn:li:share:...)
     */
    public function publish(MarketingPost $post): string
    {
        $token = $this->token();

        $headers = [
            'Authorization' => 'Bearer '.$token,
            'X-Restli-Protocol-Version' => '2.0.0',
            'LinkedIn-Version' => self::API_VERSION,
        ];

        $payload = [
            'author' => trim($this->personUrn),
            'commentary' => mb_substr($post->content, 0, 2900),
            'visibility' => 'PUBLIC',
            'distribution' => ['feedDistribution' => 'MAIN_FEED', 'targetEntities' => []],
            'lifecycleState' => 'PUBLISHED',
            'isReshareDisabledByAuthor' => false,
        ];

        $imagePath = null !== $post->imageUrl ? $this->projectDir.'/public/'.$post->imageUrl : null;
        if (null !== $imagePath && is_file($imagePath)) {
            $imageUrn = $this->uploadImage($token, $imagePath);
            $payload['content'] = ['media' => ['id' => $imageUrn, 'title' => ['text' => mb_substr($post->title, 0, 200)]]];
            $payload['featuredImageAltText'] = mb_substr($post->title, 0, 200);
        }

        $create = $this->http->request('POST', '/rest/posts', ['headers' => $headers, 'json' => $payload, 'timeout' => 60]);
        $code = $create->getStatusCode();
        if (201 !== $code) {
            throw new \RuntimeException('LinkedIn hat den Post nicht angelegt (HTTP '.$code.'): '.mb_substr($create->getContent(false), 0, 300));
        }

        $urn = '';
        foreach ($create->getInfo('response_headers') as $name => $values) {
            if ('location' === strtolower((string) $name)) {
                $urn = trim((string) ($values[0] ?? ''));
                break;
            }
        }

        return '' !== $urn ? $urn : 'urn:li:share:unbekannt';
    }

    private function uploadImage(string $token, string $path): string
    {
        $init = $this->http->request('POST', '/rest/images?action=initializeUpload', [
            'headers' => [
                'Authorization' => 'Bearer '.$token,
                'X-Restli-Protocol-Version' => '2.0.0',
                'LinkedIn-Version' => self::API_VERSION,
            ],
            'json' => ['initializeUploadRequest' => ['ownerUrns' => [trim($this->personUrn)]]],
            'timeout' => 60,
        ]);
        if (200 !== $init->getStatusCode()) {
            throw new \RuntimeException('LinkedIn-Bild konnte nicht registriert werden (HTTP '.$init->getStatusCode().'): '.mb_substr($init->getContent(false), 0, 200));
        }

        $value = $init->toArray()['value'] ?? [];
        $uploadUrl = (string) ($value['uploadUrl'] ?? '');
        $imageUrn = (string) ($value['image'] ?? '');
        if ('' === $uploadUrl || '' === $imageUrn) {
            throw new \RuntimeException('LinkedIn hat keine Upload-URL geliefert.');
        }

        $upload = $this->http->request('PUT', $uploadUrl, [
            'headers' => ['Authorization' => 'Bearer '.$token],
            'body' => (string) @file_get_contents($path),
            'timeout' => 120,
        ]);
        $code = $upload->getStatusCode();
        if (200 !== $code && 201 !== $code && 204 !== $code) {
            throw new \RuntimeException('LinkedIn-Bild-Upload fehlgeschlagen (HTTP '.$code.').');
        }

        return $imageUrn;
    }

    private function token(): string
    {
        $stored = $this->store->get();
        $accessToken = trim((string) ($stored['access_token'] ?? ''));
        $expiresAt = (int) ($stored['expires_at'] ?? 0);
        $refreshToken = trim((string) ($stored['refresh_token'] ?? '')) ?: trim($this->refreshToken);

        // Gespeicherter Access-Token noch gueltig?
        if ('' !== $accessToken && $expiresAt > time() + 120) {
            return $accessToken;
        }

        // Refresh-Token vorhanden? -> Token erneuern (rotiert und wird persistiert)
        if ('' !== $refreshToken && '' !== trim($this->clientId) && '' !== trim($this->clientSecret)) {
            $response = $this->authHttp->request('POST', '/oauth/v2/accessToken', [
                'headers' => ['Content-Type' => 'application/x-www-form-urlencoded'],
                'body' => http_build_query([
                    'grant_type' => 'refresh_token',
                    'refresh_token' => $refreshToken,
                    'client_id' => trim($this->clientId),
                    'client_secret' => trim($this->clientSecret),
                ]),
                'timeout' => 30,
            ]);
            if (200 === $response->getStatusCode()) {
                $data = $response->toArray();
                $newAccess = trim((string) ($data['access_token'] ?? ''));
                if ('' !== $newAccess) {
                    $newRefresh = trim((string) ($data['refresh_token'] ?? ''));
                    $this->store->save($newAccess, '' !== $newRefresh ? $newRefresh : $refreshToken, time() + (int) ($data['expires_in'] ?? 3600));

                    return $newAccess;
                }
            }
        }

        // Statischer Access-Token aus der Konfiguration als Rueckfallebene
        if ('' !== trim($this->accessToken)) {
            return trim($this->accessToken);
        }

        throw new \RuntimeException('LinkedIn ist nicht konfiguriert (LINKEDIN_PERSON_URN und LINKEDIN_ACCESS_TOKEN bzw. LINKEDIN_REFRESH_TOKEN + Client-Credentials in .env.local setzen).');
    }
}
