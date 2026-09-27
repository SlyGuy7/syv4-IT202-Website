<?php
/**
 * Layout for pages shown before signing in (and error pages when signed out).
 *
 * @var string $content
 * @var string $title
 */
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> · Culinary Knives Inventory</title>
    <link rel="icon" href="<?= e(url('/assets/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
    <script src="<?= e(asset('js/theme.js')) ?>"></script>
    <script src="<?= e(asset('js/app.js')) ?>" defer></script>
</head>
<body class="guest">
<main class="guest__main" id="main">
    <?php require __DIR__ . '/partials/flashes.php'; ?>
    <?= $content ?>
</main>
</body>
</html>
