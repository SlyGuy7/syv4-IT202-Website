<?php
/**
 * @var array{products: int, categories: int, listTotal: float, wholesaleTotal: float, avgMargin: float, belowCost: int} $stats
 * @var list<array<string, mixed>> $categories
 * @var list<array<string, mixed>> $recent
 * @var list<array<string, mixed>> $belowCost
 */
$user = App\Auth::user();
$hour = (int) date('G');
$greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
$maxValue = max(1.0, ...array_map(static fn (array $c): float => (float) $c['ListValue'], $categories ?: [['ListValue' => 0]]));
?>
<header class="page-header">
    <div>
        <h1><?= e($greeting) ?>, <?= e($user['firstName'] ?? 'there') ?></h1>
        <p class="muted">Here’s where your inventory stands today.</p>
    </div>
    <div class="page-header__actions">
        <a class="btn" href="<?= e(url('/products/export.csv')) ?>"><?= icon('download', 16) ?> Export CSV</a>
        <a class="btn btn--primary" href="<?= e(url('/products/new')) ?>"><?= icon('plus', 16) ?> New product</a>
    </div>
</header>

<section class="stats" data-live-stats="<?= e(url('/api/stats')) ?>" aria-label="Inventory totals">
    <article class="stat">
        <div class="stat__head"><span>Products</span><span class="stat__icon"><?= icon('package') ?></span></div>
        <p class="stat__value" data-stat="products"><?= e(number_format($stats['products'])) ?></p>
        <p class="stat__meta"><span data-stat="categories"><?= e($stats['categories']) ?></span> categories</p>
    </article>
    <article class="stat">
        <div class="stat__head"><span>Inventory value</span><span class="stat__icon"><?= icon('dollar') ?></span></div>
        <p class="stat__value" data-stat="listTotal" data-format="money"><?= e(money($stats['listTotal'])) ?></p>
        <p class="stat__meta">at list price</p>
    </article>
    <article class="stat">
        <div class="stat__head"><span>Wholesale cost</span><span class="stat__icon"><?= icon('layers') ?></span></div>
        <p class="stat__value" data-stat="wholesaleTotal" data-format="money"><?= e(money($stats['wholesaleTotal'])) ?></p>
        <p class="stat__meta">what the stock cost us</p>
    </article>
    <article class="stat">
        <div class="stat__head"><span>Average margin</span><span class="stat__icon"><?= icon('trending') ?></span></div>
        <p class="stat__value" data-stat="avgMargin" data-format="percent"><?= e(percent($stats['avgMargin'])) ?></p>
        <p class="stat__meta"><span class="live-dot" aria-hidden="true"></span> Live · <span data-live-updated>updated <?= e(date('g:i:s A')) ?></span></p>
    </article>
</section>

<div class="grid grid--2-1">
    <section class="card">
        <header class="card__header">
            <h2>Inventory by category</h2>
            <a class="link" href="<?= e(url('/categories')) ?>">All categories <?= icon('arrow-right', 14) ?></a>
        </header>
        <?php if ($categories === []): ?>
            <div class="empty">
                <p>No categories yet.</p>
                <a class="btn btn--primary" href="<?= e(url('/categories/new')) ?>"><?= icon('plus', 16) ?> Add a category</a>
            </div>
        <?php else: ?>
            <ul class="bars">
                <?php foreach ($categories as $category): ?>
                    <?php $pct = round((float) $category['ListValue'] / $maxValue * 100, 1); ?>
                    <li class="bars__row">
                        <a class="bars__label" href="<?= e(url('/categories/' . $category['CategoryID'])) ?>"><?= e($category['CategoryName']) ?></a>
                        <svg class="bars__track" viewBox="0 0 100 10" preserveAspectRatio="none" role="img"
                             aria-label="<?= e(money($category['ListValue'])) ?> across <?= e($category['ProductCount']) ?> products">
                            <rect class="bars__bg" width="100" height="10"/>
                            <rect class="bars__fill" width="<?= e($pct) ?>" height="10"/>
                        </svg>
                        <span class="bars__value"><?= e(money($category['ListValue'])) ?></span>
                        <span class="bars__count"><?= e($category['ProductCount']) ?> <?= $category['ProductCount'] === 1 ? 'item' : 'items' ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section class="card">
        <header class="card__header">
            <h2>Needs attention</h2>
            <?php if ($belowCost !== []): ?><span class="badge badge--danger"><?= count($belowCost) ?></span><?php endif; ?>
        </header>
        <?php if ($belowCost === []): ?>
            <div class="empty empty--compact">
                <span class="empty__icon empty__icon--success"><?= icon('check', 22) ?></span>
                <p><strong>All clear.</strong><br>Every product is priced above its wholesale cost.</p>
            </div>
        <?php else: ?>
            <p class="muted small">These products sell for less than they cost.</p>
            <ul class="attention">
                <?php foreach ($belowCost as $product): ?>
                    <li>
                        <a href="<?= e(url('/products/' . $product['ProductID'])) ?>">
                            <strong><?= e($product['ProductName']) ?></strong>
                            <span class="muted small"><?= e(money($product['ListPrice'])) ?> list · <?= e(money($product['WholesalePrice'])) ?> cost</span>
                        </a>
                        <span class="badge badge--danger"><?= e(money((float) $product['ListPrice'] - (float) $product['WholesalePrice'])) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</div>

<section class="card">
    <header class="card__header">
        <h2>Recently added</h2>
        <a class="link" href="<?= e(url_with('/products', ['sort' => 'created', 'dir' => 'desc'])) ?>">View all <?= icon('arrow-right', 14) ?></a>
    </header>
    <?php if ($recent === []): ?>
        <div class="empty">
            <p>No products yet.</p>
            <a class="btn btn--primary" href="<?= e(url('/products/new')) ?>"><?= icon('plus', 16) ?> Add your first product</a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead>
                <tr><th>Product</th><th class="hide-sm">Category</th><th class="num">List price</th><th class="num">Margin</th><th class="hide-sm">Added</th></tr>
                </thead>
                <tbody>
                <?php foreach ($recent as $product): ?>
                    <?php $m = margin($product['ListPrice'], $product['WholesalePrice']); ?>
                    <tr>
                        <td>
                            <a class="table__title" href="<?= e(url('/products/' . $product['ProductID'])) ?>"><?= e($product['ProductName']) ?></a>
                            <span class="table__sub"><?= e($product['ProductCode']) ?></span>
                        </td>
                        <td class="hide-sm"><?= e($product['CategoryName'] ?? '—') ?></td>
                        <td class="num"><?= e(money($product['ListPrice'])) ?></td>
                        <td class="num"><span class="badge badge--<?= margin_tone($m) ?>"><?= e(percent($m)) ?></span></td>
                        <td class="nowrap hide-sm"><?= e(date_label($product['DateCreated'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
