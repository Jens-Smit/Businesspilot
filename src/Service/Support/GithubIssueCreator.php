<?php

namespace App\Service\Support;

use App\Entity\SupportIssueDraft;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * EINZIGE Stelle im System, die GitHub-Issues erstellt. Wird ausschließlich aus
 * SupportController::issueCreate() aufgerufen – also erst nach der FREIGABE des
 * Users im Support-Dashboard (POST mit CSRF-Token).
 */
final class GithubIssueCreator
{
    public function __construct(
        private readonly HttpClientInterface $httpClient,
        #[Autowire('%app.github_token%')]
        private readonly string $token,
        #[Autowire('%app.github_issue_repo%')]
        private readonly string $repo,
    ) {
    }

    public function isConfigured(): bool
    {
        return '' !== trim($this->token) && '' !== trim($this->repo);
    }

    /** @return array{number:int, url:string} */
    public function create(SupportIssueDraft $draft): array
    {
        if (!$this->isConfigured()) {
            throw new \RuntimeException('GitHub ist nicht konfiguriert (GITHUB_TOKEN / GITHUB_ISSUE_REPO in .env.local setzen).');
        }

        try {
            $response = $this->httpClient->request('POST', 'https://api.github.com/repos/'.trim($this->repo).'/issues', [
                'headers' => [
                    'Authorization' => 'Bearer '.trim($this->token),
                    'Accept' => 'application/vnd.github+json',
                    'X-GitHub-Api-Version' => '2022-11-28',
                ],
                'json' => [
                    'title' => $draft->title,
                    'body' => $draft->body,
                    'labels' => array_values($draft->labels),
                ],
            ]);

            $statusCode = $response->getStatusCode();
            if (201 !== $statusCode) {
                throw new \RuntimeException('GitHub hat das Issue nicht erstellt (HTTP '.$statusCode.'): '.mb_substr($response->getContent(false), 0, 300));
            }

            $data = $response->toArray();
        } catch (TransportExceptionInterface $e) {
            throw new \RuntimeException('GitHub-API nicht erreichbar: '.$e->getMessage(), 0, $e);
        }

        $number = (int) ($data['number'] ?? 0);
        $url = (string) ($data['html_url'] ?? '');
        if ($number <= 0 || '' === $url) {
            throw new \RuntimeException('Die Antwort von GitHub konnte nicht ausgewertet werden.');
        }

        return ['number' => $number, 'url' => $url];
    }
}
