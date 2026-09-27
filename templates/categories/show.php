<?php
/**
 * @var array<string, mixed> $category
 * @var list<array<string, mixed>> $products
 */
$value = array_sum(array_map(static fn (array $p): float => (float) $p['ListPrice'], $products));
$cost = array_sum(array_map(static fn (array $p): float => (float) $p['WholesalePrice'], $products));
$count = count($products);
?>
<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="<?= e(url('/categories')) ?>">Categories</a><span aria-hidden="true">/</span><span><?= e($category['CategoryName']) ?></span>
</nav>

<header class="page-header">
    <div>
        <h1><?= e($category['CategoryName']) ?></h1>
        <p class="page-header__meta">
            <span class="badge badge--neutral mono"><?= e($category['CategoryCode']) ?></span>
            <span class="muted small"><?= icon('map-pin', 14) ?> Aisle <?= e($category['AisleNumber']) ?></span>
            <span class="muted small">Added <?= e(date_label($category['DateCreated'])) ?></span>
        </p>
    </div>
    <div class="page-header__actions">
        <form method="post" action="<?= e(url('/categories/' . $category['CategoryID'] . '/delete')) ?>"
              data-confirm="Delete the “<?= e($category['CategoryName']) ?>” category?">
            <?= csrf_field() ?>
            <button class="btn btn--danger-ghost" type="submit"<?= $count > 0 ? ' disabled title="Move or delete this category’s products first"' : '' ?>><?= icon('trash', 16) ?> Delete</button>
        </form>
        <a class="btn" href="<?= e(url('/categories/' . $category['CategoryID'] . '/edit')) ?>"><?= icon('pencil', 16) ?> Edit</a>
        <a class="btn btn--primary" href="<?= e(url_with('/products/new', ['category' => $category['CategoryID']])) ?>"><?= icon('plus', 16) ?> Add product</a>
    </div>
</header>

<section class="stats stats--3">
    <article class="stat">
        <div class="stat__head"><span>Products</span><span class="stat__icon"><?= icon('package') ?></span></div>
        <p class="stat__value"><?= e($count) ?></p>
    </article>
    <article class="stat">
        <div class="stat__head"><span>List value</span><span class="stat__icon"><?= icon('dollar') ?></span></div>
        <p class="stat__value"><?= e(money($value)) ?></p>
    </article>
    <article class="stat">
        <div class="stat__head"><span>Average margin</span><span class="stat__icon"><?= icon('trending') ?></span></div>
        <p class="stat__value"><?= e($value > 0 ? percent(($value - $cost) / $value) : '—') ?></p>
    </article>
</section>

<section class="card card--flush">
    <header class="card__header card__header--padded"><h2>Products in this category</h2></header>
    <?php if ($products === []): ?>
        <div class="empty">
            <span class="empty__icon"><?= icon('package', 22) ?></span>
            <p><strong>No products here yet.</strong></p>
            <a class="btn btn--primary" href="<?= e(url_with('/products/new', ['category' => $category['CategoryID']])) ?>"><?= icon('plus', 16) ?> Add a product</a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table table--hover">
                <thead>
                <tr><th>Product</th><th class="hide-sm">Blade</th><th class="num hide-sm">Cost</th><th class="num">List price</th><th class="num">Margin</th></tr>
                </thead>
                <tbody>
                <?php foreach ($products as $product): ?>
                    <?php $m = margin($product['ListPrice'], $product['WholesalePrice']); ?>
                    <tr>
                        <td>
                            <a class="table__title" href="<?= e(url('/products/' . $product['ProductID'])) ?>"><?= e($product['ProductName']) ?></a>
                            <span class="table__sub mono"><?= e($product['ProductCode']) ?></span>
                        </td>
                        <td class="hide-sm"><?= e($product['BladeMaterial']) ?></td>
                        <td class="num muted hide-sm"><?= e(money($product['WholesalePrice'])) ?></td>
                        <td class="num strong"><?= e(money($product['ListPrice'])) ?></td>
                        <td class="num"><span class="badge badge--<?= margin_tone($m) ?>"><?= e(percent($m)) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
