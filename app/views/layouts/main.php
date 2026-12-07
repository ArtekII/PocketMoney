<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'PocketMoney') ?> · PocketMoney</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <header class="topbar">
        <a href="/" class="brand">PocketMoney</a>

        <?php if (isset($_SESSION['user'])): ?>
            <form action="/logout" method="post" class="logout">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                <span><?= htmlspecialchars($_SESSION['user']['prenom']) ?></span>
                <button type="submit" class="btn-link">Se déconnecter</button>
            </form>
        <?php endif; ?>
    </header>

    <main class="container<?= !empty($wide) ? ' container-wide' : '' ?>">
        <?= $content ?>
    </main>
</body>
</html>
