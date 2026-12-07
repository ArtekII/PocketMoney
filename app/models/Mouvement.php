<?php

declare(strict_types=1);

namespace app\models;

use flight\database\PdoWrapper;

class Mouvement
{
    public function __construct(private PdoWrapper $db)
    {
    }

    public function ajouter(int $idBudget, int $montant, string $description, string $date): void
    {
        $this->db->runQuery(
            'INSERT INTO mouvement_monnaie (id_budget, montant, description, date_mouvement)
             VALUES (?, ?, ?, ?)',
            [$idBudget, $montant, $description, $date]
        );
    }

    public function listerParBudget(int $idBudget): array
    {
        $rows = $this->db->fetchAll(
            'SELECT * FROM mouvement_monnaie
             WHERE id_budget = ?
             ORDER BY date_mouvement DESC, id_mouvement DESC',
            [$idBudget]
        );

        return array_map(fn($r) => $r->getData(), $rows);
    }

    public function annuler(int $idMouvement, int $idUser): bool
    {
        $stmt = $this->db->runQuery(
            'UPDATE mouvement_monnaie SET annulee = 1
             WHERE id_mouvement = ?
               AND annulee = 0
               AND id_budget IN (
                   SELECT id_budget FROM budget_mensuel
                   WHERE id_utilisateur = ? AND cloture = 0
               )',
            [$idMouvement, $idUser]
        );

        return $stmt->rowCount() > 0;
    }
}