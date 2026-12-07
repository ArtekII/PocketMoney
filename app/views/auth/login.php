<div class="auth">
  <?php include __DIR__ . '/_intro.php'; ?>

  <section class="auth-form" aria-labelledby="titre-connexion">
    <h1 id="titre-connexion">Connexion</h1>

    <?php if (!empty($erreur)): ?>
      <p class="alerte" role="alert"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form action="/login" method="post" novalidate>
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

      <div class="champ">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>" autocomplete="email" required autofocus>
      </div>

      <div class="champ">
        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" autocomplete="current-password" required>
      </div>

      <button type="submit" class="bouton bouton-plein">Se connecter</button>
    </form>

    <p class="auth-bascule">Pas encore de compte ? <a href="/register">Créer un compte</a></p>
  </section>
</div>
