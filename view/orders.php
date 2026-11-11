<?php
if (!defined('APP_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

require_once __DIR__ . '/../inc/header.php';

$currentUser = auth_user();
$orders = (new Order(db()))->getByUser((int) $currentUser['id']);
?>

<main>
    <section class="page-top d-flex justify-content-center align-items-center flex-column text-center ">
      <div class="page-top__overlay"></div>
      <div class="position-relative">
        <div class="page-top__title mb-3">
          <h2>حسابي</h2>
        </div>
        <div class="page-top__breadcrumb">
          <a class="text-gray" href="<?= url('home') ?>">الرئيسية</a> /
          <span class="text-gray">حسابي</span>
        </div>
      </div>
    </section>

    <section class="section-container profile my-3 my-md-5 py-5 d-md-flex gap-5">
      <div class="profile__right">
        <div class="profile__user mb-3 d-flex gap-3 align-items-center">
          <div class="profile__user-img rounded-circle overflow-hidden">
            <img class="w-100" src="<?= base_url('assets/images/user.png') ?>" alt="">
          </div>
          <div class="profile__user-name"><?= e($currentUser['name'] ?? '') ?></div>
        </div>
        <ul class="profile__tabs list-unstyled ps-3">
          <li class="profile__tab">
            <a class="py-2 px-3 text-black text-decoration-none" href="<?= url('profile') ?>">لوحة التحكم</a>
          </li>
          <li class="profile__tab active">
            <a class="py-2 px-3 text-black text-decoration-none" href="<?= url('orders') ?>">الطلبات</a>
          </li>
          <li class="profile__tab">
            <a class="py-2 px-3 text-black text-decoration-none" href="<?= url('account-details') ?>">تفاصيل الحساب</a>
          </li>
          <li class="profile__tab">
            <a class="py-2 px-3 text-black text-decoration-none" href="<?= url('favourites') ?>">المفضلة</a>
          </li>
          <li class="profile__tab">
            <form action="<?= base_url('index.php?action=logout') ?>" method="post" class="m-0">
              <?= csrf_field() ?>
              <button type="submit" class="py-2 px-3 text-black text-decoration-none border-0 bg-transparent">تسجيل الخروج</button>
            </form>
          </li>
        </ul>
      </div>
      <div class="profile__left mt-4 mt-md-0 w-100">
        <div class="profile__tab-content orders active">
          <?php if (empty($orders)): ?>
            <div class="orders__none d-flex justify-content-between align-items-center py-3 px-4">
              <p class="m-0">لم يتم تنفيذ اي طلب بعد.</p>
              <a class="primary-button text-decoration-none" href="<?= url('shop') ?>">تصفح المنتجات</a>
            </div>
          <?php else: ?>
            <table class="orders__table w-100">
              <thead>
                <th class="d-none d-md-table-cell">الطلب</th>
                <th class="d-none d-md-table-cell">التاريخ</th>
                <th class="d-none d-md-table-cell">الحالة</th>
                <th class="d-none d-md-table-cell">الاجمالي</th>
                <th class="d-none d-md-table-cell">اجراءات</th>
              </thead>
              <tbody>
                <?php foreach ($orders as $order): ?>
                  <tr class="order__item">
                    <td class="d-flex justify-content-between d-md-table-cell">
                      <div class="fw-bolder d-md-none">الطلب:</div>
                      <div><a href="<?= url('order-details', ['id' => (int) $order['id']]) ?>">#<?= (int) $order['id'] ?></a></div>
                    </td>
                    <td class="d-flex justify-content-between d-md-table-cell">
                      <div class="fw-bolder d-md-none">التاريخ:</div>
                      <div><?= e(format_date($order['created_at'])) ?></div>
                    </td>
                    <td class="d-flex justify-content-between d-md-table-cell">
                      <div class="fw-bolder d-md-none">الحالة:</div>
                      <div><?= e(Order::statusLabel((string) $order['status'])) ?></div>
                    </td>
                    <td class="d-flex justify-content-between d-md-table-cell">
                      <div class="fw-bolder d-md-none">الاجمالي:</div>
                      <div><?= e(Book::formatPrice($order['total_price'])) ?> (<?= (int) $order['items_count'] ?> عنصر)</div>
                    </td>
                    <td class="d-flex justify-content-between d-md-table-cell">
                      <div class="fw-bolder d-md-none">اجراءات:</div>
                      <div><a class="primary-button" href="<?= url('order-details', ['id' => (int) $order['id']]) ?>">عرض</a></div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          <?php endif; ?>
        </div>
      </div>
    </section>
  </main>

<?php
require_once __DIR__ . '/../inc/footer.php';
?>
