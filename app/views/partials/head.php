<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $title ?? 'Admin' ?></title>

    <!-- Favicons -->
    <link rel="icon" type="image/svg+xml" href="/assets/icons/favicon.svg">
    <link rel="icon" type="image/png" href="/assets/icons/favicon.png">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <?php if (!empty($pageMeta) && is_array($pageMeta)) : ?>
        <?php foreach ($pageMeta as $meta) : ?>
            <?php if (!empty($meta['name']) && isset($meta['content'])) : ?>
                <meta name="<?= $meta['name'] ?>" content="<?= $meta['content'] ?>">
            <?php elseif (!empty($meta['property']) && isset($meta['content'])) : ?>
                <meta property="<?= $meta['property'] ?>" content="<?= $meta['content'] ?>">
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- CSS -->
    <link rel="stylesheet" href="/assets/main-BQhM7myw.css">

    <!-- JS (Vite / modules) -->
    <script type="module" src="/assets/vendor-bootstrap-C9iorZI5.js"></script>
    <script type="module" src="/assets/vendor-charts-DGwYAWel.js"></script>
    <script type="module" src="/assets/vendor-ui-CflGdlft.js"></script>
    <script type="module" src="/assets/main-B24LRf0x.js"></script>
    <?php if (!empty($pageScript)) : ?>
        <script type="module" src="<?= $pageScript ?>"></script>
    <?php endif; ?>
    <?php if (!empty($pageScripts) && is_array($pageScripts)) : ?>
        <?php foreach ($pageScripts as $script) : ?>
            <script type="module" src="<?= $script ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
