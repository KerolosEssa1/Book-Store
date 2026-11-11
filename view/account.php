<?php
if (!defined('APP_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

require_once __DIR__ . '/../inc/header.php';

$redirectTarget = safe_redirect_target(query('redirect'), 'profile');
?>

<main>
      <div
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
      </div>

      <div class="page-full pb-5">
        <div class="account account--login mt-5 pt-5">
          <div class="account__tabs w-100 d-flex mb-3">
            <div
              class="account__tab account__tab--login text-center fs-6 py-3 w-50"
            >
              تسجيل الدخول
            </div>
            <div
              class="account__tab account__tab--register text-center fs-6 py-3 w-50"
            >
              حساب جديد
            </div>
          </div>
          <div class="account__login w-100">
            <form class="mb-5" action="<?= base_url('index.php?action=login') ?>" method="post">
              <?= csrf_field() ?>
              <input type="hidden" name="redirect" value="<?= e($redirectTarget) ?>">
              <div class="input-group rounded-1 mb-3">
                <input
                  type="email"
                  class="form-control p-3"
                  name="email"
                  placeholder="البريد الالكتروني"
                  aria-label="Email"
                  required
                />
                <span
                  class="input-group-text login__input-icon"
                  id="basic-addon1"
                >
                  <i class="fa-solid fa-envelope"></i>
                </span>
              </div>
              <div class="input-group rounded-1 mb-3">
                <input
                  type="password"
                  class="form-control p-3"
                  name="password"
                  placeholder="كلمة السر"
                  aria-label="Password"
                  required
                />
                <span
                  class="input-group-text login__input-icon"
                  id="basic-addon1"
                >
                  <i class="fa-solid fa-key"></i>
                </span>
              </div>

              <div class="login__bottom d-flex justify-content-between mb-3">
                <a class="login__forget-btn" href="#account__forget">نسيت كلمة المرور؟</a>
                <div>
                  <input type="checkbox" />
                  <label for="">تذكرني</label>
                </div>
              </div>

              <button
                class="text-center fs-6 py-2 w-100 bg-black text-white border-0 rounded-1"
                type="submit"
              >
                تسجيل الدخول
              </button>
            </form>
          </div>
          <div class="account__register w-100">
            <form class="mb-5" action="<?= base_url('index.php?action=register') ?>" method="post">
              <?= csrf_field() ?>
              <input type="hidden" name="redirect" value="<?= e($redirectTarget) ?>">
              <div class="input-group rounded-1 mb-3">
                <input
                  type="text"
                  class="form-control p-3"
                  name="name"
                  placeholder="الاسم كامل"
                  aria-label="Username"
                  required
                />
                <span
                  class="input-group-text login__input-icon"
                  id="basic-addon1"
                >
                  <i class="fa-solid fa-user"></i>
                </span>
              </div>
              <div class="input-group rounded-1 mb-3">
                <input
                  type="email"
                  class="form-control p-3"
                  name="email"
                  placeholder="البريد الالكتروني"
                  aria-label="Email"
                  required
                />
                <span
                  class="input-group-text login__input-icon"
                  id="basic-addon1"
                >
                  <i class="fa-solid fa-envelope"></i>
                </span>
              </div>
              <div class="input-group rounded-1 mb-3">
                <input
                  type="password"
                  class="form-control p-3"
                  name="password"
                  placeholder="كلمة السر"
                  aria-label="Password"
                  minlength="8"
                  required
                />
                <span
                  class="input-group-text login__input-icon"
                  id="basic-addon1"
                >
                  <i class="fa-solid fa-key"></i>
                </span>
              </div>
              <div class="input-group rounded-1 mb-3">
                <input
                  type="password"
                  class="form-control p-3"
                  name="password_confirmation"
                  placeholder="تأكيد كلمة السر"
                  aria-label="Password confirmation"
                  minlength="8"
                  required
                />
                <span
                  class="input-group-text login__input-icon"
                  id="basic-addon1"
                >
                  <i class="fa-solid fa-key"></i>
                </span>
              </div>

              <button
                class="text-center fs-6 py-2 w-100 bg-black text-white border-0 rounded-1"
                type="submit"
              >
                حساب جديد
              </button>
            </form>
          </div>
          <div class="account__forget" id="account__forget">
            <p>
              فقدت كلمة المرور الخاصة بك؟ الرجاء إدخال عنوان البريد الإلكتروني
              الخاص بك. ستتلقى رابطا لإنشاء كلمة مرور جديدة عبر البريد
              الإلكتروني.
            </p>
            <form action="<?= base_url('index.php?action=forgot-password') ?>" method="post">
              <?= csrf_field() ?>
              <div class="input-group rounded-1 mb-3">
                <input
                  type="email"
                  class="form-control p-3"
                  name="email"
                  placeholder="البريد الالكتروني"
                  aria-label="Username"
                  required
                />
                <span
                  class="input-group-text login__input-icon"
                  id="basic-addon1"
                >
                  <i class="fa-solid fa-envelope"></i>
                </span>
              </div>
              <button
                class="text-center fs-6 py-2 w-100 bg-black text-white border-0 rounded-1"
                type="submit"
              >
                اعادة تعيين كلمة المرور
              </button>
            </form>
          </div>
        </div>
      </div>
    </main>

<?php
require_once __DIR__ . '/../inc/footer.php';
?>
