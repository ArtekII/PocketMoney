<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Budget;
use flight\Engine;

class BudgetController
{
    public function __construct(private Engine $app)
    {
    }

    public function definir(): void
    {
        $data    = $this->app->request()->data;
        $mois    = (string) ($data->mois ?? '');
        $montant = (int) ($data->montant ?? -1);
        $idUser  = (int) $_SESSION['user']['id'];

        if ($montant < 0 || !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $mois)) {
            $_SESSION['erreur'] = 'Budget invalide.';
            $this->app->redirect('/accueil');
            return;
        }

        $budgets = new Budget($this->app->db());
        $budget  = $budgets->trouver($idUser, $mois);

        if ($mois < date('Y-m') || ($budget !== null && (int) $budget['cloture'] === 1)) {
            $_SESSION['erreur'] = 'Ce mois est clôturé : son budget ne peut plus être modifié.';
        } else {
            // Leftover of the previous month, added only if the user ticked the box
            $report = 0;
            if (($data->ajouter_epargne ?? '') === '1') {
                $report = $budgets->epargneDuMois($idUser, Budget::moisPrecedent($mois)) ?? 0;
            }

            $budgets->definir($idUser, $mois, $montant, $report);
        }

        $this->app->redirect('/accueil?mois=' . $mois);
    }
}
