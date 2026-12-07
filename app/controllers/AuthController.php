<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Utilisateur;
use flight\Engine;
use PDOException;

class AuthController
{
    public function __construct(private Engine $app)
    {
    }

    public function showLogin(): void
    {
        $this->redirectIfLoggedIn();
        $this->render('auth/login', 'Connexion');
    }

    public function login(): void
    {
        $this->redirectIfLoggedIn();

        $data       = $this->app->request()->data;
        $email      = mb_strtolower(trim((string) $data->email));
        $motDePasse = (string) $data->mot_de_passe;

        $utilisateurs = new Utilisateur($this->app->db());
        $user = $email !== '' ? $utilisateurs->findByEmail($email) : null;

        if ($user === null || !password_verify($motDePasse, $user['mot_de_passe'])) {
            $this->render('auth/login', 'Connexion', [
                'erreur' => 'Email ou mot de passe incorrect.',
                'email'  => $email,
            ]);
            return;
        }

        if (password_needs_rehash($user['mot_de_passe'], PASSWORD_DEFAULT)) {
            $utilisateurs->updatePasswordHash((int) $user['id_utilisateur'], password_hash($motDePasse, PASSWORD_DEFAULT));
        }

        $this->startSession($user);
        $this->app->redirect('/accueil');
    }


    public function showRegister(): void
    {
        $this->redirectIfLoggedIn();
        $this->render('auth/register', 'Inscription');
    }

    public function register(): void
    {
        $this->redirectIfLoggedIn();

        $data  = $this->app->request()->data;
        $form  = [
            'nom'    => trim((string) $data->nom),
            'prenom' => trim((string) $data->prenom),
            'email'  => mb_strtolower(trim((string) $data->email)),
        ];
        $motDePasse   = (string) $data->mot_de_passe;
        $confirmation = (string) $data->confirmation;

        $utilisateurs = new Utilisateur($this->app->db());
        $erreurs = [];

        if ($form['nom'] === '' || mb_strlen($form['nom']) > 100) {
            $erreurs['nom'] = 'Le nom est obligatoire (100 caractères maximum).';
        }
        if ($form['prenom'] === '' || mb_strlen($form['prenom']) > 100) {
            $erreurs['prenom'] = 'Le prénom est obligatoire (100 caractères maximum).';
        }
        if (filter_var($form['email'], FILTER_VALIDATE_EMAIL) === false) {
            $erreurs['email'] = 'Adresse email invalide.';
        } elseif ($utilisateurs->emailExists($form['email'])) {
            $erreurs['email'] = 'Un compte existe déjà avec cette adresse email.';
        }
        if (mb_strlen($motDePasse) < 8) {
            $erreurs['mot_de_passe'] = 'Le mot de passe doit contenir au moins 8 caractères.';
        } elseif ($motDePasse !== $confirmation) {
            $erreurs['confirmation'] = 'Les deux mots de passe ne correspondent pas.';
        }

        if ($erreurs === []) {
            try {
                $id = $utilisateurs->create($form['nom'], $form['prenom'], $form['email'], $motDePasse);
            } catch (PDOException $e) {
                // UNIQUE(email) caught a duplicate created at the same moment by another request
                $erreurs['email'] = 'Un compte existe déjà avec cette adresse email.';
            }
        }

        if ($erreurs !== []) {
            $this->render('auth/register', 'Inscription', ['erreurs' => $erreurs, 'form' => $form]);
            return;
        }

        $this->startSession(['id_utilisateur' => $id] + $form);
        $this->app->redirect('/accueil');
    }

    /* ---------- Déconnexion ---------- */

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();

        $this->app->redirect('/login');
    }

    /* ---------- Helpers ---------- */

    private function startSession(array $user): void
    {
        // New session id after login, so an id stolen before login is useless
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id'     => (int) $user['id_utilisateur'],
            'nom'    => $user['nom'],
            'prenom' => $user['prenom'],
            'email'  => $user['email'],
        ];
    }

    private function redirectIfLoggedIn(): void
    {
        if (isset($_SESSION['user'])) {
            $this->app->redirect('/accueil');
            exit;
        }
    }

    private function render(string $view, string $title, array $data = []): void
    {
        $this->app->render($view, $data, 'content');
        $this->app->render('layouts/main', ['title' => $title, 'auth' => true]);
    }
}
