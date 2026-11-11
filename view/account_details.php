<?php
if (!defined('APP_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

require_once __DIR__ . '/../inc/header.php';

$currentUser = auth_user();
$nameParts = preg_split('/\s+/', trim((string) ($currentUser['name'] ?? '')), 2);
$firstName = $nameParts[0] ?? '';
$lastName = $nameParts[1] ?? '';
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

      <section
        class="section-container profile my-3 my-md-5 py-5 d-md-flex gap-5"
      >
        <div class="profile__right">
          <div class="profile__user mb-3 d-flex gap-3 align-items-center">
            <div class="profile__user-img rounded-circle overflow-hidden">
              <img class="w-100" src="<?= base_url('assets/images/user.png') ?>" alt="" />
            </div>
            <div class="profile__user-name"><?= e($currentUser['name'] ?? '') ?></div>
          </div>
          <ul class="profile__tabs list-unstyled ps-3">
            <li class="profile__tab">
              <a
                class="py-2 px-3 text-black text-decoration-none"
                href="<?= url('profile') ?>"
                >لوحة التحكم</a
              >
            </li>
            <li class="profile__tab">
              <a
                class="py-2 px-3 text-black text-decoration-none"
                href="<?= url('orders') ?>"
                >الطلبات</a
              >
            </li>

            <li class="profile__tab active">
              <a
                class="py-2 px-3 text-black text-decoration-none"
                href="<?= url('account-details') ?>"
                >تفاصيل الحساب</a
              >
            </li>
            <li class="profile__tab">
              <a
                class="py-2 px-3 text-black text-decoration-none"
                href="<?= url('favourites') ?>"
                >المفضلة</a
              >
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
            <form class="profile__form border p-3" action="<?= base_url('index.php?action=profile-update') ?>" method="post">
              <?= csrf_field() ?>
              <div class="d-flex gap-3 mb-3">
                <div class="w-100">
                  <label class="fw-bold mb-2" for="first-name">
                    الاسم الاول <span class="required">*</span>
                  </label>
                  <input type="text" class="form__input" id="first-name" name="first_name" value="<?= e($firstName) ?>" required />
                </div>
                <div class="w-100">
                  <label class="fw-bold mb-2" for="last-name">
                    الاسم الأخير <span class="required">*</span>
                  </label>
                  <input type="text" class="form__input" id="last-name" name="last_name" value="<?= e($lastName) ?>" />
                </div>
              </div>
              <div class="w-100">
                <label class="fw-bold mb-2" for="displayed-name">
                  أسم العرض<span class="required">*</span>
                </label>
                <input type="text" class="form__input" id="displayed-name" name="name" value="<?= e($currentUser['name'] ?? '') ?>" />
              </div>
              <div class="w-100 mb-3">
                <label class="fw-bold mb-2" for="email">
                  البريد الالكتروني<span class="required">*</span>
                </label>
                <input type="email" class="form__input" id="email" name="email" value="<?= e($currentUser['email'] ?? '') ?>" required />
              </div>
              <button class="primary-button" type="submit">تعديل</button>
            </form>
            <form action="<?= base_url('index.php?action=password-update') ?>" method="post">
              <?= csrf_field() ?>
              <fieldset>
                <legend class="fw-bolder">تغيير كلمة المرور</legend>
                <div class="w-100 mb-3">
                  <label class="fw-bold mb-2" for="curr-password">
                    كلمة المرور الحالية
                  </label>
                  <input type="password" class="form__input" id="curr-password" name="current_password" required />
                </div>
                <div class="w-100 mb-3">
                  <label class="fw-bold mb-2" for="new-password">
                    كلمة المرور الجديدة
                  </label>
                  <input type="password" class="form__input" id="new-password" name="new_password" minlength="8" required />
                </div>
                <div class="w-100 mb-3">
                  <label class="fw-bold mb-2" for="confirm-password">
                    تأكيد كلمة المرور الجديدة
                  </label>
                  <input type="password" class="form__input" id="confirm-password" name="password_confirmation" minlength="8" required />
                </div>
                <button class="primary-button" type="submit">تغيير كلمة المرور</button>
              </fieldset>
            </form>
          </div>
        </div>
      </section>
    </main>

<?php
require_once __DIR__ . '/../inc/footer.php';
?>
