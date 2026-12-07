<?php

declare(strict_types=1);

namespace app\controllers;

use flight\Engine;

/**
 * Page shown after login. Placeholder until the budget pages exist.
 */
class AccueilController
{
    public function __construct(private Engine $app)
    {
    }

    public function index(): void
    {
        $this->app->render('accueil', ['user' => $_SESSION['user']], 'content');
        $this->app->render('layouts/main', ['title' => 'Accueil']);
    }
}
