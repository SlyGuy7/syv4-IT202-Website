<?php
/**
 * @var string $email
 * @var string|null $error
 */
$demo = App\Config::get('APP_DEMO') === 'true';
?>
<div class="auth">
    <section class="auth__panel" aria-hidden="true">
        <div class="auth__brand">
            <span class="brand__mark brand__mark--lg"><?= icon('knife', 26) ?></span>
            <span>Culinary Knives</span>
        </div>
        <div class="auth__pitch">
            <h2>Every blade, every aisle, one dashboard.</h2>
            <ul class="auth__points">
                <li><?= icon('package') ?> Track products, pricing and margins</li>
                <li><?= icon('folder') ?> Organize stock by category and aisle</li>
                <li><?= icon('trending') ?> Live inventory totals and CSV export</li>
            </ul>
        </div>
        <p class="auth__foot">Inventory management for the shop floor.</p>
    </section>

    <section class="auth__form-wrap">
        <form class="auth__form" method="post" action="<?= e(url('/login')) ?>" novalidate>
            <?= csrf_field() ?>
            <div class="auth__mobile-brand">
                <span class="brand__mark"><?= icon('knife', 20) ?></span><strong>Culinary Knives</strong>
            </div>
            <h1>Sign in</h1>
            <p class="muted">Store managers only. Use the account your administrator created for you.</p>

            <?php if ($error !== null): ?>
                <div class="alert alert--error" role="alert"><?= icon('alert') ?><span><?= e($error) ?></span></div>
            <?php endif; ?>

            <div class="field">
                <label for="email">Email</label>
                <input class="input" id="email" type="email" name="email" value="<?= e($email) ?>" autocomplete="username" required autofocus>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <div class="input-group">
                    <input class="input" id="password" type="password" name="password" autocomplete="current-password" required>
                    <button type="button" class="input-group__btn" data-toggle-password="password" aria-label="Show password">Show</button>
                </div>
            </div>
            <button class="btn btn--primary btn--block" type="submit">Sign in <?= icon('arrow-right', 16) ?></button>

            <?php if ($demo): ?>
                <div class="demo-hint">
                    <strong>Demo account</strong>
                    <span>demo@culinaryknives.com · sharpknives</span>
                </div>
            <?php endif; ?>
        </form>
    </section>
</div>
