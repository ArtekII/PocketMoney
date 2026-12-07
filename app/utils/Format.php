<?php

declare(strict_types=1);

namespace app\utils;

/**
 * Display helpers for amounts and dates, in French.
 */
class Format
{
    private const MOIS = [
        1 => 'janvier', 'février', 'mars', 'avril', 'mai', 'juin',
        'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre',
    ];

    private const MOIS_COURTS = [
        1 => 'janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin',
        'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.',
    ];

    /** 12000 -> "12 000 Ar" (narrow no-break spaces, so the amount never wraps) */
    public static function ar(int $montant, bool $signe = false): string
    {
        $texte = number_format(abs($montant), 0, ',', "\u{202F}") . "\u{00A0}Ar";

        if ($montant < 0) {
            return '−' . $texte;
        }

        return ($signe && $montant > 0 ? '+' : '') . $texte;
    }

    /** "2026-12" -> "décembre 2026" */
    public static function mois(string $mois, bool $annee = true): string
    {
        [$a, $m] = array_map('intval', explode('-', $mois));
        $nom = self::MOIS[$m] ?? $mois;

        return $annee ? "$nom $a" : $nom;
    }

    /** "2026-12-05" or "2026-12-05 14:30:00" -> "5 déc." */
    public static function jour(string $date): string
    {
        $date = substr($date, 0, 10);
        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $p)) {
            return $date;
        }

        return ((int) $p[3]) . "\u{00A0}" . self::MOIS_COURTS[(int) $p[2]];
    }

    public static function moisDecale(string $mois, int $decalage): string
    {
        return (new \DateTimeImmutable($mois . '-01'))->modify(sprintf('%+d month', $decalage))->format('Y-m');
    }
}
