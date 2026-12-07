<?php

declare(strict_types=1);

namespace app\middlewares;

use flight\Engine;

/**
 * Blocks pages that need a logged-in user.
 */
class AuthMiddleware
{
    public function __construct(private Engine $app)
    {
    }

    public function before(array $params): void
    {
        if (!isset($_SESSION['user'])) {
            $this->app->redirect('/login');
            exit;
        }
    }
}
