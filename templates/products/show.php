<?php
/** @var array<string, mixed> $product */
$m = margin($product['ListPrice'], $product['WholesalePrice']);
$profit = (float) $product['ListPrice'] - (float) $product['WholesalePrice'];
$markup = (float) $product['WholesalePrice'] > 0 ? $profit / (float) $product['WholesalePrice'] : 0.0;
?>
<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="<?= e(url('/products')) ?>">Products</a><span aria-hidden="true">/</span><span><?= e($product['ProductName']) ?></span>
</nav>

<header class="page-header">
    <div>
        <h1><?= e($product['ProductName']) ?></h1>
        <p class="page-header__meta">
            <span class="badge badge--neutral mono"><?= e($product['ProductCode']) ?></span>
            <?php if ($product['CategoryName'] !== null): ?>
                <a class="chip" href="<?= e(url('/categories/' . $product['CategoryID'])) ?>"><?= icon('folder', 14) ?> <?= e($product['CategoryName']) ?></a>
            <?php endif; ?>
            <span class="muted small">ID <?= e($product['ProductID']) ?></span>
        </p>
    </div>
    <div class="page-header__actions">
        <form method="post" action="<?= e(url('/products/' . $product['ProductID'] . '/delete')) ?>"
              data-confirm="Delete “<?= e($product['ProductName']) ?>”? This can’t be undone.">
            <?= csrf_field() ?>
            <button class="btn btn--danger-ghost" type="submit"><?= icon('trash', 16) ?> Delete</button>
        </form>
        <a class="btn btn--primary" href="<?= e(url('/products/' . $product['ProductID'] . '/edit')) ?>"><?= icon('pencil', 16) ?> Edit product</a>
    </div>
</header>

<?php if ($m < 0): ?>
    <div class="alert alert--error" role="alert">
        <?= icon('alert') ?><span>This product’s list price is <?= e(money(-$profit)) ?> below its wholesale cost.</span>
    </div>
<?php endif; ?>

<div class="grid grid--2-1">
    <section class="card">
        <header class="card__header"><h2>Details</h2></header>
        <p class="prose"><?= nl2br(e($product['Description'])) ?></p>
        <dl class="details">
            <div><dt>Blade material</dt><dd><?= e($product['BladeMaterial']) ?></dd></div>
            <div><dt>Category</dt><dd><?= e($product['CategoryName'] ?? '—') ?></dd></div>
            <div><dt>Product code</dt><dd class="mono"><?= e($product['ProductCode']) ?></dd></div>
            <div><dt>Date added</dt><dd><?= e(date_label($product['DateCreated'])) ?></dd></div>
        </dl>
    </section>

    <section class="card">
        <header class="card__header"><h2>Pricing</h2></header>
        <div class="price">
            <span class="price__label">List price</span>
            <span class="price__value"><?= e(money($product['ListPrice'])) ?></span>
        </div>
        <dl class="details details--stacked">
            <div><dt>Wholesale cost</dt><dd><?= e(money($product['WholesalePrice'])) ?></dd></div>
            <div><dt>Profit per unit</dt><dd class="<?= $profit < 0 ? 'text-danger' : 'text-success' ?>"><?= e(money($profit)) ?></dd></div>
            <div><dt>Margin</dt><dd><span class="badge badge--<?= margin_tone($m) ?>"><?= e(percent($m)) ?></span></dd></div>
            <div><dt>Markup</dt><dd><?= e(percent($markup)) ?></dd></div>
        </dl>
    </section>
</div>
