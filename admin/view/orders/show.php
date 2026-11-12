<?php

if (!defined('ADMIN_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

$pageTitle = 'تفاصيل الطلب';
$orderId = (int) query('id', 0);
$orderModel = new Order(db());
$order = $orderId > 0 ? $orderModel->getById($orderId) : null;

if ($order === null) {
    flash('error', 'الطلب المطلوب غير موجود.');
    admin_redirect('orders');
}

$orderItems = $orderModel->getItems($orderId);
$allowedStatuses = ['pending', 'shipped', 'delivered', 'cancelled'];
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
    <h2>الطلب #<?= (int) $order['id'] ?></h2>
    <p>تم إنشاء الطلب بتاريخ <?= e(format_date($order['created_at'])) ?>.</p>
  </div>
  <div class="admin-page-actions">
    <a class="admin-btn admin-btn-secondary" href="<?= admin_url('orders') ?>">
      <i class="fa-solid fa-arrow-right"></i>
      العودة إلى الطلبات
    </a>
  </div>
</div>

<div class="admin-detail-grid">
  <div class="admin-detail-card">
    <h3>بيانات العميل</h3>
    <dl class="admin-detail-list">
      <div>
        <dt>الاسم</dt>
        <dd><?= e($order['user_name'] ?? '') ?></dd>
      </div>
      <div>
        <dt>البريد الإلكتروني</dt>
        <dd><?= e($order['user_email'] ?? '') ?></dd>
      </div>
      <div>
        <dt>الهاتف</dt>
        <dd><?= e($order['phone'] ?? '—') ?></dd>
      </div>
      <div>
        <dt>عنوان الشحن</dt>
        <dd><?= e($order['shipping_address'] ?? '—') ?></dd>
      </div>
    </dl>
  </div>

  <div class="admin-detail-card">
    <h3>بيانات الطلب</h3>
    <dl class="admin-detail-list">
      <div>
        <dt>رقم الطلب</dt>
        <dd>#<?= (int) $order['id'] ?></dd>
      </div>
      <div>
        <dt>طريقة الدفع</dt>
        <dd><?= e(Order::paymentLabel((string) ($order['payment_method'] ?? ''))) ?></dd>
      </div>
      <div>
        <dt>الإجمالي</dt>
        <dd><?= e(Book::formatPrice($order['total_price'])) ?></dd>
      </div>
      <div>
        <dt>الحالة الحالية</dt>
        <dd>
          <span class="admin-badge admin-badge--<?= e($statusBadges[$order['status']] ?? 'info') ?>">
            <?= e(Order::statusLabel((string) $order['status'])) ?>
          </span>
        </dd>
      </div>
    </dl>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <div>
      <h3>تحديث حالة الطلب</h3>
      <p>سيتم تطبيق الحالة الجديدة على الطلب مباشرة.</p>
    </div>
  </div>
  <div class="admin-card-body">
    <form action="<?= admin_url('order-details', ['id' => (int) $order['id']]) ?>" method="post"
      class="admin-status-form">
      <?= admin_csrf_field() ?>
      <input type="hidden" name="action" value="update-order">
      <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
      <select name="status" aria-label="حالة الطلب">
        <?php foreach ($allowedStatuses as $allowedStatus): ?>
          <option value="<?= e($allowedStatus) ?>" <?= ($order['status'] ?? '') === $allowedStatus ? 'selected' : '' ?>>
            <?= e(Order::statusLabel($allowedStatus)) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <button class="admin-btn admin-btn-primary" type="submit">
        <i class="fa-solid fa-floppy-disk"></i>
        حفظ الحالة
      </button>
    </form>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <div>
      <h3>عناصر الطلب</h3>
      <p>إجمالي القطع: <?= array_sum(array_map(static fn(array $item): int => (int) $item['quantity'], $orderItems)) ?></p>
    </div>
  </div>
  <div class="admin-table-wrap">
    <?php if (empty($orderItems)): ?>
      <div class="admin-empty-state">
        <i class="fa-solid fa-box-open"></i>
        <h3>لا توجد عناصر</h3>
        <p>لم يتم العثور على عناصر مرتبطة بهذا الطلب.</p>
      </div>
    <?php else: ?>
      <table class="admin-table">
        <thead>
          <tr>
            <th>الكتاب</th>
            <th>السعر</th>
            <th>الكمية</th>
            <th>المجموع</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($orderItems as $item): ?>
            <tr>
              <td>
                <div class="admin-book-cell">
                  <img class="admin-book-thumb"
                    src="<?= e(Book::imageUrl($item['image'] ?? '', (int) $item['book_id'])) ?>"
                    alt="<?= e($item['book_name']) ?>">
                  <div>
                    <strong><?= e($item['book_name']) ?></strong>
                    <span><?= e($item['author_name']) ?></span>
                  </div>
                </div>
              </td>
              <td><?= e(Book::formatPrice($item['price'])) ?></td>
              <td><?= (int) $item['quantity'] ?></td>
              <td><strong><?= e(Book::formatPrice($item['subtotal'])) ?></strong></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>

<?php if (!empty($order['notes'])): ?>
  <div class="admin-card">
    <div class="admin-card-header">
      <div>
        <h3>ملاحظات العميل</h3>
      </div>
    </div>
    <div class="admin-card-body">
      <p class="m-0"><?= nl2br(e($order['notes'])) ?></p>
    </div>
  </div>
<?php endif; ?>
<?php require ADMIN_ROOT . '/inc/footer.php'; ?>
