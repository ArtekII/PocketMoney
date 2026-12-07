<?php

declare(strict_types=1);

namespace app\middlewares;

use flight\Engine;

/**
 * Protects every POST form against CSRF.
 * Forms must include: <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
 */
class CsrfMiddleware
{
    public function __construct(private Engine $app)
    {
    }

    public function before(array $params): void
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        // Makes $csrf available in every view
        $this->app->view()->set('csrf', $_SESSION['csrf_token']);

        if ($this->app->request()->method === 'POST') {
            $sent = (string) $this->app->request()->data->csrf_token;

            if (!hash_equals($_SESSION['csrf_token'], $sent)) {
                $this->app->halt(403, 'Session expirée. Rechargez la page et réessayez.');
            }
        }
    }
}
