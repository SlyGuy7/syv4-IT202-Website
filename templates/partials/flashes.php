<?php
$flashIcons = ['success' => 'check', 'error' => 'alert', 'info' => 'lock'];
$flashes = App\Session::takeFlashes();
?>
<?php if ($flashes !== []): ?>
    <div class="flashes">
        <?php foreach ($flashes as $flash): ?>
            <div class="alert alert--<?= e($flash['type']) ?>" role="<?= $flash['type'] === 'error' ? 'alert' : 'status' ?>">
                <?= icon($flashIcons[$flash['type']] ?? 'check') ?>
                <span><?= e($flash['message']) ?></span>
                <button type="button" class="alert__close" data-dismiss aria-label="Dismiss"><?= icon('x', 16) ?></button>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
