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