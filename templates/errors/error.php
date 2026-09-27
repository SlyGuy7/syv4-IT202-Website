<?php
/**
 * @var string $title
 * @var int $status
 * @var string $message
 */
?>
<div class="error-page">
    <p class="error-page__code"><?= e($status) ?></p>
    <h1><?= e($title) ?></h1>
    <p class="muted"><?= e($message) ?></p>
    <div class="error-page__actions">
        <?php if (App\Auth::check()): ?>
            <a class="btn btn--primary" href="<?= e(url('/')) ?>"><?= icon('dashboard', 16) ?> Back to dashboard</a>
            <a class="btn" href="<?= e(url('/products')) ?>">Browse products</a>
        <?php else: ?>
            <a class="btn btn--primary" href="<?= e(url('/login')) ?>">Go to sign in</a>
        <?php endif; ?>
    </div>
</div>
