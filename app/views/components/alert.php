<?php
$types = ['success', 'error', 'warning', 'info'];
foreach ($types as $type):
    $msg = SessionHelper::getFlash($type);
    if ($msg):
        $icon = match($type) {
            'success' => 'bi-check-circle-fill',
            'error'   => 'bi-exclamation-circle-fill',
            'warning' => 'bi-exclamation-triangle-fill',
            default   => 'bi-info-circle-fill',
        };
        $cls = match($type) {
            'success' => 'alert-success',
            'error'   => 'alert-danger',
            'warning' => 'alert-warning',
            default   => 'alert-info',
        };
?>
<div class="alert <?= $cls ?> alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
    <i class="bi <?= $icon ?>"></i>
    <span><?= htmlspecialchars($msg) ?></span>
    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
</div>
<?php endif; endforeach; ?>
