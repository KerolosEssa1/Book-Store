<?php

if (!defined('ADMIN_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

$adminAuthPage = true;
$pageTitle = 'تسجيل الدخول';
require ADMIN_ROOT . '/inc/header.php';
?>
<div class="admin-login-card">
  <div class="admin-login-brand">
    <img src="<?= base_url('assets/images/logo.png') ?>" alt="مكتبة">
    <h1>لوحة الإدارة</h1>
    <p>سجّل الدخول بحساب إداري للوصول إلى لوحة التحكم.</p>
  </div>

  <form action="<?= admin_url('login') ?>" method="post" class="admin-login-form">
    <?= admin_csrf_field() ?>
    <input type="hidden" name="action" value="login">

    <div class="admin-form-group">
      <label for="email">البريد الإلكتروني</label>
      <div class="admin-input-icon">
        <i class="fa-solid fa-envelope"></i>
        <input id="email" type="email" name="email" autocomplete="username" required autofocus>
      </div>
    </div>

    <div class="admin-form-group">
      <label for="password">كلمة المرور</label>
      <div class="admin-input-icon">
        <i class="fa-solid fa-key"></i>
        <input id="password" type="password" name="password" autocomplete="current-password" required>
      </div>
    </div>

    <button class="admin-btn admin-btn-primary admin-login-submit" type="submit">
      <i class="fa-solid fa-right-to-bracket"></i>
      دخول لوحة الإدارة
    </button>
  </form>

  <a class="admin-login-store-link" href="<?= base_url('') ?>">
    <i class="fa-solid fa-arrow-right"></i>
    العودة إلى المتجر
  </a>
</div>
<?php require ADMIN_ROOT . '/inc/footer.php'; ?>
