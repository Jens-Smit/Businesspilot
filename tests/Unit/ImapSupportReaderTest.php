<?php

namespace App\Tests\Unit;

use App\Repository\CustomerRepository;
use App\Repository\SupportMessageRepository;
use App\Service\Support\ImapSupportReader;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

#[AllowMockObjectsWithoutExpectations]
final class ImapSupportReaderTest extends TestCase
{
    private EntityManagerInterface&MockObject $em;
    private SupportMessageRepository&MockObject $messages;
    private CustomerRepository&MockObject $customers;

    protected function setUp(): void
    {
        $this->em = $this->createMock(EntityManagerInterface::class);
        $this->messages = $this->createMock(SupportMessageRepository::class);
        $this->customers = $this->createMock(CustomerRepository::class);
    }

    private function reader(string $host = '', string $username = '', string $ownAddress = ''): ImapSupportReader
    {
        return new ImapSupportReader($this->em, $this->messages, $this->customers, $host, 993, 'ssl', $username, 'passwort', true, $ownAddress, 'jens');
    }

    public function testIsConfiguredRequiresHostUsernameAndOwnAddress(): void
    {
        self::assertFalse($this->reader()->isConfigured());
        self::assertFalse($this->reader(host: 'mail.example.com')->isConfigured());
        self::assertTrue($this->reader(host: 'mail.example.com', username: 'support@example.com', ownAddress: 'support@jenssmit.de')->isConfigured());
    }

    public function testFetchNewThrowsWhenNotConfigured(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('nicht konfiguriert');
        $this->reader()->fetchNew();
    }
}
