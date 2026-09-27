<?php
/**
 * @var array<string, mixed>|null $manager
 * @var array<string, string> $errors
 */
$error = static function (string $name) use ($errors): string {
    return isset($errors[$name]) ? '<p class="field__error" id="' . e($name) . '-error">' . e($errors[$name]) . '</p>' : '';
};
$invalid = static fn (string $name): string => isset($errors[$name]) ? ' aria-invalid="true" aria-describedby="' . e($name) . '-error"' : '';
$name = trim(($manager['firstName'] ?? '') . ' ' . ($manager['lastName'] ?? ''));
?>
<header class="page-header">
    <div>
        <h1>Account</h1>
        <p class="muted">Your profile and sign-in settings.</p>
    </div>
</header>

<div class="grid grid--1-2">
    <section class="card profile">
        <span class="avatar avatar--lg" aria-hidden="true"><?= e(initials($name)) ?></span>
        <h2><?= e($name) ?></h2>
        <p class="muted"><?= e($manager['emailAddress'] ?? '') ?></p>
        <dl class="details details--stacked">
            <div><dt>Role</dt><dd>Store manager</dd></div>
            <?php if (!empty($manager['pronouns'])): ?>
                <div><dt>Pronouns</dt><dd><?= e($manager['pronouns']) ?></dd></div>
            <?php endif; ?>
            <div><dt>Member since</dt><dd><?= e(date_label($manager['dateCreated'] ?? null)) ?></dd></div>
        </dl>
    </section>

    <section class="card">
        <header class="card__header"><h2>Change password</h2></header>
        <form class="form" method="post" action="<?= e(url('/account/password')) ?>" novalidate>
            <?= csrf_field() ?>
            <div class="field">
                <label for="current_password">Current password</label>
                <input class="input" id="current_password" type="password" name="current_password" autocomplete="current-password" required<?= $invalid('current_password') ?>>
                <?= $error('current_password') ?>
            </div>
            <div class="field">
                <label for="new_password">New password</label>
                <input class="input" id="new_password" type="password" name="new_password" autocomplete="new-password" minlength="<?= App\Controllers\AccountController::MIN_PASSWORD ?>" required<?= $invalid('new_password') ?>>
                <?= $error('new_password') ?: '<p class="field__hint">At least ' . App\Controllers\AccountController::MIN_PASSWORD . ' characters.</p>' ?>
            </div>
            <div class="field">
                <label for="confirm_password">Confirm new password</label>
                <input class="input" id="confirm_password" type="password" name="confirm_password" autocomplete="new-password" required<?= $invalid('confirm_password') ?>>
                <?= $error('confirm_password') ?>
            </div>
            <div class="form__actions">
                <button class="btn btn--primary" type="submit"><?= icon('lock', 16) ?> Update password</button>
            </div>
        </form>
    </section>
</div>
