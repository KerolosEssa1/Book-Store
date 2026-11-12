<?php

if (!defined('ADMIN_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

$pageTitle = 'الصفحة غير موجودة';
require ADMIN_ROOT . '/inc/header.php';
?>
<div class="admin-empty-state admin-empty-state--large">
  <i class="fa-solid fa-circle-exclamation"></i>
  <h2>404</h2>
  <p>الصفحة المطلوبة غير موجودة داخل لوحة الإدارة.</p>
  <a class="admin-btn admin-btn-primary" href="<?= admin_url('dashboard') ?>">العودة إلى لوحة التحكم</a>
</div>
<?php require ADMIN_ROOT . '/inc/footer.php'; ?>
