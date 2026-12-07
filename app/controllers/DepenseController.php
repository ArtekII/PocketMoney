<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Budget;
use app\models\Mouvement;
use Flight;

class DepenseController
{
    public static function ajouter(): void
    {
        $data = Flight::request()->data;
        $idUser = (int) ($_SESSION['user']['id'] ?? 0); 

        $description = trim((string) ($data['description'] ?? ''));
        $montant = (int) ($data['montant'] ?? 0);
        $date = (string) ($data['date'] ?? date('Y-m-d'));

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $_SESSION['erreur'] = 'Date invalide.';
            Flight::redirect('/accueil');
            return;
        }

        $mois = substr($date, 0, 7);
        $budget = (new Budget(Flight::db()))->trouver($idUser, $mois);

        if (!$budget) {
            $_SESSION['erreur'] = "Aucun budget défini pour $mois.";
        } elseif ((int) $budget['cloture'] === 1) {
            $_SESSION['erreur'] = 'Ce mois est clôturé.';
        } elseif ($montant <= 0 || $description === '') {
            $_SESSION['erreur'] = 'Description et montant (> 0) obligatoires.';
        } else {
            // dépense = montant négatif
            (new Mouvement(Flight::db()))->ajouter((int) $budget['id_budget'], -$montant, $description, $date);
        }

        Flight::redirect('/accueil?mois=' . $mois);
    }

    public static function annuler(string $id): void
    {
        $idUser = (int) ($_SESSION['user']['id'] ?? 0); 

        (new Mouvement(Flight::db()))->annuler((int) $id, $idUser);
        Flight::redirect(Flight::request()->referrer ?: '/accueil');
    }
}