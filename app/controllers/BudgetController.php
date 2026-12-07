<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Budget;
use Flight;

class BudgetController
{
    public static function definir(): void
    {
        $data = Flight::request()->data;
        $mois = (string) ($data['mois'] ?? date('Y-m'));
        $montant = (int) ($data['montant'] ?? 0);
       $idUser = (int) ($_SESSION['user']['id'] ?? 0); 

        if ($montant < 0 || !preg_match('/^\d{4}-\d{2}$/', $mois)) {
            $_SESSION['erreur'] = 'Budget invalide.';
            Flight::redirect('/accueil');
            return;
        }

        (new Budget(Flight::db()))->definir($idUser, $mois, $montant);
        Flight::redirect('/accueil?mois=' . $mois);
    }
}