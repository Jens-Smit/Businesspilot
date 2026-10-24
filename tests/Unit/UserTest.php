<?php

namespace App\\Tests\\Unit;

use App\\Entity\\User;
use PHPUnit\\Framework\\TestCase;

final class UserTest extends TestCase
{
    public function testUserIdentifierIsEmail(): void
    {
        $user = new User();
        $user->email = 'jens@example.com';

        self::assertSame('jens@example.com', $user->getUserIdentifier());
    }

    public function testRolesAlwaysContainUserRole(): void
    {
        $user = new User();
        self::assertSame(['ROLE_USER'], $user->getRoles());

        $user->roles = ['ROLE_ADMIN'];
        self::assertSame(['ROLE_ADMIN', 'ROLE_USER'], $user->getRoles());
    }

    public function testEraseCredentialsKeepsPasswordHash(): void
    {
        $user = new User();
        $user->password = 'hash';
        $user->eraseCredentials();

        self::assertSame('hash', $user->password);
        self::assertSame('hash', $user->getPassword());
    }
}
