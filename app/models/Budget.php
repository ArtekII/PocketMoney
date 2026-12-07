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

    public function definir(int $idUser, string $mois, int $montant): void
    {
        $this->db->runQuery(
            'INSERT INTO budget_mensuel (id_utilisateur, date_mois, montant)
             VALUES (?, ?, ?)
             ON CONFLICT(id_utilisateur, date_mois)
             DO UPDATE SET montant = excluded.montant
             WHERE cloture = 0',
            [$idUser, $mois, $montant]
        );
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

        return array_map(fn($r) => $r->getData(), $rows);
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