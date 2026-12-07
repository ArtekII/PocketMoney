<?php

declare(strict_types=1);

namespace app\middlewares;

use app\models\Budget;
use flight\Engine;

/**
 * Blocks pages that need a logged-in user, and closes past months.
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

        // Months that are over get closed automatically, so their savings are final
        (new Budget($this->app->db()))->cloturerMoisPasses((int) $_SESSION['user']['id'], date('Y-m'));
    }
}
