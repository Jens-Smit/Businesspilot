<?php

namespace App\Tests\Functional;

use App\Repository\AgentProfileRepository;
use App\Service\Agent\AgentRegistry;
use App\Tests\Support\AuthenticatedClientTrait;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Agentenverwaltung: Uebersicht zeigt die Registry-Profile; Deaktivieren
 * nimmt einen Agenten aus dem verfuegbaren Team (Registry liefert null).
 */
final class AgentAdminTest extends WebTestCase
{
    use AuthenticatedClientTrait;

    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
    }

    public function testIndexListsRegistryProfiles(): void
    {
        $this->loginTestUser($this->client);
        $crawler = $this->client->request('GET', '/agents');

        self::assertResponseIsSuccessful();
        foreach (['moderator', 'mailer', 'analyst', 'support', 'marketer', 'critic'] as $key) {
            self::assertStringContainsString($key, (string) $this->client->getResponse()->getContent());
        }
        self::assertGreaterThanOrEqual(6, $crawler->filter('ul li')->count());
    }

    public function testToggleDisablesAgentForRuntime(): void
    {
        $this->loginTestUser($this->client);
        $crawler = $this->client->request('GET', '/agents');
        $token = $crawler->filter('form[action="/agents/marketer/toggle"] input[name="_token"]')->attr('value');

        $this->client->request('POST', '/agents/marketer/toggle', ['_token' => $token]);

        $registry = static::getContainer()->get(AgentRegistry::class);
        $profile = static::getContainer()->get(AgentProfileRepository::class)->findOneBy(['agentKey' => 'marketer']);
        self::assertFalse($profile->enabled, 'Marketer muss deaktiviert sein.');
        self::assertNull($registry->getProfile('marketer'), 'Deaktivierte Agenten duerfen nicht mehr im Team verfuegbar sein.');

        // Rueckgaengig machen, damit nachfolgende Laeufe nicht beeinflusst werden
        $crawler = $this->client->request('GET', '/agents');
        $token = $crawler->filter('form[action="/agents/marketer/toggle"] input[name="_token"]')->attr('value');
        $this->client->request('POST', '/agents/marketer/toggle', ['_token' => $token]);
        self::assertTrue(static::getContainer()->get(AgentProfileRepository::class)->findOneBy(['agentKey' => 'marketer'])->enabled);
    }
}
