<?php
$erreurs = $erreurs ?? [];
$form    = $form ?? ['nom' => '', 'prenom' => '', 'email' => ''];

$champ = function (string $name, string $label, string $type = 'text', string $autocomplete = '') use ($erreurs, $form) {
    $value = $type === 'password' ? '' : ($form[$name] ?? '');
    ?>
    <label for="<?= $name ?>"><?= $label ?></label>
    <input type="<?= $type ?>" id="<?= $name ?>" name="<?= $name ?>"
           value="<?= htmlspecialchars($value) ?>"
           <?= $autocomplete ? 'autocomplete="' . $autocomplete . '"' : '' ?>
           class="<?= isset($erreurs[$name]) ? 'invalid' : '' ?>" required>
    <?php if (isset($erreurs[$name])): ?>
        <p class="field-error"><?= htmlspecialchars($erreurs[$name]) ?></p>
    <?php endif;
};
?>
<section class="card">
    <h1>Créer un compte</h1>

    <form action="/register" method="post" novalidate>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

        <?php $champ('nom', 'Nom', 'text', 'family-name'); ?>
        <?php $champ('prenom', 'Prénom', 'text', 'given-name'); ?>
        <?php $champ('email', 'Email', 'email', 'email'); ?>
        <?php $champ('mot_de_passe', 'Mot de passe (8 caractères minimum)', 'password', 'new-password'); ?>
        <?php $champ('confirmation', 'Confirmer le mot de passe', 'password', 'new-password'); ?>

        <button type="submit" class="btn">Créer mon compte</button>
    </form>

    <p class="switch">Déjà un compte ? <a href="/login">Se connecter</a></p>
</section>
