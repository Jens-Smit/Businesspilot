<?php

namespace App\Service\Marketing;

use App\Entity\MarketingPost;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Mime\Part\DataPart;
use Symfony\Component\Mime\Part\Multipart\FormDataPart;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * EINZIGE Stelle, die Blogposts auf jenssmit.de veroeffentlicht (JensSmit_v_1.0-API):
 * Login per JWT-HttpOnly-Cookie, danach POST /api/posts als multipart/form-data
 * mit Titel, HTML-Inhalt, Kategorie und generiertem Titelbild.
 * Aufgerufen wird der Publisher ausschliesslich vom Marketing-Scheduler
 * zum freigegebenen Ausfuehrungsdatum oder vom Retry-Button (POST + CSRF).
 */
final class BlogPublisher
{
    public function __construct(
        #[Autowire(service: 'marketing.blog.client')]
        private readonly HttpClientInterface $http,
        #[Autowire('%app.blog_api_email%')]
        private readonly string $email,
        #[Autowire('%app.blog_api_password%')]
        private readonly string $password,
        #[Autowire('%app.blog_category_name%')]
        private readonly string $categoryName,
        #[Autowire('%app.blog_post_url_pattern%')]
        private readonly string $urlPattern,
        #[Autowire('%kernel.project_dir%')]
        private readonly string $projectDir,
    ) {
    }

    public function isConfigured(): bool
    {
        return '' !== trim($this->email) && '' !== trim($this->password);
    }

    /** @return array{id:int, url:string} */
    public function publish(MarketingPost $post): array
    {
        if (!$this->isConfigured()) {
            throw new \RuntimeException('Blog-API ist nicht konfiguriert (BLOG_API_EMAIL / BLOG_API_PASSWORD in .env.local setzen).');
        }

        // 1) Login: JWT wird als HttpOnly-Cookie im (geteilten) Client gesetzt
        $login = $this->http->request('POST', '/api/login', [
            'json' => ['email' => $this->email, 'password' => $this->password],
            'timeout' => 30,
        ]);
        if (200 !== $login->getStatusCode()) {
            throw new \RuntimeException('Blog-Login fehlgeschlagen (HTTP '.$login->getStatusCode().'): '.mb_substr($login->getContent(false), 0, 200));
        }

        // 2) Kategorie aufloesen (der Blog verlangt eine Kategorie)
        $categoryId = $this->resolveCategoryId();

        // 3) Post als multipart anlegen (Titelbild mitschicken)
        $fields = ['title' => $post->title, 'content' => $post->content];
        if (null !== $categoryId) {
            $fields['categoryId'] = (string) $categoryId;
        }
        if (null !== $post->imageUrl && is_file($this->projectDir.'/public/'.$post->imageUrl)) {
            $fields['titleImage'] = DataPart::fromPath($this->projectDir.'/public/'.$post->imageUrl);
        }
        $form = new FormDataPart($fields);

        try {
            $response = $this->http->request('POST', '/api/posts', [
                'headers' => $form->getPreparedHeaders()->toArray(),
                'body' => $form->bodyToIterable(),
                'timeout' => 60,
            ]);
        } catch (TransportExceptionInterface $e) {
            throw new \RuntimeException('Blog-API nicht erreichbar: '.$e->getMessage(), 0, $e);
        }

        $code = $response->getStatusCode();
        if (201 !== $code) {
            throw new \RuntimeException('Blog-API hat den Post nicht angelegt (HTTP '.$code.'): '.mb_substr($response->getContent(false), 0, 300));
        }

        $data = $response->toArray();
        $id = (int) ($data['id'] ?? 0);
        $slug = trim((string) ($data['slug'] ?? ''));
        if ($id <= 0) {
            throw new \RuntimeException('Die Antwort der Blog-API konnte nicht ausgewertet werden.');
        }

        $url = str_replace('{slug}', '' !== $slug ? $slug : (string) $id, $this->urlPattern);

        return ['id' => $id, 'url' => $url];
    }

    private function resolveCategoryId(): ?int
    {
        try {
            $response = $this->http->request('GET', '/api/categories', ['timeout' => 30]);
            if (200 !== $response->getStatusCode()) {
                return null;
            }
            $categories = $response->toArray();
        } catch (\Throwable) {
            return null;
        }

        if (!\is_array($categories)) {
            return null;
        }

        // Bevorzugt: konfigurierte Kategorie; sonst die erste vorhandene (Blog verlangt eine)
        foreach ($categories as $category) {
            if (\is_array($category) && 0 === strcasecmp(trim((string) ($category['name'] ?? '')), trim($this->categoryName))) {
                return (int) ($category['id'] ?? 0) ?: null;
            }
        }
        foreach ($categories as $category) {
            if (\is_array($category) && !empty($category['id'])) {
                return (int) $category['id'];
            }
        }

        return null;
    }
}
