<?php
if (!defined('APP_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

require_login();

$currentUser = auth_user();
$orderModel = new Order(db());
$orderId = (int) query('order', 0);
$order = $orderModel->getByIdForUser($orderId, (int) $currentUser['id']);

if ($order === null) {
    flash('error', 'الطلب المطلوب غير موجود.');
    redirect_to('orders');
}

$items = $orderModel->getItems($orderId);

require_once __DIR__ . '/../inc/header.php';
?>

<main>
      <section
        class="page-top d-flex justify-content-center align-items-center flex-column text-center"
      >
        <div class="page-top__overlay"></div>
        <div class="position-relative">
          <div class="page-top__title mb-3">
            <h2>تم استلام الطلب</h2>
          </div>
          <div class="page-top__breadcrumb">
            <a class="text-gray" href="<?= url('home') ?>">الرئيسية</a> /
            <span class="text-gray">تم استلام الطلب</span>
          </div>
        </div>
      </section>

      <section class="section-container profile my-5 py-5">
        <div class="text-center mb-5">
          <div class="success-gif m-auto">
            <img class="w-100" src="<?= base_url('assets/images/success.gif') ?>" alt="" />
          </div>
          <h4 class="mb-4">جاري تجهيز طلبك الآن</h4>
          <p class="mb-1">
            سيقوم أحد ممثلي خدمة العملاء بالتواصل معك لتأكيد الطلب
          </p>
          <p>برجاء الرد على الأرقام الغير مسجلة</p>
          <a class="primary-button text-decoration-none" href="<?= url('shop') ?>">تصفح منتجات اخري</a>
        </div>
        <div>
          <p>شكرًا لك. تم استلام طلبك.</p>
          <div class="d-flex flex-wrap gap-2">
            <div class="success__details">
              <p class="success__small">رقم الطلب:</p>
              <p class="fw-bolder"><?= (int) $order['id'] ?></p>
            </div>
            <div class="success__details">
              <p class="success__small">التاريخ:</p>
              <p class="fw-bolder"><?= e(format_date($order['created_at'])) ?></p>
            </div>
            <div class="success__details">
              <p class="success__small">البريد الإلكتروني:</p>
              <p class="fw-bolder"><?= e($order['user_email']) ?></p>
            </div>
            <div class="success__details">
              <p class="success__small">الإجمالي:</p>
              <p class="fw-bolder"><?= e(Book::formatPrice($order['total_price'])) ?></p>
            </div>
          </div>
        </div>
      </section>

      <section class="section-container">
        <h2>تفاصيل الطلب</h2>
        <table class="success__table w-100 mb-5">
          <thead>
            <tr class="border-0 bg-main text-white">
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
          </tbody>
        </table>
      </section>
      <section class="section-container mb-5">
        <h2>عنوان الفاتورة</h2>
        <div class="border p-3 rounded-3">
          <p class="mb-1"><?= e($order['user_name']) ?></p>
          <p class="mb-1"><?= e($order['shipping_address']) ?></p>
          <p class="mb-1"><?= e($order['phone']) ?></p>
          <p class="mb-1"><?= e($order['user_email']) ?></p>
        </div>
      </section>
    </main>

<?php
require_once __DIR__ . '/../inc/footer.php';
?>
