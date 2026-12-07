<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<?php include __DIR__ . '/../partials/head.php'; ?>

<body data-page="<?= $page ?? '' ?>" class="admin-layout">

<div class="admin-wrapper" id="admin-wrapper">

    <?php include __DIR__ . '/../partials/header.php'; ?>
    <?php include __DIR__ . '/../partials/sidebar.php'; ?>

    <main class="admin-main">
        <?= $content ?>
    </main>

    <?php include __DIR__ . '/../partials/footer.php'; ?>

</div>

</body>
</html>
