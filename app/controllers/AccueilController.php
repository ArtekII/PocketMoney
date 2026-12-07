<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Budget;
use app\models\Mouvement;
use flight\Engine;

class AccueilController
{
    public function __construct(private Engine $app)
    {
    }

    public function index(): void
    {
        $user = $_SESSION['user'];
        $idUser = (int) $user['id'];

        $mois = (string) ($this->app->request()->query['mois'] ?? date('Y-m'));
        if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $mois)) {
            $mois = date('Y-m');
        }

        $budgetModel = new Budget($this->app->db());
        $mouvementModel = new Mouvement($this->app->db());

        $budget = $budgetModel->trouver($idUser, $mois);

        $moisPrecedent = Budget::moisPrecedent($mois);

        // Aujourd'hui si on est dans le mois affiché, sinon le 1er du mois
        $dateDefaut = $mois === date('Y-m') ? date('Y-m-d') : $mois . '-01';

        $erreur = $_SESSION['erreur'] ?? null;
        unset($_SESSION['erreur']);

        $this->app->render('accueil', [
            'user' => $user,
            'mois' => $mois,
            'budget' => $budget,
            'dateDefaut' => $dateDefaut,
            'mouvements' => $budget ? $mouvementModel->listerParBudget((int) $budget['id_budget']) : [],
            'solde' => $budget ? $budgetModel->solde((int) $budget['id_budget']) : 0,
            'erreur' => $erreur,
            'moisPrecedent' => $moisPrecedent,
            'epargnePrecedente' => $budgetModel->epargneDuMois($idUser, $moisPrecedent),
            'epargneTotale' => Budget::epargneTotale($budgetModel->resumeParMois($idUser)),
        ], 'content');

        $this->app->render('layouts/main', ['title' => 'Accueil', 'wide' => true, 'nav' => 'accueil']);
    }
}