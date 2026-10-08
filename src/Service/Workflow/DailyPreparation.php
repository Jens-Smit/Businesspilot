<?php

namespace App\Service\Workflow;

use App\Enum\MailType;
use App\Repository\CustomerRepository;
use App\Repository\EmailMessageRepository;
use App\Service\Ai\EmailGenerator;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Bereitet täglich Entwürfe vor: fällige Nachfass-Mails und neue Akquise-Mails.
 * Es wird NICHTS versendet – alles landet als Entwurf beim User.
 */
final class DailyPreparation
{
    public function __construct(
        private readonly CustomerRepository $customers,
        private readonly EmailMessageRepository $mails,
        private readonly EmailGenerator $generator,
        private readonly EntityManagerInterface $em,
        private readonly LoggerInterface $logger,
        #[Autowire('%app.daily_new_limit%')] private readonly int $dailyLimit,
        #[Autowire('%app.followup_delay_days%')] private readonly int $followUpDelayDays,
        #[Autowire('%app.followup_max%')] private readonly int $followUpMax,
    ) {
    }

    /** @return array{acquisition:int, followups:int, errors:list<string>} */
    public function run(?int $limit = null, bool $force = false): array
    {
        $limit ??= $this->dailyLimit;
        $result = ['acquisition' => 0, 'followups' => 0, 'errors' => []];

        // 1) Fällige Nachfass-Mails
        $before = (new \DateTimeImmutable())->modify(\sprintf('-%d days', $this->followUpDelayDays));
        $alreadyFollowUps = $force ? 0 : $this->mails->countCreatedSince(MailType::FollowUp, new \DateTimeImmutable('today'));
        $followUpRoom = max(0, $limit - $alreadyFollowUps);
        if ($followUpRoom > 0) {
            foreach ($this->customers->findDueForFollowUp($before, $this->followUpMax, $followUpRoom) as $customer) {
                try {
                    $draft = $this->generator->generateFollowUp($customer);
                    $this->em->persist($draft);
                    $this->em->flush();
                    ++$result['followups'];
                } catch (\Throwable $e) {
                    $this->logger->error('Nachfass-Entwurf fehlgeschlagen: '.$e->getMessage());
                    $result['errors'][] = $customer->company.': '.$e->getMessage();
                }
                usleep(1_200_000);
            }
        }

        // 2) Neue Akquise-Mails (max. $limit pro Tag, auch bei Mehrfachaufruf)
        $already = $force ? 0 : $this->mails->countCreatedSince(MailType::Acquisition, new \DateTimeImmutable('today'));
        $remaining = max(0, $limit - $already);
        if ($remaining > 0) {
            foreach ($this->customers->findForAcquisition($remaining) as $customer) {
                try {
                    $draft = $this->generator->generateAcquisition($customer);
                    $this->em->persist($draft);
                    $this->em->flush();
                    ++$result['acquisition'];
                } catch (\Throwable $e) {
                    $this->logger->error('Akquise-Entwurf fehlgeschlagen: '.$e->getMessage());
                    $result['errors'][] = $customer->company.': '.$e->getMessage();
                }
                usleep(1_200_000);
            }
        }

        return $result;
    }
}
