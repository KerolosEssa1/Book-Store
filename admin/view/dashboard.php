<?php

if (!defined('ADMIN_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

$pageTitle = 'لوحة التحكم';
$adminUser = admin_auth();

$bookModel = new Book(db());
$authorModel = new Author(db());
$categoryModel = new Categories(db());
$languageModel = new Language(db());
$userModel = new User(db());
$orderModel = new Order(db());

$totalBooks = $bookModel->countBooks();
$totalAuthors = $authorModel->countAuthors();
$totalCategories = $categoryModel->countCategories();
$totalLanguages = $languageModel->countLanguages();
$totalUsers = $userModel->countUsers();
$totalOrders = $orderModel->countAll();
$totalRevenue = $orderModel->totalRevenue();

$statuses = ['pending', 'shipped', 'delivered', 'cancelled'];
$statusCounts = [];
foreach ($statuses as $status) {
    $statusCounts[$status] = $orderModel->countByStatus($status);
}

$statusBadges = [
    'pending' => 'warning',
    'shipped' => 'info',
    'delivered' => 'success',
    'cancelled' => 'danger',
];

$recentOrders = array_slice($orderModel->getAll(), 0, 8);

require ADMIN_ROOT . '/inc/header.php';
?>
<div class="admin-page-head">
  <div>
    <h2>مرحباً، <?= e($adminUser['name'] ?? '') ?></h2>
    <p>نظرة سريعة على حالة المتجر وآخر الطلبات.</p>
  </div>
  <div class="admin-page-actions">
    <a class="admin-btn admin-btn-secondary" href="<?= admin_url('orders') ?>">
      <i class="fa-solid fa-receipt"></i>
      الطلبات
    </a>
    <a class="admin-btn admin-btn-primary" href="<?= admin_url('book-form') ?>">
      <i class="fa-solid fa-plus"></i>
      إضافة كتاب
    </a>
  </div>
</div>

<div class="admin-stat-grid">
  <div class="admin-stat-card">
    <div class="admin-stat-icon"><i class="fa-solid fa-book"></i></div>
    <div class="admin-stat-body"><span>إجمالي الكتب</span><strong><?= $totalBooks ?></strong></div>
  </div>
  <div class="admin-stat-card">
    <div class="admin-stat-icon"><i class="fa-solid fa-user-pen"></i></div>
    <div class="admin-stat-body"><span>المؤلفون</span><strong><?= $totalAuthors ?></strong></div>
  </div>
  <div class="admin-stat-card">
    <div class="admin-stat-icon"><i class="fa-solid fa-layer-group"></i></div>
    <div class="admin-stat-body"><span>التصنيفات</span><strong><?= $totalCategories ?></strong></div>
  </div>
  <div class="admin-stat-card">
    <div class="admin-stat-icon"><i class="fa-solid fa-language"></i></div>
    <div class="admin-stat-body"><span>اللغات</span><strong><?= $totalLanguages ?></strong></div>
  </div>
  <div class="admin-stat-card">
    <div class="admin-stat-icon"><i class="fa-solid fa-users"></i></div>
    <div class="admin-stat-body"><span>المستخدمون</span><strong><?= $totalUsers ?></strong></div>
  </div>
  <div class="admin-stat-card admin-stat-card--warning">
    <div class="admin-stat-icon"><i class="fa-solid fa-receipt"></i></div>
    <div class="admin-stat-body"><span>إجمالي الطلبات</span><strong><?= $totalOrders ?></strong></div>
  </div>
  <div class="admin-stat-card admin-stat-card--success">
    <div class="admin-stat-icon"><i class="fa-solid fa-sack-dollar"></i></div>
    <div class="admin-stat-body"><span>إجمالي الإيرادات</span><strong><?= e(Book::formatPrice($totalRevenue)) ?></strong></div>
  </div>
  <div class="admin-stat-card admin-stat-card--danger">
    <div class="admin-stat-icon"><i class="fa-solid fa-clock"></i></div>
    <div class="admin-stat-body"><span>طلبات قيد الانتظار</span><strong><?= $statusCounts['pending'] ?></strong></div>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <div>
      <h3>الطلبات حسب الحالة</h3>
      <p>توزيع الطلبات الحالي على حالات الطلب.</p>
    </div>
  </div>
  <div class="admin-card-body">
    <div class="admin-stat-grid" style="margin-bottom:0;">
      <?php foreach ($statuses as $status): ?>
        <div class="admin-stat-card">
          <div class="admin-stat-icon"><i class="fa-solid fa-circle-nodes"></i></div>
          <div class="admin-stat-body">
            <span><?= e(Order::statusLabel($status)) ?></span>
            <strong><?= $statusCounts[$status] ?></strong>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <div>
      <h3>أحدث الطلبات</h3>
      <p>آخر <?= count($recentOrders) ?> طلبات مسجلة في المتجر.</p>
    </div>
    <a class="admin-btn admin-btn-secondary admin-btn-sm" href="<?= admin_url('orders') ?>">
      عرض الكل
      <i class="fa-solid fa-arrow-left"></i>
    </a>
  </div>
  <div class="admin-table-wrap">
    <?php if (empty($recentOrders)): ?>
      <div class="admin-empty-state">
        <i class="fa-solid fa-receipt"></i>
        <h3>لا توجد طلبات بعد</h3>
        <p>ستظهر الطلبات هنا بعد إتمام أول عملية شراء من المتجر.</p>
      </div>
    <?php else: ?>
      <table class="admin-table">
        <thead>
          <tr>
            <th>الطلب</th>
            <th>العميل</th>
            <th>الحالة</th>
            <th>الإجمالي</th>
            <th>التاريخ</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($recentOrders as $order): ?>
            <tr>
              <td>#<?= (int) $order['id'] ?></td>
              <td>
                <strong><?= e($order['user_name'] ?? '') ?></strong>
                <br>
                <span class="admin-help"><?= e($order['user_email'] ?? '') ?></span>
              </td>
              <td>
                <span class="admin-badge admin-badge--<?= e($statusBadges[$order['status']] ?? 'info') ?>">
                  <?= e(Order::statusLabel((string) $order['status'])) ?>
                </span>
              </td>
              <td><?= e(Book::formatPrice($order['total_price'])) ?></td>
              <td><?= e(format_date($order['created_at'])) ?></td>
              <td>
                <a class="admin-btn admin-btn-ghost admin-btn-sm"
                  href="<?= admin_url('order-details', ['id' => (int) $order['id']]) ?>">
                  عرض
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>
<?php require ADMIN_ROOT . '/inc/footer.php'; ?>
