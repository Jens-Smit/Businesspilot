<?php

namespace App\Service\LinkedIn;

use App\Entity\LinkedInAccount;
use Symfony\Component\HttpClient\Exception\HttpExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Thin wrapper around the LinkedIn REST API (OAuth 2.0 + versioned /rest endpoints).
 *
 * OAuth: authorization_code flow with refresh tokens.
 * API:   https://api.linkedin.com/rest/... (Header: LinkedIn-Version, X-Restli-Protocol-Version)
 */
final class LinkedInClient
{
    private const AUTH_BASE = 'https://www.linkedin.com/oauth/v2';
    private const API_BASE = 'https://api.linkedin.com';
    private const USERINFO_URL = 'https://api.linkedin.com/v2/userinfo';

    public function __construct(
        private readonly HttpClientInterface $httpClient,
        private readonly string $clientId,
        private readonly string $clientSecret,
        private readonly string $apiVersion = '202606',
    ) {
    }

    /** Build the URL to which the user is redirected for the OAuth consent screen. */
    public function getAuthorizationUrl(string $redirectUri, string $state, array $scopes): string
    {
        return self::AUTH_BASE.'/authorization?'.http_build_query([
            'response_type' => 'code',
            'client_id' => $this->clientId,
            'redirect_uri' => $redirectUri,
            'state' => $state,
            'scope' => implode(' ', $scopes),
        ]);
    }

    /**
     * Exchange authorization code for tokens.
     *
     * @return array{access_token: string, refresh_token: ?string, expires_in: int, scope: string}
     */
    public function exchangeCode(string $code, string $redirectUri): array
    {
        return $this->oauthRequest([
            'grant_type' => 'authorization_code',
            'code' => $code,
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'redirect_uri' => $redirectUri,
        ]);
    }

    /** Refresh the access token (possible for 200 days after issuance, then re-connect). */
    public function refreshToken(LinkedInAccount $account): array
    {
        if (!$account->refreshToken) {
            throw new \RuntimeException('Kein Refresh-Token vorhanden – bitte erneut mit LinkedIn verbinden.');
        }

        return $this->oauthRequest([
            'grant_type' => 'refresh_token',
            'refresh_token' => $account->refreshToken,
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
        ]);
    }

    /** Profile data of the connected user (OpenID scope). */
    public function getUserInfo(string $accessToken): array
    {
        return $this->request('GET', self::USERINFO_URL, $accessToken);
    }

    /** Publish a text post; returns the post URN. Requires scope w_member_social. */
    public function createPost(LinkedInAccount $account, string $text): string
    {
        $payload = [
            'author' => $account->memberUrn,
            'commentary' => $text,
            'visibility' => 'PUBLIC',
            'distribution' => [
                'feedDistribution' => 'MAIN_FEED',
                'targetEntities' => [],
            ],
            'lifecycleState' => 'PUBLISHED',
            'isReshareDisabledByAuthor' => false,
        ];

        return $this->rest($account, 'POST', '/rest/posts', $payload, 'x-restli-id')
            ?? $this->rest($account, 'POST', '/rest/posts', $payload, 'x-linkedin-id');
    }

    /**
     * Fetch the comments of a post (scope r_member_social at post author, otherwise 403).
     *
     * @return list<array{urn: ?string, authorUrn: ?string, authorName: string, content: string, createdAt: ?\DateTimeImmutable}>
     */
    public function fetchComments(LinkedInAccount $account, string $postUrn, int $count = 50): array
    {
        $encoded = urlencode(urlencode($postUrn));
        $data = $this->rest($account, 'GET', '/rest/socialActions/'.$encoded.'/comments?count='.$count.'&start=0&sortBy=RELEVANCE');

        $comments = [];
        foreach ($data['elements'] ?? [] as $element) {
            $comments[] = [
                'urn' => $element['urn'] ?? $element['$urn'] ?? $element['data']['urn'] ?? null,
                'authorUrn' => $element['actor'] ?? $element['actor']['urn'] ?? null,
                'authorName' => $element['actor']['name'] ?? $element['actor']['firstName'] ?? 'Unbekannt',
                'content' => $element['message']['text'] ?? $element['text'] ?? $element['comment']['text'] ?? '',
                'createdAt' => isset($element['created']['com.linkedin.common.Time'])
                    ? new \DateTimeImmutable('@'.((int) ($element['created']['com.linkedin.common.Time']['time'] / 1000)))
                    : null,
            ];
        }

        return $comments;
    }

    /** Comment on one of your own posts; returns the comment URN. Scope w_member_social. */
    public function addComment(LinkedInAccount $account, string $postUrn, string $text): string
    {
        $encoded = urlencode(urlencode($postUrn));
        $payload = [
            'actor' => $account->memberUrn,
            'object' => $postUrn,
            'message' => ['text' => $text],
        ];

        $urn = $this->rest($account, 'POST', '/rest/socialActions/'.$encoded.'/comments', $payload, 'x-restli-id');
        if (!is_string($urn) || '' === $urn) {
            throw new \RuntimeException('LinkedIn hat keine Kommentar-ID zurückgegeben.');
        }

        return $urn;
    }

    /**
     * All conversations of the connected account (scope rw_messages, requires developer access).
     *
     * @return list<array{urn: string, participants: string, lastActivity: ?\DateTimeImmutable}>
     */
    public function listConversations(LinkedInAccount $account): array
    {
        $data = $this->rest($account, 'GET', '/rest/conversations?count=25');
        $conversations = [];

        foreach ($data['elements'] ?? [] as $element) {
            $names = [];
            foreach ($element['participants'] ?? [] as $participant) {
                $names[] = $participant['name'] ?? $participant['urn'] ?? '';
            }
            $conversations[] = [
                'urn' => $element['urn'] ?? $element['entityUrn'] ?? '',
                'participants' => implode(', ', array_filter($names)),
                'lastActivity' => isset($element['lastActivityAt'])
                    ? new \DateTimeImmutable('@'.((int) ($element['lastActivityAt'] / 1000)))
                    : null,
            ];
        }

        return $conversations;
    }

    /**
     * Fetch the messages of a conversation (scope rw_messages).
     *
     * @return list<array{urn: ?string, sender: ?string, content: string, sentAt: ?\DateTimeImmutable}>
     */
    public function fetchConversationMessages(LinkedInAccount $account, string $conversationUrn): array
    {
        $encoded = urlencode(urlencode($conversationUrn));
        $data = $this->rest($account, 'GET', '/rest/conversations/'.$encoded.'/messages?count=50');
        $messages = [];

        foreach ($data['elements'] ?? [] as $element) {
            $messages[] = [
                'urn' => $element['urn'] ?? $element['entityUrn'] ?? null,
                'sender' => $element['from']['urn'] ?? $element['sender'] ?? null,
                'content' => $element['body']['text'] ?? $element['message'] ?? '',
                'sentAt' => isset($element['sentAt']['com.linkedin.common.Time'])
                    ? new \DateTimeImmutable('@'.((int) ($element['sentAt']['com.linkedin.common.Time']['time'] / 1000)))
                    : null,
            ];
        }

        return $messages;
    }

    /**
     * Write a message to a contact (scope rw_messages, requires developer access).
     * The recipient must be a 1st-degree contact.
     */
    public function sendMessage(LinkedInAccount $account, string $participantUrn, string $text): string
    {
        $payload = [
            'recipients' => [$participantUrn],
            'body' => ['text' => $text],
        ];

        $urn = $this->rest($account, 'POST', '/rest/messages', $payload, 'x-restli-id');

        return is_string($urn) && '' !== $urn ? $urn : '';
    }

    /**
     * Send a contact request (scope r_member_social/rw_messages, requires developer access).
     * memberUrn of the target according to the invitation schema.
     */
    public function sendInvitation(LinkedInAccount $account, string $targetUrn, ?string $note = null): void
    {
        $payload = [
            'invitee' => [
                'com.linkedin.voyager.growth.invitation.InviteeProfile' => [
                    'memberUrn' => $targetUrn,
                ],
            ],
        ];
        if ($note) {
            $payload['customMessage'] = $note;
        }

        $this->rest($account, 'POST', '/rest/invitations', $payload);
    }

    /**
     * Generic REST call; if $responseHeader is set, the value of this response header
     * is returned instead of the body (LinkedIn IDs like Post-URNs come in the header).
     */
    private function rest(LinkedInAccount $account, string $method, string $path, ?array $payload = null, ?string $responseHeader = null): mixed
    {
        $this->ensureValidToken($account);
        $options = [
            'headers' => [
                'Authorization' => 'Bearer '.$account->accessToken,
                'LinkedIn-Version' => $this->apiVersion,
                'X-Restli-Protocol-Version' => '2.0.0',
                'Content-Type' => 'application/json',
            ],
        ];
        if (null !== $payload) {
            $options['json'] = $payload;
        }

        return $this->request($method, self::API_BASE.$path, $account->accessToken, $options, $responseHeader);
    }

    /** Token refresh 24 h before expiry – refresh tokens are valid for 200 days. */
    public function ensureValidToken(LinkedInAccount $account): void
    {
        if (null === $account->expiresAt) {
            return;
        }
        $soon = (new \DateTimeImmutable('+24 hours'));
        if ($account->expiresAt > $soon || !$account->refreshToken) {
            return;
        }
        $tokens = $this->refreshToken($account);
        $account->accessToken = $tokens['access_token'];
        if (!empty($tokens['refresh_token'])) {
            $account->refreshToken = $tokens['refresh_token'];
        }
        $account->expiresAt = (new \DateTimeImmutable())->modify('+'.$tokens['expires_in'].' seconds');
        if (!empty($tokens['scope'])) {
            $account->scopes = $tokens['scope'];
        }
    }

    private function oauthRequest(array $form): array
    {
        $response = $this->httpClient->request('POST', self::AUTH_BASE.'/accessToken', [
            'headers' => ['Content-Type' => 'application/x-www-form-urlencoded'],
            'body' => $form,
        ]);

        return $response->toArray();
    }

    private function request(string $method, string $url, string $accessToken, array $options = [], ?string $responseHeader = null): mixed
    {
        $options['headers'] = array_merge($options['headers'] ?? [], ['Authorization' => 'Bearer '.$accessToken]);
        $response = $this->httpClient->request($method, $url, $options);

        try {
            $response->getHeaders();
        } catch (HttpExceptionInterface $e) {
            $body = '';
            try {
                $body = $e->getResponse()->getContent(false);
            } catch (\Throwable) {
            }
            throw new \RuntimeException('LinkedIn-API-Fehler (HTTP '.$e->getResponse()->getStatusCode().'): '.mb_substr($body, 0, 500));
        }

        if (null !== $responseHeader) {
            $urn = $response->getHeaders()[$responseHeader][0] ?? '';

            return '' !== $urn ? $urn : null;
        }

        if ('' === trim($response->getContent())) {
            return null;
        }

        return $response->toArray();
    }
}
