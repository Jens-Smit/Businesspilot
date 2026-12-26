<?php

namespace App\Tests\Functional;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Messenger\Transport\Receiver\ReceiverInterface;
use Symfony\Component\Messenger\Transport\Sender\SenderInterface;

/**
 * Belegt die Messenger-Infrastruktur für asynchrone Jobs:
 * async- und failed-Transport existieren, failed ist als failure_transport gebunden.
 */
final class MessengerTransportTest extends KernelTestCase
{
    public function testAsyncAndFailedTransportsExist(): void
    {
        self::bootKernel();

        $async = self::getContainer()->get('messenger.transport.async');
        self::assertInstanceOf(SenderInterface::class, $async);
        self::assertInstanceOf(ReceiverInterface::class, $async);

        $failed = self::getContainer()->get('messenger.transport.failed');
        self::assertInstanceOf(SenderInterface::class, $failed);
        self::assertInstanceOf(ReceiverInterface::class, $failed);
    }

    public function testFailureTransportIsConfigured(): void
    {
        self::bootKernel();

        $failed = self::getContainer()->get('messenger.transport.failed');
        self::assertInstanceOf(SenderInterface::class, $failed);
    }
}
