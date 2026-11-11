<?php
if (!defined('APP_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

require_login();

$currentUser = auth_user();
$orderModel = new Order(db());
$orderId = (int) query('id', 0);
$order = $orderModel->getByIdForUser($orderId, (int) $currentUser['id']);

if ($order === null) {
    flash('error', 'الطلب المطلوب غير موجود.');
    redirect_to('orders');
}

$items = $orderModel->getItems($orderId);

require_once __DIR__ . '/../inc/header.php';
?>

<main>
      <div
        class="page-top d-flex justify-content-center align-items-center flex-column text-center"
      >
        <div class="page-top__overlay"></div>
        <div class="position-relative">
          <div class="page-top__title mb-3">
            <h2>تفاصيل الطلب</h2>
          </div>
          <div class="page-top__breadcrumb">
            <a class="text-gray" href="<?= url('home') ?>">الرئيسية</a> /
            <a class="text-gray" href="<?= url('orders') ?>">الطلبات</a> /
            <span class="text-gray">#<?= (int) $order['id'] ?></span>
          </div>
        </div>
      </div>

      <section class="section-container my-5 py-5">
        <p>
          تم تقديم الطلب #<?= (int) $order['id'] ?> في <?= e(format_date($order['created_at'])) ?>
          وهو الآن بحالة <?= e(Order::statusLabel((string) $order['status'])) ?>.
        </p>

        <section>
          <h2>تفاصيل الطلب</h2>
          <table class="success__table w-100 mb-5">
            <thead>
              <tr class="border-0 bg-danger text-white">
                <th>المنتج</th>
                <th class="d-none d-md-table-cell">الإجمالي</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($items as $item): ?>
                <tr>
                  <td>
                    <div>
                      <a href="<?= url('product', ['id' => (int) $item['book_id']]) ?>"><?= e($item['book_name']) ?></a>
                      x <?= (int) $item['quantity'] ?>
                    </div>
                    <div>
                      <span class="fw-bold">المؤلف:</span>
                      <span><?= e($item['author_name']) ?></span>
                    </div>
                  </td>
                  <td><?= e(Book::formatPrice($item['subtotal'])) ?></td>
                </tr>
              <?php endforeach; ?>
              <tr>
                <th>الإجمالي:</th>
                <td class="fw-bold"><?= e(Book::formatPrice($order['total_price'])) ?></td>
              </tr>
              <tr>
                <th>وسيلة الدفع:</th>
                <td class="fw-bold"><?= e(Order::paymentLabel((string) $order['payment_method'])) ?></td>
              </tr>
            </tbody>
          </table>
        </section>
        <section class="mb-5">
          <h2>عنوان الفاتورة</h2>
          <div class="border p-3 rounded-3">
            <p class="mb-1"><?= e($order['user_name']) ?></p>
            <p class="mb-1"><?= e($order['shipping_address']) ?></p>
            <p class="mb-1"><?= e($order['phone']) ?></p>
            <p class="mb-1"><?= e($order['user_email']) ?></p>
            <?php if (!empty($order['notes'])): ?>
              <p class="mb-1">ملاحظات: <?= e($order['notes']) ?></p>
            <?php endif; ?>
          </div>
        </section>
      </section>
    </main>

<?php
require_once __DIR__ . '/../inc/footer.php';
?>
