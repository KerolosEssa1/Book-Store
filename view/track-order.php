<?php
if (!defined('APP_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

$trackedOrder = $_SESSION['tracked_order'] ?? null;
$trackedItems = $_SESSION['tracked_items'] ?? [];
unset($_SESSION['tracked_order'], $_SESSION['tracked_items']);

require_once __DIR__ . '/../inc/header.php';
?>

<main>
      <section
        class="page-top d-flex justify-content-center align-items-center flex-column text-center"
      >
        <div class="page-top__overlay"></div>
        <div class="position-relative">
          <div class="page-top__title mb-3">
            <h2>تتبع طلبك</h2>
          </div>
          <div class="page-top__breadcrumb">
            <a class="text-gray" href="<?= url('home') ?>">الرئيسية</a> /
            <span class="text-gray">تتبع طلبك</span>
          </div>
        </div>
      </section>

      <section class="section-container my-5 py-5">
        <p class="mb-5">فضلًا أدخل رقم طلبك في الصندوق أدناه وأضغط زر لتتبعه "تتبع الطلب" لعرض حالته. بإمكانك العثور على رقم الطلب في البريد المرسل إليك والذي يحتوي على فاتورة تأكيد الطلب.</p>
        <form action="<?= url('track-order') ?>" method="post">
          <?= csrf_field() ?>
          <div class="mb-4">
            <label for="order-id">رقم الطلب</label>
            <input class="form__input" id="order-id" name="order_id" placeholder="ستجده في رسالة تأكيد طلبك." type="number" min="1" required>
          </div>
          <div class="mb-4">
            <label for="order-email">البريد الالكتروني للفاتورة</label>
            <input class="form__input" id="order-email" name="email" placeholder="البريد الالكتروني الذي استخدمته اثناء اتمام الطلب" type="email" required>
          </div>
          <button class="primary-button" type="submit">تتبع طلبك</button>
        </form>
      </section>

      <?php if ($trackedOrder !== null): ?>
        <section class="section-container mb-5">
          <h2>تفاصيل الطلب #<?= (int) $trackedOrder['id'] ?></h2>
          <p>
            تم تقديم الطلب في <?= e(format_date($trackedOrder['created_at'])) ?>
            وهو الآن بحالة <?= e(Order::statusLabel((string) $trackedOrder['status'])) ?>.
          </p>
          <table class="success__table w-100 mb-5">
            <thead>
              <tr class="border-0 bg-main text-white">
                <th>المنتج</th>
                <th class="d-none d-md-table-cell">الإجمالي</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($trackedItems as $item): ?>
                <tr>
                  <td>
                    <a href="<?= url('product', ['id' => (int) $item['book_id']]) ?>"><?= e($item['book_name']) ?></a>
                    x <?= (int) $item['quantity'] ?>
                  </td>
                  <td><?= e(Book::formatPrice($item['subtotal'])) ?></td>
                </tr>
              <?php endforeach; ?>
              <tr>
                <th>الإجمالي:</th>
                <td class="fw-bolder"><?= e(Book::formatPrice($trackedOrder['total_price'])) ?></td>
              </tr>
            </tbody>
          </table>
        </section>
      <?php endif; ?>
    </main>

<?php
require_once __DIR__ . '/../inc/footer.php';
?>
