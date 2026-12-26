<?php

namespace App\Enum;

/**
 * Risikoklasse eines Agent-Tools (Governance-Grundlage).
 * Ein Prompt ist keine Sicherheitsgrenze - die Stufe wird serverseitig geprueft.
 */
enum ToolRiskLevel: string
{
    /** Nur lesender Zugriff, keine Seiteneffekte */
    case Read = 'read';
    /** Erzeugt Entwuerfe, versendet/veraendert nichts */
    case Draft = 'draft';
    /** Veraendert Fachdaten, braucht Freigabe oder enge Regel */
    case Write = 'write';
    /** Externe Wirkung (E-Mail-Versand, Veroeffentlichung): immer menschliche Freigabe */
    case ExternalSideEffect = 'external_side_effect';
}
