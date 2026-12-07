<?php

declare(strict_types=1);

namespace app\models;

use flight\database\PdoWrapper;

class Budget
{
    public function __construct(private PdoWrapper $db)
    {
    }

    public function trouver(int $idUser, string $mois): ?array
    {
        $row = $this->db->fetchRow(
            'SELECT * FROM budget_mensuel WHERE id_utilisateur = ? AND date_mois = ?',
            [$idUser, $mois]
        );

        return count($row) > 0 ? $row->getData() : null;
    }

    /**
     * Creates or updates a month's budget. $report = savings from the previous month added to it (0 = none).
     */
    public function definir(int $idUser, string $mois, int $montant, int $report = 0): void
    {
        $this->db->runQuery(
            'INSERT INTO budget_mensuel (id_utilisateur, date_mois, montant, report_epargne)
             VALUES (?, ?, ?, ?)
             ON CONFLICT(id_utilisateur, date_mois)
             DO UPDATE SET montant = excluded.montant, report_epargne = excluded.report_epargne
             WHERE cloture = 0',
            [$idUser, $mois, $montant, $report]
        );
    }

    /**
     * Closes every month before $moisCourant that is still open. Closed months can no longer change,
     * so their leftover becomes final savings.
     */
    public function cloturerMoisPasses(int $idUser, string $moisCourant): void
    {
        $this->db->runQuery(
            'UPDATE budget_mensuel SET cloture = 1
             WHERE id_utilisateur = ? AND date_mois < ? AND cloture = 0',
            [$idUser, $moisCourant]
        );
    }

    /**
     * Savings left by a closed month (never below 0). Null if that month has no budget or is not closed yet.
     */
    public function epargneDuMois(int $idUser, string $mois): ?int
    {
        $budget = $this->trouver($idUser, $mois);
        if ($budget === null || (int) $budget['cloture'] !== 1) {
            return null;
        }

        return max(0, $this->solde((int) $budget['id_budget']));
    }

    /**
     * Total savings: what every closed month left over, minus what was put back into a later budget.
     * Takes the rows of resumeParMois().
     */
    public static function epargneTotale(array $resume): int
    {
        $total = 0;
        foreach ($resume as $r) {
            $total += (int) ($r['epargne'] ?? 0) - (int) $r['report_epargne'];
        }

        return max(0, $total);
    }

    public static function moisPrecedent(string $mois): string
    {
        return (new \DateTimeImmutable($mois . '-01'))->modify('-1 month')->format('Y-m');
    }

    /**
     * One line per month for this user: budget, money spent, remaining balance, closed or not.
     */
    public function resumeParMois(int $idUser): array
    {
        $rows = $this->db->fetchAll(
            'SELECT b.date_mois, b.montant, b.report_epargne, b.cloture,
                    COALESCE(SUM(CASE WHEN m.annulee = 0 AND m.montant < 0 THEN -m.montant END), 0) AS depense,
                    b.montant + b.report_epargne
                        + COALESCE(SUM(CASE WHEN m.annulee = 0 THEN m.montant END), 0) AS solde
             FROM budget_mensuel b
             LEFT JOIN mouvement_monnaie m ON m.id_budget = b.id_budget
             WHERE b.id_utilisateur = ?
             GROUP BY b.id_budget
             ORDER BY b.date_mois DESC',
            [$idUser]
        );

        return array_map(function ($r) {
            $r = $r->getData();
            // Savings only exist once the month is closed
            $r['epargne'] = (int) $r['cloture'] === 1 ? max(0, (int) $r['solde']) : null;
            return $r;
        }, $rows);
    }

    public function solde(int $idBudget): int
    {
        return (int) $this->db->fetchField(
            'SELECT b.montant + b.report_epargne + COALESCE(SUM(m.montant), 0)
             FROM budget_mensuel b
             LEFT JOIN mouvement_monnaie m ON m.id_budget = b.id_budget AND m.annulee = 0
             WHERE b.id_budget = ?',
            [$idBudget]
        );
    }
}