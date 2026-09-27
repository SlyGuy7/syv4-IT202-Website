<?php
/**
 * App shell for signed-in managers: sidebar navigation, top bar with search, flash messages.
 *
 * @var string $content
 * @var string $title
 * @var string $active
 */
$user = App\Auth::user();
$nav = [
    'dashboard' => ['/', 'Dashboard', 'dashboard'],
    'products' => ['/products', 'Products', 'package'],
    'categories' => ['/categories', 'Categories', 'folder'],
];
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
<body class="app">
<a class="skip-link" href="#main">Skip to content</a>

<aside class="sidebar" id="sidebar" aria-label="Main navigation">
    <a class="brand" href="<?= e(url('/')) ?>">
        <span class="brand__mark"><?= icon('knife', 20) ?></span>
        <span class="brand__text"><strong>Culinary Knives</strong><small>Inventory</small></span>
    </a>

    <nav class="nav">
        <?php foreach ($nav as $key => [$href, $label, $iconName]): ?>
            <a class="nav__link" href="<?= e(url($href)) ?>"<?= ($active ?? '') === $key ? ' aria-current="page"' : '' ?>>
                <?= icon($iconName) ?><span><?= e($label) ?></span>
            </a>
        <?php endforeach; ?>

        <p class="nav__label">Quick add</p>
        <a class="nav__link" href="<?= e(url('/products/new')) ?>"><?= icon('plus') ?><span>New product</span></a>
        <a class="nav__link" href="<?= e(url('/categories/new')) ?>"><?= icon('plus') ?><span>New category</span></a>
    </nav>

    <?php if ($user !== null): ?>
        <div class="sidebar__footer">
            <a class="user-card" href="<?= e(url('/account')) ?>"<?= ($active ?? '') === 'account' ? ' aria-current="page"' : '' ?>>
                <span class="avatar" aria-hidden="true"><?= e(initials($user['name'])) ?></span>
                <span class="user-card__text">
                    <strong><?= e($user['name']) ?></strong>
                    <small><?= e($user['email']) ?></small>
                </span>
            </a>
            <div class="sidebar__actions">
                <button type="button" class="icon-btn" data-theme-toggle aria-label="Toggle dark mode" title="Toggle dark mode">
                    <span class="only-light"><?= icon('moon') ?></span><span class="only-dark"><?= icon('sun') ?></span>
                </button>
                <form method="post" action="<?= e(url('/logout')) ?>">
                    <?= csrf_field() ?>
                    <button type="submit" class="icon-btn" aria-label="Sign out" title="Sign out"><?= icon('logout') ?></button>
                </form>
            </div>
        </div>
    <?php endif; ?>
</aside>
<div class="sidebar-backdrop" data-nav-close hidden></div>

<div class="shell">
    <header class="topbar">
        <button type="button" class="icon-btn topbar__menu" data-nav-toggle aria-controls="sidebar" aria-expanded="false" aria-label="Open menu">
            <?= icon('menu', 20) ?>
        </button>
        <form class="search" method="get" action="<?= e(url('/products')) ?>" role="search">
            <?= icon('search', 16) ?>
            <label class="sr-only" for="global-search">Search products</label>
            <input id="global-search" type="search" name="q" placeholder="Search products by name, code or material…" autocomplete="off" data-search-shortcut>
            <kbd class="search__kbd">/</kbd>
        </form>
    </header>

    <main id="main" class="main" tabindex="-1">
        <?php require __DIR__ . '/partials/flashes.php'; ?>
        <?= $content ?>
    </main>

    <footer class="footer">
        <span>© <?= date('Y') ?> Culinary Knives Inventory</span>
        <span>Built by Steven Vernikov · IT-202</span>
    </footer>
</div>
</body>
</html>
