<?php

if (!defined('ADMIN_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

$pageTitle = 'الطلبات';
$search = trim((string) query('search', ''));
$status = (string) query('status', '');
$allowedStatuses = ['pending', 'shipped', 'delivered', 'cancelled'];

if (!in_array($status, $allowedStatuses, true)) {
    $status = '';
}

$orderModel = new Order(db());
$orders = $orderModel->getAll();

if ($status !== '') {
    $orders = array_values(array_filter(
        $orders,
        static fn(array $order): bool => ($order['status'] ?? '') === $status
    ));
}

if ($search !== '') {
    $orders = array_values(array_filter(
        $orders,
        static function (array $order) use ($search): bool {
            $haystack = implode(' ', [
                (string) ($order['id'] ?? ''),
                (string) ($order['user_name'] ?? ''),
                (string) ($order['user_email'] ?? ''),
            ]);

            return stripos($haystack, $search) !== false;
        }
    ));
}

$statusBadges = [
    'pending' => 'warning',
    'shipped' => 'info',
    'delivered' => 'success',
    'cancelled' => 'danger',
];

require ADMIN_ROOT . '/inc/header.php';
?>
<div class="admin-page-head">
  <div>
    <h2>الطلبات</h2>
    <p>مراجعة الطلبات وتحديث حالاتها ومتابعة تفاصيل كل طلب.</p>
  </div>
</div>

<div class="admin-card">
  <form class="admin-search-bar" action="<?= base_url('admin/index.php') ?>" method="get">
    <input type="hidden" name="page" value="orders">
    <input type="search" name="search" value="<?= e($search) ?>" placeholder="ابحث برقم الطلب أو اسم العميل...">
    <select name="status" aria-label="حالة الطلب">
      <option value="">كل الحالات</option>
      <?php foreach ($allowedStatuses as $allowedStatus): ?>
        <option value="<?= e($allowedStatus) ?>" <?= $status === $allowedStatus ? 'selected' : '' ?>>
          <?= e(Order::statusLabel($allowedStatus)) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <button class="admin-btn admin-btn-primary" type="submit">
      <i class="fa-solid fa-magnifying-glass"></i>
      بحث
    </button>
    <a class="admin-btn admin-btn-secondary" href="<?= admin_url('orders') ?>">إعادة تعيين</a>
  </form>

  <div class="admin-table-wrap">
    <?php if (empty($orders)): ?>
      <div class="admin-empty-state">
        <i class="fa-solid fa-receipt"></i>
        <h3>لا توجد طلبات مطابقة</h3>
        <p>لم يتم العثور على طلبات تطابق البحث أو عامل التصفية المحدد.</p>
      </div>
    <?php else: ?>
      <table class="admin-table">
        <thead>
          <tr>
            <th>الطلب</th>
            <th>العميل</th>
            <th>القطع</th>
            <th>الإجمالي</th>
            <th>التاريخ</th>
            <th>الحالة</th>
            <th>إجراءات</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($orders as $order): ?>
            <tr>
              <td><strong>#<?= (int) $order['id'] ?></strong></td>
              <td>
                <strong><?= e($order['user_name'] ?? '') ?></strong>
                <br>
                <span class="admin-help"><?= e($order['user_email'] ?? '') ?></span>
              </td>
              <td><?= (int) ($order['items_count'] ?? 0) ?></td>
              <td><?= e(Book::formatPrice($order['total_price'])) ?></td>
              <td><?= e(format_date($order['created_at'])) ?></td>
              <td>
                <form action="<?= admin_url('orders') ?>" method="post" class="admin-status-form">
                  <?= admin_csrf_field() ?>
                  <input type="hidden" name="action" value="update-order">
                  <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
                  <select name="status" aria-label="تحديث حالة الطلب">
                    <?php foreach ($allowedStatuses as $allowedStatus): ?>
                      <option value="<?= e($allowedStatus) ?>" <?= ($order['status'] ?? '') === $allowedStatus ? 'selected' : '' ?>>
                        <?= e(Order::statusLabel($allowedStatus)) ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                  <button class="admin-btn admin-btn-soft admin-btn-sm" type="submit" title="حفظ الحالة">
                    <i class="fa-solid fa-check"></i>
                  </button>
                </form>
                <span class="admin-badge admin-badge--<?= e($statusBadges[$order['status']] ?? 'info') ?>" style="margin-top:6px;">
                  <?= e(Order::statusLabel((string) $order['status'])) ?>
                </span>
              </td>
              <td>
                <a class="admin-btn admin-btn-ghost admin-btn-sm"
                  href="<?= admin_url('order-details', ['id' => (int) $order['id']]) ?>">
                  <i class="fa-solid fa-eye"></i>
                  تفاصيل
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
