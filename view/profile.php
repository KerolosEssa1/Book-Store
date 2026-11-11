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
      <section
        class="page-top d-flex justify-content-center align-items-center flex-column text-center"
      >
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
        <div class="profile__right mb-5">
          <div class="profile__user mb-3 d-flex gap-3 align-items-center">
            <div class="profile__user-img rounded-circle overflow-hidden">
              <img class="w-100" src="<?= base_url('assets/images/user.png') ?>" alt="" />
            </div>
            <div class="profile__user-name"><?= e($currentUser['name'] ?? '') ?></div>
          </div>
          <ul class="profile__tabs list-unstyled ps-3">
            <li class="profile__tab active">
              <a class="py-2 px-3 text-black text-decoration-none" href="<?= url('profile') ?>">لوحة التحكم</a>
            </li>
            <li class="profile__tab">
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
          <div class="profile__tab-content active">
            <div class="mb-5">
              مرحبا <span class="fw-bolder"><?= e($currentUser['name'] ?? '') ?></span> (لست
              <span class="fw-bolder"><?= e($currentUser['name'] ?? '') ?></span>?
              <form action="<?= base_url('index.php?action=logout') ?>" method="post" class="d-inline m-0">
                <?= csrf_field() ?>
                <button type="submit" class="text-danger border-0 bg-transparent p-0">تسجيل الخروج</button>
              </form>)
            </div>

            <p>
              من خلال لوحة تحكم الحساب الخاص بك، يمكنك استعراض
              <a class="text-danger" href="<?= url('orders') ?>">أحدث الطلبات</a>،
             والفواتير
              الخاصة بك، بالإضافة إلى
              <a class="text-danger" href="<?= url('account-details') ?>">تعديل كلمة المرور وتفاصيل حسابك</a>.
            </p>

            <p class="mt-4">
              عدد طلباتك: <span class="fw-bolder"><?= count($orders) ?></span>
            </p>
          </div>
        </div>
      </section>
    </main>

<?php
require_once __DIR__ . '/../inc/footer.php';
?>
