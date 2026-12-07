<?php

namespace app\controllers;

class AuthController
{
    public static function login()
    {
        \Flight::render('auth/login');
    }

    public static function doLogin()
    {
        $data = \Flight::request()->data;

        $_SESSION['user'] = [
            'id'   => 1,
            'name' => $data['user'] ?? 'guest'
        ];

        \Flight::redirect('/main');
    }

    public static function logout()
    {
        session_destroy();
        \Flight::redirect('/login');
    }
}
