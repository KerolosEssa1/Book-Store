<?php
if (!defined('APP_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

require_once __DIR__ . '/../inc/header.php';

$currentUser = auth_user();
$cartModel = new Cart(db());
$items = $cartModel->items();
$subtotal = $cartModel->subtotal();
?>

<main>
      <section
        class="page-top d-flex justify-content-center align-items-center flex-column text-center"
      >
        <div class="page-top__overlay"></div>
        <div class="position-relative">
          <div class="page-top__title mb-3">
            <h2>إتمام الطلب</h2>
          </div>
          <div class="page-top__breadcrumb">
            <a class="text-gray" href="<?= url('home') ?>">الرئيسية</a> /
            <span class="text-gray">إتمام الطلب</span>
          </div>
        </div>
      </section>

      <?php if (empty($items)): ?>
        <section class="section-container my-5 py-5 text-center">
          <p class="mb-3">سلة المشتريات فارغة. أضف كتباً قبل إتمام الطلب.</p>
          <a class="primary-button text-decoration-none" href="<?= url('shop') ?>">تصفح المنتجات</a>
        </section>
      <?php else: ?>
        <section class="section-container my-5 py-5 d-lg-flex">
          <div class="checkout__form-cont w-50 px-3 mb-5">
            <h4>الفاتورة </h4>
            <form class="checkout__form" action="<?= base_url('index.php?action=checkout-place') ?>" method="post">
              <?= csrf_field() ?>
              <input type="hidden" name="payment_method" value="cash_on_delivery">
              <div class="d-flex gap-3 mb-3">
                <div class="w-50">
                  <label for="first-name"
                    >الاسم الأول <span class="required">*</span></label
                  >
                  <input class="form__input" type="text" id="first-name" name="first_name" required />
                </div>
                <div class="w-50">
                  <label for="last-name"
                    >الاسم الأخير <span class="required">*</span></label
                  >
                  <input class="form__input" type="text" id="last-name" name="last_name" required />
                </div>
              </div>
              <div class="mb-3">
                <label for="city"
                  >المدينة / المحافظة<span class="required">*</span></label
                >
                <select class="form__input bg-transparent" id="city" name="city" required>
                  <option value="">اختر المحافظة</option>
                  <option value="القاهرة">القاهرة</option>
                  <option value="الإسكندرية">الإسكندرية</option>
                  <option value="طنطا">طنطا</option>
                  <option value="المحلة">المحلة</option>
                  <option value="المنصورة">المنصورة</option>
                  <option value="أخرى">أخرى</option>
                </select>
              </div>
              <div class="mb-3">
                <label for="address"
                  >العنوان بالكامل ( المنطقة -الشارع - رقم المنزل)<span
                    class="required"
                    >*</span
                  ></label
                >
                <input
                  class="form__input"
                  placeholder="رقم المنزل او الشارع / الحي"
                  type="text"
                  id="address"
                  name="address"
                  required
                />
              </div>
              <div class="mb-3">
                <label for="phone"
                  >رقم الهاتف<span class="required">*</span></label
                >
                <input class="form__input" type="text" id="phone" name="phone" required />
              </div>
              <div class="mb-3">
                <label for="email"
                  >البريد الإلكتروني<span class="required">*</span></label
                >
                <input class="form__input" type="email" id="email" name="email"
                  value="<?= e($currentUser['email'] ?? '') ?>" required />
              </div>
              <div class="mb-3">
                <h2>معلومات اضافية</h2>
                <label for="notes"
                  >ملاحظات الطلب (اختياري)</label
                >
                <textarea
                  class="form__input"
                  placeholder="ملاحظات حول الطلب, مثال: ملحوظة خاصة بتسليم الطلب."
                  id="notes"
                  name="notes"
                ></textarea>
              </div>
              <button class="primary-button w-100 py-2" type="submit">تاكيد الطلب</button>
            </form>
          </div>
          <div class="checkout__order-details-cont w-50 px-3">
            <h4>طلبك</h4>
            <div>
              <table class="w-100 checkout__table">
                <thead>
                  <tr class="border-0">
                    <th>المنتج</th>
                    <th>المجموع</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($items as $item): ?>
                    <tr>
                      <td>
                        <a class="text-black text-decoration-none" href="<?= url('product', ['id' => (int) $item['id']]) ?>">
                          <?= e($item['book_name']) ?>
                        </a>
                        × <?= (int) $item['quantity'] ?>
                      </td>
                      <td>
                        <div class="product__price text-center d-flex gap-2 flex-wrap">
                          <span class="product__price"><?= e(Book::formatPrice($item['subtotal'])) ?></span>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                  <tr>
                    <th>الإجمالي</th>
                    <td class="fw-bolder"><?= e(Book::formatPrice($subtotal)) ?></td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div class="checkout__payment py-3 px-4 mb-3">
              <p class="m-0 fw-bolder">الدفع نقدا عند الاستلام</p>
            </div>

            <p>الدفع عند التسليم مباشرة.</p>
          </div>
        </section>
      <?php endif; ?>
    </main>

<?php
require_once __DIR__ . '/../inc/footer.php';
?>
