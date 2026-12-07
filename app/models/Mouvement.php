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

    /**
     * All of a user's expenses, newest first, with optional filters:
     *   'de' / 'a'  => month range 'YYYY-MM' (inclusive)
     *   'q'         => text searched in the description
     *   'annulees'  => true to include cancelled expenses
     */
    public function historique(int $idUser, array $filtres, int $limit, int $offset): array
    {
        [$where, $params] = $this->filtresHistorique($idUser, $filtres);
        $params[] = $limit;
        $params[] = $offset;

        $rows = $this->db->fetchAll(
            "SELECT m.id_mouvement, m.date_mouvement, m.description, m.montant, m.annulee,
                    b.date_mois, b.cloture
             FROM mouvement_monnaie m
             JOIN budget_mensuel b ON b.id_budget = m.id_budget
             WHERE $where
             ORDER BY m.date_mouvement DESC, m.id_mouvement DESC
             LIMIT ? OFFSET ?",
            $params
        );

        return array_map(fn($r) => $r->getData(), $rows);
    }

    /**
     * Number of expenses matching the filters, and their total (cancelled ones are not counted in the total).
     */
    public function statsHistorique(int $idUser, array $filtres): array
    {
        [$where, $params] = $this->filtresHistorique($idUser, $filtres);

        $row = $this->db->fetchRow(
            "SELECT COUNT(*) AS nombre,
                    COALESCE(SUM(CASE WHEN m.annulee = 0 THEN -m.montant END), 0) AS total
             FROM mouvement_monnaie m
             JOIN budget_mensuel b ON b.id_budget = m.id_budget
             WHERE $where",
            $params
        );

        return ['nombre' => (int) $row['nombre'], 'total' => (int) $row['total']];
    }

    /**
     * Builds the WHERE shared by historique() and statsHistorique().
     * The condition on b.id_utilisateur is what keeps users from seeing each other's expenses.
     */
    private function filtresHistorique(int $idUser, array $filtres): array
    {
        $where  = ['b.id_utilisateur = ?', 'm.montant < 0'];
        $params = [$idUser];

        // Months are filtered on b.date_mois (always YYYY-MM), not on date_mouvement whose format can vary
        if (!empty($filtres['de'])) {
            $where[]  = 'b.date_mois >= ?';
            $params[] = $filtres['de'];
        }
        if (!empty($filtres['a'])) {
            $where[]  = 'b.date_mois <= ?';
            $params[] = $filtres['a'];
        }
        if (($filtres['q'] ?? '') !== '') {
            // % and _ typed by the user are searched as normal characters
            $q = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $filtres['q']);
            $where[]  = "m.description LIKE ? ESCAPE '\\'";
            $params[] = '%' . $q . '%';
        }
        if (empty($filtres['annulees'])) {
            $where[] = 'm.annulee = 0';
        }

        return [implode(' AND ', $where), $params];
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