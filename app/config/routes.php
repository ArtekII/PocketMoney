<?php

use app\controllers\AccueilController;
use app\controllers\AuthController;
use app\controllers\BudgetController;
use app\controllers\DepenseController;
use app\controllers\HistoriqueController;
use app\middlewares\AuthMiddleware;
use app\middlewares\CsrfMiddleware;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/**
 * @var Router $router
 * @var Engine $app
 */

$router->group('', function (Router $router) use ($app) {

    $router->get('/', function () use ($app) {
        $app->redirect(isset($_SESSION['user']) ? '/accueil' : '/login');
    });

    $router->get('/login', [AuthController::class, 'showLogin']);
    $router->post('/login', [AuthController::class, 'login']);

    $router->get('/register', [AuthController::class, 'showRegister']);
    $router->post('/register', [AuthController::class, 'register']);

}, [SecurityHeadersMiddleware::class, CsrfMiddleware::class]);

$router->group('', function (Router $router) {

    $router->get('/accueil', [AccueilController::class, 'index']);
    $router->post('/logout', [AuthController::class, 'logout']);

    // Budget
    $router->post('/budget/definir', [BudgetController::class, 'definir']);

    // Dépenses
    $router->post('/depenses', [DepenseController::class, 'ajouter']);
    $router->post('/depenses/@id:[0-9]+/annuler', [DepenseController::class, 'annuler']);

    // Historique
    $router->get('/historique', [HistoriqueController::class, 'index']);

}, [SecurityHeadersMiddleware::class, CsrfMiddleware::class, AuthMiddleware::class]);