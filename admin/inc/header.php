<?php

if (!defined('ADMIN_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

$adminUser = admin_auth();
$adminAuthPage = $adminAuthPage ?? false;
$pageTitle = $pageTitle ?? 'لوحة الإدارة';
$activePage = $GLOBALS['adminPage'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> | لوحة الإدارة</title>
  <link rel="icon" href="<?= base_url('assets/images/logo.png') ?>" type="image/x-icon">
  <link rel="stylesheet" href="<?= base_url('assets/css/vendors/all.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/vendors/bootstrap.rtl.min.css') ?>">
  <link rel="stylesheet" href="<?= admin_asset('css/admin.css') ?>">
</head>

<body class="admin-body<?= $adminAuthPage ? ' admin-body--auth' : '' ?>">
  <?php if ($adminAuthPage): ?>
    <div class="admin-auth">
      <?php flash_messages(); ?>
  <?php else: ?>
    <div class="admin-shell">
      <?php require __DIR__ . '/sidebar.php'; ?>
      <div class="admin-sidebar-overlay" data-sidebar-close></div>
      <div class="admin-main">
        <header class="admin-topbar">
          <button class="admin-menu-toggle" type="button" data-sidebar-toggle aria-label="فتح القائمة">
            <i class="fa-solid fa-bars"></i>
          </button>
          <div class="admin-topbar-title">
            <h1><?= e($pageTitle) ?></h1>
            <span>إدارة متجر الكتب</span>
          </div>
          <div class="admin-topbar-actions">
            <a class="admin-store-link" href="<?= base_url('') ?>" target="_blank" rel="noopener">
              <i class="fa-solid fa-store"></i>
              <span>المتجر</span>
            </a>
            <div class="admin-user-chip">
              <i class="fa-solid fa-user-shield"></i>
              <span><?= e($adminUser['name'] ?? '') ?></span>
            </div>
            <form action="<?= admin_url('dashboard') ?>" method="post" class="m-0">
              <?= admin_csrf_field() ?>
              <input type="hidden" name="action" value="logout">
              <button class="admin-logout-btn" type="submit">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>خروج</span>
              </button>
            </form>
          </div>
        </header>
        <main class="admin-content">
          <?php flash_messages(); ?>
  <?php endif; ?>
