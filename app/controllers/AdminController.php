<?php
namespace app\controllers;

class AdminController
{
    // Middleware pour vérifier l'accès
    protected static function checkAuth()
    {
        if (!isset($_SESSION['user'])) {
            \Flight::redirect('/');
            exit;
        }
    }

    // Méthode pour afficher le layout admin
    protected static function renderAdmin($view, $data = [])
    {
        self::checkAuth();

        \Flight::render($view, $data, 'content');
        \Flight::render('layouts/admin', array_merge([
            'title' => 'Admin',
            'page'  => ''
        ], $data));
    }

    public static function dashboard()
    {
        self::renderAdmin('main/dashboard', [
            'title' => 'Dashboard',
            'page'  => 'dashboard'
        ]);
    }

    public static function users()
    {
        self::renderAdmin('main/users', [
            'title' => 'Utilisateurs',
            'page'  => 'users'
        ]);
    }

    public static function forms()
    {
        self::checkAuth();

        \Flight::render('admin/form', [
            'title' => 'Forms',
            'page'  => 'forms'
        ]);
    }
}
