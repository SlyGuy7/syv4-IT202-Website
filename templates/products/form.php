<?php
/**
 * @var array<string, string> $values
 * @var array<string, string> $errors
 * @var bool $isNew
 * @var array<int, string> $categories
 */
$materials = ['Stainless Steel', 'High Carbon Steel', 'Damascus Steel', 'VG-10 Steel', 'Ceramic', 'Carbon Steel', 'Powder Steel'];
$action = $isNew ? url('/products') : url('/products/' . $values['ProductID']);
$cancel = $isNew ? url('/products') : url('/products/' . $values['ProductID']);

$field = static function (string $name) use ($errors): string {
    return isset($errors[$name])
        ? ' aria-invalid="true" aria-describedby="' . e($name) . '-error"'
        : '';
};
$error = static function (string $name) use ($errors): string {
    return isset($errors[$name]) ? '<p class="field__error" id="' . e($name) . '-error">' . e($errors[$name]) . '</p>' : '';
};
?>
<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="<?= e(url('/products')) ?>">Products</a><span aria-hidden="true">/</span>
    <?php if (!$isNew): ?>
        <a href="<?= e($cancel) ?>"><?= e($values['ProductName']) ?></a><span aria-hidden="true">/</span><span>Edit</span>
    <?php else: ?>
        <span>New product</span>
    <?php endif; ?>
</nav>

<header class="page-header">
    <div>
        <h1><?= $isNew ? 'New product' : 'Edit product' ?></h1>
        <p class="muted"><?= $isNew ? 'Add a knife to the inventory.' : 'Update this product’s details and pricing.' ?></p>
    </div>
</header>

<?php if ($errors !== []): ?>
    <div class="alert alert--error" role="alert">
        <?= icon('alert') ?><span>Please fix the <?= count($errors) === 1 ? 'highlighted field' : count($errors) . ' highlighted fields' ?> below.</span>
    </div>
<?php endif; ?>

<form class="form card" method="post" action="<?= e($action) ?>" novalidate>
    <?= csrf_field() ?>

    <fieldset class="form__section">
        <legend>Basics</legend>
        <div class="form__grid">
            <div class="field">
                <label for="ProductID">Product ID</label>
                <input class="input mono" id="ProductID" name="ProductID" inputmode="numeric" value="<?= e($values['ProductID']) ?>"
                    <?= $isNew ? 'required' : 'readonly' ?><?= $field('ProductID') ?>>
                <?= $error('ProductID') ?: ($isNew ? '<p class="field__hint">Suggested next available ID. Can’t be changed later.</p>' : '<p class="field__hint">IDs can’t be changed.</p>') ?>
            </div>
            <div class="field">
                <label for="ProductCode">Product code</label>
                <input class="input mono uppercase" id="ProductCode" name="ProductCode" maxlength="10" value="<?= e($values['ProductCode']) ?>" placeholder="e.g. CHF8" required<?= $field('ProductCode') ?>>
                <?= $error('ProductCode') ?: '<p class="field__hint">Up to 10 letters, numbers or dashes.</p>' ?>
            </div>
            <div class="field field--wide">
                <label for="ProductName">Name</label>
                <input class="input" id="ProductName" name="ProductName" maxlength="255" value="<?= e($values['ProductName']) ?>" placeholder="e.g. 8-inch Chef’s Knife" required<?= $field('ProductName') ?>>
                <?= $error('ProductName') ?>
            </div>
            <div class="field">
                <label for="CategoryID">Category</label>
                <select class="input select" id="CategoryID" name="CategoryID" required<?= $field('CategoryID') ?>>
                    <option value="">Choose a category…</option>
                    <?php foreach ($categories as $id => $name): ?>
                        <option value="<?= e($id) ?>"<?= $values['CategoryID'] === (string) $id ? ' selected' : '' ?>><?= e($name) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= $error('CategoryID') ?>
            </div>
            <div class="field">
                <label for="BladeMaterial">Blade material</label>
                <input class="input" id="BladeMaterial" name="BladeMaterial" list="materials" maxlength="50" value="<?= e($values['BladeMaterial']) ?>" required<?= $field('BladeMaterial') ?>>
                <datalist id="materials">
                    <?php foreach ($materials as $material): ?><option value="<?= e($material) ?>"><?php endforeach; ?>
                </datalist>
                <?= $error('BladeMaterial') ?>
            </div>
            <div class="field field--wide">
                <label for="Description">Description</label>
                <textarea class="input textarea" id="Description" name="Description" rows="4" maxlength="2000" data-counter required<?= $field('Description') ?>><?= e($values['Description']) ?></textarea>
                <?= $error('Description') ?: '<p class="field__hint" data-counter-for="Description">Shown on the product page.</p>' ?>
            </div>
        </div>
    </fieldset>

    <fieldset class="form__section">
        <legend>Pricing</legend>
        <div class="form__grid form__grid--pricing" data-margin-preview>
            <div class="field">
                <label for="WholesalePrice">Wholesale cost</label>
                <div class="input-prefix"><span>$</span>
                    <input class="input" id="WholesalePrice" name="WholesalePrice" inputmode="decimal" value="<?= e($values['WholesalePrice']) ?>" placeholder="0.00" required data-cost<?= $field('WholesalePrice') ?>>
                </div>
                <?= $error('WholesalePrice') ?>
            </div>
            <div class="field">
                <label for="ListPrice">List price</label>
                <div class="input-prefix"><span>$</span>
                    <input class="input" id="ListPrice" name="ListPrice" inputmode="decimal" value="<?= e($values['ListPrice']) ?>" placeholder="0.00" required data-price<?= $field('ListPrice') ?>>
                </div>
                <?= $error('ListPrice') ?>
            </div>
            <div class="margin-preview" aria-live="polite">
                <span class="margin-preview__label">Margin</span>
                <span class="margin-preview__value" data-margin-value>—</span>
                <span class="margin-preview__sub" data-margin-profit></span>
            </div>
        </div>
    </fieldset>

    <div class="form__actions">
        <a class="btn btn--ghost" href="<?= e($cancel) ?>">Cancel</a>
        <button class="btn btn--primary" type="submit"><?= icon('check', 16) ?> <?= $isNew ? 'Add product' : 'Save changes' ?></button>
    </div>
</form>
