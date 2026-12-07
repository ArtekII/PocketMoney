<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Budget;
use app\models\Mouvement;
use flight\Engine;

class HistoriqueController
{
    private const PAR_PAGE = 20;

    public function __construct(private Engine $app)
    {
    }

    public function index(): void
    {
        $idUser = (int) $_SESSION['user']['id'];
        $query  = $this->app->request()->query;

        // ---- Filters (from the URL, so a filtered view can be bookmarked)
        $de = $this->moisValide((string) ($query->de ?? ''));
        $a  = $this->moisValide((string) ($query->a ?? ''));
        if ($de !== '' && $a !== '' && $de > $a) {
            [$de, $a] = [$a, $de];
        }

        $filtres = [
            'de'       => $de,
            'a'        => $a,
            'q'        => mb_substr(trim((string) ($query->q ?? '')), 0, 100),
            'annulees' => ($query->annulees ?? '') === '1',
        ];

        // ---- Expenses list + totals
        $mouvements = new Mouvement($this->app->db());
        $stats      = $mouvements->statsHistorique($idUser, $filtres);

        $pages = max(1, (int) ceil($stats['nombre'] / self::PAR_PAGE));
        $page  = min(max(1, (int) ($query->page ?? 1)), $pages);

        $depenses = $mouvements->historique($idUser, $filtres, self::PAR_PAGE, ($page - 1) * self::PAR_PAGE);

        // ---- Per-month summary, limited to the same month range
        $tousLesMois = (new Budget($this->app->db()))->resumeParMois($idUser);
        $resume = array_values(array_filter(
            $tousLesMois,
            fn(array $r) => ($de === '' || $r['date_mois'] >= $de) && ($a === '' || $r['date_mois'] <= $a)
        ));

        $this->app->render('historique', [
            'filtres'  => $filtres,
            'depenses' => $depenses,
            'stats'    => $stats,
            'page'     => $page,
            'pages'    => $pages,
            'resume'   => $resume,
            'epargneTotale' => Budget::epargneTotale($tousLesMois),
        ], 'content');

        $this->app->render('layouts/main', ['title' => 'Historique', 'wide' => true, 'nav' => 'historique']);
    }

    private function moisValide(string $mois): string
    {
        return preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $mois) ? $mois : '';
    }
}
