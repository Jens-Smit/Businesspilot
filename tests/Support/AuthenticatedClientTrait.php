<?php

namespace App\\Tests\\Support;

use App\\Entity\\User;
use App\\Repository\\UserRepository;
use Symfony\\Bundle\\FrameworkBundle\\KernelBrowser;
use Symfony\\Component\\PasswordHasher\\Hasher\\UserPasswordHasherInterface;

/**
 * Legt einen Test-Benutzer an und meldet den uebergebenen Client an,
 * da alle Routen hinter der Login-Firewall liegen.
 */
trait AuthenticatedClientTrait
{
    private const TEST_USER_EMAIL = 'test@example.com';
    private const TEST_USER_PASSWORD = 'test-passwort-1234';

    private function loginTestUser(KernelBrowser $client): User
    {
        $users = static::getContainer()->get(UserRepository::class);
        $users->createQueryBuilder('u')->delete()->getQuery()->execute();

        $hasher = static::getContainer()->get(UserPasswordHasherInterface::class);
        $user = new User();
        $user->email = self::TEST_USER_EMAIL;
        $user->name = 'Testbenutzer';
        $user->password = $hasher->hashPassword($user, self::TEST_USER_PASSWORD);

        $em = static::getContainer()->get('doctrine')->getManager();
        $em->persist($user);
        $em->flush();

        $client->loginUser($user);

        return $user;
    }
}
