<section class="card">
    <h1>Connexion</h1>

    <?php if (!empty($erreur)): ?>
        <p class="alert"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form action="/login" method="post" novalidate>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>" autocomplete="email" required autofocus>

        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" autocomplete="current-password" required>

        <button type="submit" class="btn">Se connecter</button>
    </form>

    <p class="switch">Pas encore de compte ? <a href="/register">Créer un compte</a></p>
</section>
