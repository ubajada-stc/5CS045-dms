<?php if (hasFlash('success')): ?>
    <div class="alert alert-success">
        <?= getFlash('success') ?>
    </div>
<?php endif; ?>

<?php if (hasFlash('error')): ?>
    <div class="alert alert-error">
        <?= getFlash('error') ?>
    </div>
<?php endif; ?>

<?php if (hasFlash('info')): ?>
    <div class="alert alert-info">
        <?= getFlash('info') ?>
    </div>
<?php endif; ?>

<?php if (hasFlash('warning')): ?>
    <div class="alert alert-warning">
        <?= getFlash('warning') ?>
    </div>
<?php endif; ?>