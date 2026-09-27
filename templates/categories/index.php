<?php
/** @var list<array<string, mixed>> $categories */
$totalProducts = array_sum(array_column($categories, 'ProductCount'));
?>
<header class="page-header">
    <div>
        <h1>Categories</h1>
        <p class="muted"><?= count($categories) ?> <?= count($categories) === 1 ? 'category' : 'categories' ?> · <?= e($totalProducts) ?> products</p>
    </div>
    <div class="page-header__actions">
        <a class="btn btn--primary" href="<?= e(url('/categories/new')) ?>"><?= icon('plus', 16) ?> New category</a>
    </div>
</header>

<?php if ($categories === []): ?>
    <section class="card">
        <div class="empty">
            <span class="empty__icon"><?= icon('folder', 22) ?></span>
            <p><strong>No categories yet.</strong><br>Categories group products and tell staff which aisle to find them in.</p>
            <a class="btn btn--primary" href="<?= e(url('/categories/new')) ?>"><?= icon('plus', 16) ?> New category</a>
        </div>
    </section>
<?php else: ?>
    <div class="tiles">
        <?php foreach ($categories as $category): ?>
            <a class="tile" href="<?= e(url('/categories/' . $category['CategoryID'])) ?>">
                <div class="tile__head">
                    <span class="tile__icon"><?= icon('folder') ?></span>
                    <span class="badge badge--neutral mono"><?= e($category['CategoryCode']) ?></span>
                </div>
                <h2 class="tile__title"><?= e($category['CategoryName']) ?></h2>
                <p class="tile__meta"><?= icon('map-pin', 14) ?> Aisle <?= e($category['AisleNumber']) ?></p>
                <div class="tile__foot">
                    <span><strong><?= e($category['ProductCount']) ?></strong> <?= $category['ProductCount'] === 1 ? 'product' : 'products' ?></span>
                    <span class="strong"><?= e(money($category['ListValue'])) ?></span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
