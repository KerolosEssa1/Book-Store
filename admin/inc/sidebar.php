<?php

if (!defined('ADMIN_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

$activePage = $GLOBALS['adminPage'] ?? 'dashboard';
$activeGroups = [
    'book-form' => 'books',
    'order-details' => 'orders',
];
$currentNav = $activeGroups[$activePage] ?? $activePage;

$navItems = [
    ['page' => 'dashboard', 'label' => 'لوحة التحكم', 'icon' => 'fa-gauge-high'],
    ['page' => 'books', 'label' => 'الكتب', 'icon' => 'fa-book'],
    ['page' => 'authors', 'label' => 'المؤلفون', 'icon' => 'fa-user-pen'],
    ['page' => 'categories', 'label' => 'التصنيفات', 'icon' => 'fa-layer-group'],
    ['page' => 'languages', 'label' => 'اللغات', 'icon' => 'fa-language'],
    ['page' => 'orders', 'label' => 'الطلبات', 'icon' => 'fa-receipt'],
    ['page' => 'users', 'label' => 'المستخدمون', 'icon' => 'fa-users'],
];
?>
<aside class="admin-sidebar" id="adminSidebar">
  <a class="admin-brand" href="<?= admin_url('dashboard') ?>">
    <img src="<?= base_url('assets/images/logo.png') ?>" alt="مكتبة">
    <div>
      <strong>لوحة الإدارة</strong>
      <span>متجر الكتب</span>
    </div>
  </a>

  <nav class="admin-nav">
    <?php foreach ($navItems as $item): ?>
      <a class="admin-nav-link<?= $currentNav === $item['page'] ? ' active' : '' ?>"
        href="<?= admin_url($item['page']) ?>">
        <i class="fa-solid <?= e($item['icon']) ?>"></i>
        <span><?= e($item['label']) ?></span>
      </a>
    <?php endforeach; ?>
  </nav>

  <div class="admin-sidebar-footer">
    <a class="admin-nav-link" href="<?= base_url('') ?>" target="_blank" rel="noopener">
      <i class="fa-solid fa-store"></i>
      <span>زيارة المتجر</span>
    </a>
    <form action="<?= admin_url('dashboard') ?>" method="post" class="m-0">
      <?= admin_csrf_field() ?>
      <input type="hidden" name="action" value="logout">
      <button class="admin-nav-link admin-nav-button" type="submit">
        <i class="fa-solid fa-right-from-bracket"></i>
        <span>تسجيل الخروج</span>
      </button>
    </form>
  </div>
</aside>
