<?php $connecte = isset($_SESSION['user']); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'PocketMoney') ?> · PocketMoney</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="preload" href="/fonts/bitter-var.woff" as="font" type="font/woff" crossorigin>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body class="<?= !empty($auth) ? 'page-auth' : '' ?>">
    <a class="skip" href="#contenu">Aller au contenu</a>

    <header class="topbar">
        <a href="/" class="marque">
            <svg class="marque-piece" viewBox="0 0 32 32" aria-hidden="true">
                <circle cx="16" cy="16" r="14"/>
                <circle cx="16" cy="16" r="9.5" class="marque-piece-cercle"/>
            </svg>
            PocketMoney
        </a>

        <?php if ($connecte): ?>
            <nav class="nav" aria-label="Navigation principale">
                <a href="/accueil" <?= ($nav ?? '') === 'accueil' ? 'aria-current="page"' : '' ?>>Mon mois</a>
                <a href="/historique" <?= ($nav ?? '') === 'historique' ? 'aria-current="page"' : '' ?>>Historique</a>
            </nav>

            <form action="/logout" method="post" class="compte">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                <span class="compte-nom"><?= htmlspecialchars($_SESSION['user']['prenom']) ?></span>
                <button type="submit" class="lien">Se déconnecter</button>
            </form>
        <?php endif; ?>
    </header>

    <main id="contenu" class="feuille<?= !empty($wide) ? ' feuille-large' : '' ?>">
        <?= $content ?>
    </main>
</body>
</html>
