<?php

namespace App\Tests\Functional;

use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * E2E: Registrierung, Anmeldung, Logout und Zugriffsschutz.
 * Die Anwendung laeuft nur im lokalen Netzwerk, jede Route ist aber
 * grundsaetzlich hinter der Login-Firewall geschuetzt.
 */
final class SecurityFlowTest extends WebTestCase
{
    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->client->followRedirects(true);

        $users = static::getContainer()->get(UserRepository::class);
        $users->createQueryBuilder('u')->delete()->getQuery()->execute();
    }

    private function createUser(string $email = 'jens@example.com', string $password = 'sicheres-passwort'): User
    {
        $hasher = static::getContainer()->get(UserPasswordHasherInterface::class);
        $user = new User();
        $user->email = $email;
        $user->name = 'Jens Smit';
        $user->password = $hasher->hashPassword($user, $password);

        $em = static::getContainer()->get('doctrine')->getManager();
        $em->persist($user);
        $em->flush();

        return $user;
    }

    public function testAnonymousRequestRedirectsToLogin(): void
    {
        $crawler = $this->client->request('GET', '/');

        self::assertResponseIsSuccessful();
        $this->assertSame('/login', $this->client->getRequest()->getPathInfo());
        self::assertStringContainsString('Anmelden', $crawler->filter('body')->text());
    }

    public function testRegistrationCreatesUserAndRedirectsToLogin(): void
    {
        $crawler = $this->client->request('GET', '/register');
        self::assertResponseIsSuccessful();

        $form = $crawler->selectButton('Konto anlegen')->form();
        $form['registration_form[name]'] = 'Jens Smit';
        $form['registration_form[email]'] = 'jens@example.com';
        $form['registration_form[plainPassword][first]'] = 'sicheres-passwort';
        $form['registration_form[plainPassword][second]'] = 'sicheres-passwort';
        $crawler = $this->client->submit($form);

        self::assertResponseIsSuccessful();
        $this->assertSame('/login', $this->client->getRequest()->getPathInfo());
        self::assertStringContainsString('Konto angelegt', $crawler->filter('body')->text());

        $users = static::getContainer()->get(UserRepository::class);
        $user = $users->findOneBy(['email' => 'jens@example.com']);
        self::assertNotNull($user, 'Der registrierte Benutzer muss gespeichert sein.');
        $userId = $user->id;
        self::assertNotNull($userId);

        $em = static::getContainer()->get('doctrine')->getManager();
        $em->clear();
        $user = $users->find($userId);
        self::assertNotNull($user);
        self::assertSame('Jens Smit', $user->name);
        self::assertNotSame('sicheres-passwort', $user->password, 'Das Passwort muss gehasht gespeichert werden.');

        $hasher = static::getContainer()->get(UserPasswordHasherInterface::class);
        self::assertTrue($hasher->isPasswordValid($user, 'sicheres-passwort'));
    }

    public function testRegistrationRejectsDuplicateEmail(): void
    {
        $this->createUser('duplikat@example.com', 'sicheres-passwort');

        $crawler = $this->client->request('GET', '/register');
        self::assertResponseIsSuccessful();

        $form = $crawler->selectButton('Konto anlegen')->form();
        $form['registration_form[name]'] = 'Zweitkonto';
        $form['registration_form[email]'] = 'duplikat@example.com';
        $form['registration_form[plainPassword][first]'] = 'anderes-passwort';
        $form['registration_form[plainPassword][second]'] = 'anderes-passwort';
        $crawler = $this->client->submit($form);

        // Symfony antwortet auf ungueltige Formular-Uebergaben mit Status 422 (Unprocessable Content).
        self::assertResponseStatusCodeSame(422);
        $this->assertSame('/register', $this->client->getRequest()->getPathInfo());
        self::assertStringContainsString('bereits registriert', $crawler->filter('body')->text());

        $users = static::getContainer()->get(UserRepository::class);
        $count = (int) $users->createQueryBuilder('u')->select('count(u.id)')->getQuery()->getSingleScalarResult();
        self::assertSame(1, $count, 'Eine bereits registrierte E-Mail darf kein zweites Konto erzeugen.');
    }

    public function testRegistrationCanBeDisabled(): void
    {
        // REGISTRATION_OPEN=0 simuliert: Der Betreiber schliesst die Registrierung nach dem Erstkontakt.
        // Vorherigen Wert sichern, damit der Normalzustand (offene Registrierung) den Folgetests erhalten bleibt.
        $previous = $_SERVER['REGISTRATION_OPEN'] ?? $_ENV['REGISTRATION_OPEN'] ?? '1';
        $_ENV['REGISTRATION_OPEN'] = '0';
        $_SERVER['REGISTRATION_OPEN'] = '0';

        try {
            $crawler = $this->client->request('GET', '/register');
            self::assertResponseIsSuccessful();
            $this->assertSame('/login', $this->client->getRequest()->getPathInfo());
            self::assertStringContainsString('deaktiviert', $crawler->filter('body')->text());
            self::assertStringNotContainsString('Jetzt registrieren', $crawler->filter('body')->text());

            $users = static::getContainer()->get(UserRepository::class);
            $count = (int) $users->createQueryBuilder('u')->select('count(u.id)')->getQuery()->getSingleScalarResult();
            self::assertSame(0, $count, 'Bei geschlossener Registrierung darf kein Konto entstehen.');
        } finally {
            $_ENV['REGISTRATION_OPEN'] = $previous;
            $_SERVER['REGISTRATION_OPEN'] = $previous;
        }
    }

    public function testLoginWithValidCredentialsRedirectsToDashboard(): void
    {
        $this->createUser('jens@example.com', 'sicheres-passwort');

        $crawler = $this->client->request('GET', '/login');
        self::assertResponseIsSuccessful();

        $form = $crawler->selectButton('Anmelden')->form();
        $form['_email'] = 'jens@example.com';
        $form['_password'] = 'sicheres-passwort';
        $crawler = $this->client->submit($form);

        self::assertResponseIsSuccessful();
        $this->assertSame('/', $this->client->getRequest()->getPathInfo());
        self::assertStringContainsString('Abmelden', $crawler->filter('body')->text());
    }

    public function testLoginWithWrongCredentialsShowsError(): void
    {
        $this->createUser('jens@example.com', 'sicheres-passwort');

        $crawler = $this->client->request('GET', '/login');
        $form = $crawler->selectButton('Anmelden')->form();
        $form['_email'] = 'jens@example.com';
        $form['_password'] = 'falsches-passwort';
        $crawler = $this->client->submit($form);

        self::assertResponseIsSuccessful();
        $this->assertSame('/login', $this->client->getRequest()->getPathInfo());
        self::assertStringContainsString('E-Mail oder Passwort ist falsch', $crawler->filter('body')->text());
    }

    public function testLogoutEndsSession(): void
    {
        $user = $this->createUser('jens@example.com', 'sicheres-passwort');
        $this->client->loginUser($user);

        $crawler = $this->client->request('GET', '/');
        self::assertResponseIsSuccessful();

        $form = $crawler->filter('form[action="/logout"]')->form();
        $this->client->submit($form);

        self::assertResponseIsSuccessful();
        $this->assertSame('/login', $this->client->getRequest()->getPathInfo());

        // Nach dem Logout ist jede Route wieder geschuetzt.
        $this->client->followRedirects(false);
        $this->client->request('GET', '/');
        self::assertResponseRedirects('/login');
    }

    public function testLoginIsThrottledAfterTooManyAttempts(): void
    {
        $this->createUser('throttle@example.com', 'sicheres-passwort');

        for ($i = 0; $i < 6; ++$i) {
            $crawler = $this->client->request('GET', '/login');
            $form = $crawler->selectButton('Anmelden')->form();
            $form['_email'] = 'throttle@example.com';
            $form['_password'] = 'falsches-passwort';
            $this->client->submit($form);
        }

        // Nach fuenf Fehlversuchen sperrt die Drosselung auch korrekte Zugangsdaten.
        $crawler = $this->client->request('GET', '/login');
        $form = $crawler->selectButton('Anmelden')->form();
        $form['_email'] = 'throttle@example.com';
        $form['_password'] = 'sicheres-passwort';
        $crawler = $this->client->submit($form);

        self::assertResponseIsSuccessful();
        $this->assertSame('/login', $this->client->getRequest()->getPathInfo());
        self::assertStringContainsString('E-Mail oder Passwort ist falsch', $crawler->filter('body')->text());
    }
}
