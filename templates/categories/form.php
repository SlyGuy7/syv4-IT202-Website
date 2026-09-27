<?php
/**
 * @var array<string, string> $values
 * @var array<string, string> $errors
 * @var bool $isNew
 */
$action = $isNew ? url('/categories') : url('/categories/' . $values['CategoryID']);
$cancel = $isNew ? url('/categories') : url('/categories/' . $values['CategoryID']);

$field = static function (string $name) use ($errors): string {
    return isset($errors[$name]) ? ' aria-invalid="true" aria-describedby="' . e($name) . '-error"' : '';
};
$error = static function (string $name) use ($errors): string {
    return isset($errors[$name]) ? '<p class="field__error" id="' . e($name) . '-error">' . e($errors[$name]) . '</p>' : '';
};
?>
<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="<?= e(url('/categories')) ?>">Categories</a><span aria-hidden="true">/</span>
    <?php if (!$isNew): ?>
        <a href="<?= e($cancel) ?>"><?= e($values['CategoryName']) ?></a><span aria-hidden="true">/</span><span>Edit</span>
    <?php else: ?>
        <span>New category</span>
    <?php endif; ?>
</nav>

<header class="page-header">
    <div>
        <h1><?= $isNew ? 'New category' : 'Edit category' ?></h1>
        <p class="muted">Categories group similar knives and tell staff which aisle they’re shelved in.</p>
    </div>
</header>

<?php if ($errors !== []): ?>
    <div class="alert alert--error" role="alert">
        <?= icon('alert') ?><span>Please fix the <?= count($errors) === 1 ? 'highlighted field' : count($errors) . ' highlighted fields' ?> below.</span>
    </div>
<?php endif; ?>

<form class="form card form--narrow" method="post" action="<?= e($action) ?>" novalidate>
    <?= csrf_field() ?>
    <div class="form__grid">
        <div class="field">
            <label for="CategoryID">Category ID</label>
            <input class="input mono" id="CategoryID" name="CategoryID" inputmode="numeric" value="<?= e($values['CategoryID']) ?>"
                <?= $isNew ? 'required' : 'readonly' ?><?= $field('CategoryID') ?>>
            <?= $error('CategoryID') ?: '<p class="field__hint">' . ($isNew ? 'Suggested next available ID.' : 'IDs can’t be changed.') . '</p>' ?>
        </div>
        <div class="field">
            <label for="CategoryCode">Code</label>
            <input class="input mono uppercase" id="CategoryCode" name="CategoryCode" maxlength="10" value="<?= e($values['CategoryCode']) ?>" placeholder="e.g. CHEF" required<?= $field('CategoryCode') ?>>
            <?= $error('CategoryCode') ?>
        </div>
        <div class="field field--wide">
            <label for="CategoryName">Name</label>
            <input class="input" id="CategoryName" name="CategoryName" maxlength="255" value="<?= e($values['CategoryName']) ?>" placeholder="e.g. Chef’s Knives" required<?= $field('CategoryName') ?>>
            <?= $error('CategoryName') ?>
        </div>
        <div class="field">
            <label for="AisleNumber">Aisle</label>
            <input class="input" id="AisleNumber" name="AisleNumber" type="number" min="0" max="999" value="<?= e($values['AisleNumber']) ?>" required<?= $field('AisleNumber') ?>>
            <?= $error('AisleNumber') ?>
        </div>
    </div>
    <div class="form__actions">
        <a class="btn btn--ghost" href="<?= e($cancel) ?>">Cancel</a>
        <button class="btn btn--primary" type="submit"><?= icon('check', 16) ?> <?= $isNew ? 'Add category' : 'Save changes' ?></button>
    </div>
</form>
