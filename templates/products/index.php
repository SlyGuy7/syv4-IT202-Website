<?php
/**
 * @var list<array<string, mixed>> $products
 * @var int $total
 * @var array{q: string, category: int|null, sort: string, dir: string, page: int} $filters
 * @var int $pages
 * @var array<int, string> $categories
 */
use App\Repositories\ProductRepository;

$base = ['q' => $filters['q'], 'category' => $filters['category'], 'sort' => $filters['sort'], 'dir' => $filters['dir']];
$filtered = $filters['q'] !== '' || $filters['category'] !== null;
$from = $total === 0 ? 0 : ($filters['page'] - 1) * ProductRepository::PER_PAGE + 1;
$to = min($total, $filters['page'] * ProductRepository::PER_PAGE);

// A sortable column header: clicking the active column flips the direction.
$sortLink = static function (string $key, string $label, string $class = '') use ($base, $filters): string {
    $isActive = $filters['sort'] === $key;
    $dir = $isActive && $filters['dir'] === 'asc' ? 'desc' : 'asc';
    $href = url_with('/products', ['dir' => $dir, 'sort' => $key] + $base);
    $aria = $isActive ? ' aria-sort="' . ($filters['dir'] === 'asc' ? 'ascending' : 'descending') . '"' : '';
    $arrow = $isActive ? icon($filters['dir'] === 'asc' ? 'chevron-up' : 'chevron-down', 14) : '';
    return '<th class="' . e($class) . '"' . $aria . '><a class="sort' . ($isActive ? ' is-active' : '') . '" href="' . e($href) . '">'
        . e($label) . $arrow . '</a></th>';
};
?>
<header class="page-header">
    <div>
        <h1>Products</h1>
        <p class="muted"><?= e(number_format($total)) ?> <?= $total === 1 ? 'product' : 'products' ?><?= $filtered ? ' match your filters' : ' in inventory' ?></p>
    </div>
    <div class="page-header__actions">
        <a class="btn" href="<?= e(url_with('/products/export.csv', ['q' => $filters['q'], 'category' => $filters['category']])) ?>"><?= icon('download', 16) ?> Export CSV</a>
        <a class="btn btn--primary" href="<?= e(url('/products/new')) ?>"><?= icon('plus', 16) ?> New product</a>
    </div>
</header>

<section class="card card--flush">
    <form class="toolbar" method="get" action="<?= e(url('/products')) ?>">
        <div class="input-icon">
            <?= icon('search', 16) ?>
            <label class="sr-only" for="q">Search</label>
            <input class="input" id="q" type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="Name, code, material or ID">
        </div>
        <label class="sr-only" for="category">Category</label>
        <select class="input select" id="category" name="category" data-autosubmit>
            <option value="">All categories</option>
            <?php foreach ($categories as $id => $name): ?>
                <option value="<?= e($id) ?>"<?= $filters['category'] === $id ? ' selected' : '' ?>><?= e($name) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="hidden" name="sort" value="<?= e($filters['sort']) ?>">
        <input type="hidden" name="dir" value="<?= e($filters['dir']) ?>">
        <button class="btn" type="submit">Apply</button>
        <?php if ($filtered): ?>
            <a class="btn btn--ghost" href="<?= e(url('/products')) ?>"><?= icon('x', 16) ?> Clear</a>
        <?php endif; ?>
    </form>

    <?php if ($products === []): ?>
        <div class="empty">
            <span class="empty__icon"><?= icon($filtered ? 'search' : 'package', 22) ?></span>
            <?php if ($filtered): ?>
                <p><strong>No products match those filters.</strong><br>Try a different search or category.</p>
                <a class="btn" href="<?= e(url('/products')) ?>">Clear filters</a>
            <?php else: ?>
                <p><strong>No products yet.</strong><br>Add your first knife to start tracking inventory.</p>
                <a class="btn btn--primary" href="<?= e(url('/products/new')) ?>"><?= icon('plus', 16) ?> New product</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table table--hover">
                <thead>
                <tr>
                    <?= $sortLink('id', 'ID', 'hide-sm') ?>
                    <?= $sortLink('name', 'Product') ?>
                    <?= $sortLink('category', 'Category', 'hide-sm') ?>
                    <?= $sortLink('material', 'Blade', 'hide-sm') ?>
                    <?= $sortLink('wholesale', 'Cost', 'num hide-sm') ?>
                    <?= $sortLink('price', 'List price', 'num') ?>
                    <?= $sortLink('margin', 'Margin', 'num') ?>
                    <th class="actions"><span class="sr-only">Actions</span></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($products as $product): ?>
                    <?php
                    $m = margin($product['ListPrice'], $product['WholesalePrice']);
                    $link = url('/products/' . $product['ProductID']);
                    ?>
                    <tr>
                        <td class="muted mono hide-sm"><?= e($product['ProductID']) ?></td>
                        <td>
                            <a class="table__title" href="<?= e($link) ?>"><?= e($product['ProductName']) ?></a>
                            <span class="table__sub mono"><?= e($product['ProductCode']) ?></span>
                        </td>
                        <td class="hide-sm">
                            <?php if ($product['CategoryName'] !== null): ?>
                                <a class="chip" href="<?= e(url_with('/products', ['category' => $product['CategoryID']])) ?>"><?= e($product['CategoryName']) ?></a>
                            <?php endif; ?>
                        </td>
                        <td class="hide-sm"><?= e($product['BladeMaterial']) ?></td>
                        <td class="num muted hide-sm"><?= e(money($product['WholesalePrice'])) ?></td>
                        <td class="num strong"><?= e(money($product['ListPrice'])) ?></td>
                        <td class="num"><span class="badge badge--<?= margin_tone($m) ?>"><?= e(percent($m)) ?></span></td>
                        <td class="actions">
                            <a class="icon-btn icon-btn--sm" href="<?= e(url('/products/' . $product['ProductID'] . '/edit')) ?>" aria-label="Edit <?= e($product['ProductName']) ?>" title="Edit"><?= icon('pencil', 16) ?></a>
                            <form method="post" action="<?= e(url('/products/' . $product['ProductID'] . '/delete')) ?>"
                                  data-confirm="Delete “<?= e($product['ProductName']) ?>”? This can’t be undone.">
                                <?= csrf_field() ?>
                                <button class="icon-btn icon-btn--sm icon-btn--danger" type="submit" aria-label="Delete <?= e($product['ProductName']) ?>" title="Delete"><?= icon('trash', 16) ?></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <footer class="pager">
            <span class="muted small">Showing <?= e($from) ?>–<?= e($to) ?> of <?= e($total) ?></span>
            <?php if ($pages > 1): ?>
                <nav class="pager__pages" aria-label="Pagination">
                    <?php if ($filters['page'] > 1): ?>
                        <a class="icon-btn icon-btn--sm" href="<?= e(url_with('/products', ['page' => $filters['page'] - 1] + $base)) ?>" aria-label="Previous page"><?= icon('chevron-left', 16) ?></a>
                    <?php endif; ?>
                    <?php for ($p = 1; $p <= $pages; $p++): ?>
                        <?php if ($p === $filters['page']): ?>
                            <span class="pager__page is-current" aria-current="page"><?= $p ?></span>
                        <?php else: ?>
                            <a class="pager__page" href="<?= e(url_with('/products', ['page' => $p] + $base)) ?>"><?= $p ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    <?php if ($filters['page'] < $pages): ?>
                        <a class="icon-btn icon-btn--sm" href="<?= e(url_with('/products', ['page' => $filters['page'] + 1] + $base)) ?>" aria-label="Next page"><?= icon('chevron-right', 16) ?></a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        </footer>
    <?php endif; ?>
</section>
