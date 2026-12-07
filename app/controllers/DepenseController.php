<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Budget;
use app\models\Mouvement;
use flight\Engine;

class DepenseController
{
    public function __construct(private Engine $app)
    {
    }

    public function ajouter(): void
    {
        $data        = $this->app->request()->data;
        $idUser      = (int) $_SESSION['user']['id'];
        $description = trim((string) ($data->description ?? ''));
        $montant     = (int) ($data->montant ?? 0);
        $date        = (string) ($data->date ?? '');

        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $p) || !checkdate((int) $p[2], (int) $p[3], (int) $p[1])) {
            $_SESSION['erreur'] = 'Date invalide.';
            $this->app->redirect('/accueil');
            return;
        }

        $mois   = substr($date, 0, 7);
        $budget = (new Budget($this->app->db()))->trouver($idUser, $mois);

        if ($budget === null) {
            $_SESSION['erreur'] = "Aucun budget défini pour $mois.";
        } elseif ((int) $budget['cloture'] === 1) {
            $_SESSION['erreur'] = 'Ce mois est clôturé.';
        } elseif ($montant <= 0 || $description === '') {
            $_SESSION['erreur'] = 'Description et montant (> 0) obligatoires.';
        } else {
            // dépense = montant négatif
            (new Mouvement($this->app->db()))->ajouter((int) $budget['id_budget'], -$montant, $description, $date);
        }

        $this->app->redirect('/accueil?mois=' . $mois);
    }

    public function annuler(string $id): void
    {
        $idUser = (int) $_SESSION['user']['id'];

        // Month shown before the click, sent by the form; only used to come back to the same page
        $mois = (string) ($this->app->request()->data->mois ?? '');
        if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $mois)) {
            $mois = date('Y-m');
        }

        $annule = (new Mouvement($this->app->db()))->annuler((int) $id, $idUser);
        if (!$annule) {
            $_SESSION['erreur'] = 'Impossible d\'annuler ce mouvement (introuvable, déjà annulé ou mois clôturé).';
        }

        $this->app->redirect('/accueil?mois=' . $mois);
    }
}
