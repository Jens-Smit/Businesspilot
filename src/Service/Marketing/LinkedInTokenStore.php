<?php

namespace App\Service\Marketing;

use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Speichert die LinkedIn-OAuth-Tokens zwischen (Access-Token ca. 60 Tage,
 * Refresh-Token laeuft bei jeder Erneuerung rotiert ~540 Tage). Liegen in
 * var/marketing_linkedin.json, damit das bei der Erneuerung zurueckgegebene
 * neue Refresh-Token erhalten bleibt. Initial-Refresh-Token kommt aus der
 * .env.local (LINKEDIN_REFRESH_TOKEN).
 */
final class LinkedInTokenStore
{
    /** @var array{access_token?:string, refresh_token?:string, expires_at?:int}|null */
    private ?array $cache = null;

    public function __construct(
        #[Autowire('%kernel.project_dir%')]
        private readonly string $projectDir,
    ) {
    }

    /** @return array{access_token?:string, refresh_token?:string, expires_at?:int} */
    public function get(): array
    {
        if (null !== $this->cache) {
            return $this->cache;
        }

        $file = $this->file();
        if (!is_file($file)) {
            return $this->cache = [];
        }

        $data = json_decode((string) @file_get_contents($file), true);

        return $this->cache = \is_array($data) ? $data : [];
    }

    public function save(string $accessToken, string $refreshToken, int $expiresAt): void
    {
        $this->cache = [
            'access_token' => $accessToken,
            'refresh_token' => $refreshToken,
            'expires_at' => $expiresAt,
        ];

        $file = $this->file();
        $dir = \dirname($file);
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        @file_put_contents($file, json_encode($this->cache, \JSON_PRETTY_PRINT));
    }

    private function file(): string
    {
        return $this->projectDir.'/var/marketing_linkedin.json';
    }
}
