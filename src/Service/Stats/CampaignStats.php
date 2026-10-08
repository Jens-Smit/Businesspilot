<?php

namespace App\Service\Stats;

use App\Entity\EmailMessage;
use App\Enum\MailType;
use App\Enum\Sentiment;
use App\Repository\EmailMessageRepository;

/**
 * Wertet aus, welche Mails/Vorlagen Antworten erzeugen.
 * Eine gesendete Mail gilt als "beantwortet", wenn vom selben Kunden danach eine
 * Nachricht (außer Abwesenheitsnotiz) eingegangen ist.
 */
final class CampaignStats
{
    /** @var list<array{mail: EmailMessage, replied: bool, engaged: bool}>|null */
    private ?array $rows = null;

    public function __construct(private readonly EmailMessageRepository $mails)
    {
    }

    /** @return array<string, array{sent:int, replied:int, engaged:int, replyRate:float, engagedRate:float, type:string}> */
    public function variantStats(): array
    {
        $out = [];
        foreach ($this->rows() as $row) {
            $mail = $row['mail'];
            $key = $mail->variant ?? 'ohne Vorlage';
            $out[$key] ??= ['sent' => 0, 'replied' => 0, 'engaged' => 0, 'replyRate' => 0.0, 'engagedRate' => 0.0, 'type' => $mail->type->value];
            ++$out[$key]['sent'];
            $out[$key]['replied'] += $row['replied'] ? 1 : 0;
            $out[$key]['engaged'] += $row['engaged'] ? 1 : 0;
        }
        foreach ($out as &$s) {
            $s['replyRate'] = $s['sent'] > 0 ? round($s['replied'] / $s['sent'] * 100, 1) : 0.0;
            $s['engagedRate'] = $s['sent'] > 0 ? round($s['engaged'] / $s['sent'] * 100, 1) : 0.0;
        }
        unset($s);
        uasort($out, static fn (array $a, array $b): int => $b['engagedRate'] <=> $a['engagedRate'] ?: $b['sent'] <=> $a['sent']);

        return $out;
    }

    /** @return array{sent:int, replied:int, engaged:int, replyRate:float, engagedRate:float, acquisitionSent:int, followUpSent:int} */
    public function overview(): array
    {
        $o = ['sent' => 0, 'replied' => 0, 'engaged' => 0, 'acquisitionSent' => 0, 'followUpSent' => 0];
        foreach ($this->rows() as $row) {
            ++$o['sent'];
            $o['replied'] += $row['replied'] ? 1 : 0;
            $o['engaged'] += $row['engaged'] ? 1 : 0;
            MailType::Acquisition === $row['mail']->type ? ++$o['acquisitionSent'] : ++$o['followUpSent'];
        }

        return $o + [
            'replyRate' => $o['sent'] > 0 ? round($o['replied'] / $o['sent'] * 100, 1) : 0.0,
            'engagedRate' => $o['sent'] > 0 ? round($o['engaged'] / $o['sent'] * 100, 1) : 0.0,
        ];
    }

    /**
     * Beispiele für die KI-Analyse.
     *
     * @return array{success: list<array{subject:string, body:string, variant:?string}>, ignored: list<array{subject:string, body:string, variant:?string}>}
     */
    public function examples(int $limit = 5): array
    {
        $success = [];
        $ignored = [];
        foreach (array_reverse($this->rows()) as $row) {
            $m = $row['mail'];
            $item = ['subject' => $m->subject, 'body' => mb_substr($m->body, 0, 500), 'variant' => $m->variant];
            if ($row['engaged'] && \count($success) < $limit) {
                $success[] = $item;
            } elseif (!$row['replied'] && \count($ignored) < $limit) {
                $ignored[] = $item;
            }
        }

        return ['success' => $success, 'ignored' => $ignored];
    }

    /** @return list<array{mail: EmailMessage, replied: bool, engaged: bool}> */
    private function rows(): array
    {
        if (null !== $this->rows) {
            return $this->rows;
        }

        $inboundByCustomer = [];
        foreach ($this->mails->findInboundWithCustomer() as $in) {
            $inboundByCustomer[$in->customer?->id][] = $in;
        }

        $rows = [];
        foreach ($this->mails->findSentOutbound() as $mail) {
            $replied = false;
            $engaged = false;
            foreach ($inboundByCustomer[$mail->customer?->id] ?? [] as $in) {
                if (null === $in->receivedAt || null === $mail->sentAt || $in->receivedAt < $mail->sentAt) {
                    continue;
                }
                if (Sentiment::OutOfOffice === $in->sentiment) {
                    continue;
                }
                $replied = true;
                if ($in->sentiment?->isEngaged()) {
                    $engaged = true;
                }
            }
            $rows[] = ['mail' => $mail, 'replied' => $replied, 'engaged' => $engaged];
        }

        return $this->rows = $rows;
    }
}
