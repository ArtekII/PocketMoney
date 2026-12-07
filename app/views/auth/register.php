<?php
$erreurs = $erreurs ?? [];
$form    = $form ?? ['nom' => '', 'prenom' => '', 'email' => ''];

$champ = function (string $name, string $label, string $type = 'text', string $autocomplete = '', string $aide = '') use ($erreurs, $form) {
    $value    = $type === 'password' ? '' : ($form[$name] ?? '');
    $erreur   = $erreurs[$name] ?? null;
    $decrit   = $erreur ? "$name-erreur" : ($aide ? "$name-aide" : '');
    ?>
    <div class="champ<?= $erreur ? ' champ-erreur' : '' ?>">
      <label for="<?= $name ?>"><?= $label ?></label>
      <input type="<?= $type ?>" id="<?= $name ?>" name="<?= $name ?>"
             value="<?= htmlspecialchars($value) ?>"
             <?= $autocomplete ? 'autocomplete="' . $autocomplete . '"' : '' ?>
             <?= $erreur ? 'aria-invalid="true"' : '' ?>
             <?= $decrit ? 'aria-describedby="' . $decrit . '"' : '' ?> required>
      <?php if ($erreur): ?>
        <p class="champ-message" id="<?= $name ?>-erreur"><?= htmlspecialchars($erreur) ?></p>
      <?php elseif ($aide): ?>
        <p class="champ-aide" id="<?= $name ?>-aide"><?= $aide ?></p>
      <?php endif; ?>
    </div>
    <?php
};
?>
<div class="auth">
  <?php include __DIR__ . '/_intro.php'; ?>

  <section class="auth-form" aria-labelledby="titre-inscription">
    <h1 id="titre-inscription">Créer un compte</h1>

    <form action="/register" method="post" novalidate>
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

      <div class="champs-duo">
        <?php $champ('prenom', 'Prénom', 'text', 'given-name'); ?>
        <?php $champ('nom', 'Nom', 'text', 'family-name'); ?>
      </div>
      <?php $champ('email', 'Email', 'email', 'email'); ?>
      <?php $champ('mot_de_passe', 'Mot de passe', 'password', 'new-password', '8 caractères minimum.'); ?>
      <?php $champ('confirmation', 'Confirme le mot de passe', 'password', 'new-password'); ?>

      <button type="submit" class="bouton bouton-plein">Créer mon compte</button>
    </form>

    <p class="auth-bascule">Déjà un compte ? <a href="/login">Se connecter</a></p>
  </section>
</div>
