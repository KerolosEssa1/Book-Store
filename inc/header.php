<?php
if (!defined('APP_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

$currentPage = current_page();
$protectedPages = [
    'profile',
    'account-details',
    'orders',
    'order-details',
    'order-received',
    'favourites',
    'checkout',
];

if ($currentPage === 'admin') {
    require_admin();
} elseif (in_array($currentPage, $protectedPages, true)) {
    require_login();
}

$currentUser = auth_user();
$cartModel = new Cart(db());
$cartItems = $cartModel->items();
$cartCount = $cartModel->count();
$favouriteCount = $currentUser !== null
    ? (new Favourite(db()))->countForUser((int) $currentUser['id'])
    : 0;
$redirectTarget = $_SERVER['REQUEST_URI'] ?? url('home');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>مكتبة</title>
  <link rel="icon" href="<?= base_url('assets/images/logo.png') ?>" type="image/x-icon" />
  <link rel="stylesheet" href="<?= base_url('assets/css/vendors/all.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/vendors/bootstrap.rtl.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/vendors/owl.carousel.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/vendors/owl.theme.default.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/main.min.css') ?>">
</head>

<body>
  <!-- Header Content Start -->
  <div>
    <div class="header-container fixed-top border-bottom">
   

      <nav class="nav">
        <div class="section-container w-100 d-flex align-items-center gap-4 h-100">
          <div class="nav__categories-btn align-items-center justify-content-center rounded-1 d-none d-lg-flex">
            <button class="border-0 bg-transparent" data-bs-toggle="offcanvas" data-bs-target="#nav__categories">
              <i class="fa-solid fa-align-center fa-rotate-180"></i>
            </button>
          </div>
          <div class="nav__logo">
            <a href="<?= url('home') ?>">
              <img class="h-100" src="<?= base_url('assets/images/logo.png') ?>" alt="مكتبة">
            </a>
          </div>
          <form class="nav__search w-100" action="<?= url('shop') ?>" method="get">
            <input type="hidden" name="page" value="shop">
            <input class="nav__search-input w-100" type="search" name="search" value="<?= e(query('search')) ?>"
              placeholder="أبحث هنا عن اي شئ تريده...">
            <button class="nav__search-icon border-0 bg-transparent" type="submit" aria-label="بحث">
              <i class="fa-solid fa-magnifying-glass"></i>
            </button>
          </form>
          <ul class="nav__links gap-3 list-unstyled d-none d-lg-flex m-0">
            <?php if ($currentUser !== null): ?>
              <li class="nav__link nav__link-user">
                <a class="d-flex align-items-center gap-2" href="<?= url('profile') ?>">
                  حسابي
                  <i class="fa-regular fa-user"></i>
                  <i class="fa-solid fa-chevron-down fa-2xs"></i>
                </a>
                <ul class="nav__user-list position-absolute p-0 list-unstyled bg-white">
                  <li class="nav__link nav__user-link"><a href="<?= url('profile') ?>">لوحة التحكم</a></li>
                  <li class="nav__link nav__user-link"><a href="<?= url('orders') ?>">الطلبات</a></li>
                  <li class="nav__link nav__user-link"><a href="<?= url('account-details') ?>">تفاصيل الحساب</a></li>
                  <li class="nav__link nav__user-link"><a href="<?= url('favourites') ?>">المفضلة</a></li>
                  <li class="nav__link nav__user-link">
                    <form action="<?= base_url('index.php?action=logout') ?>" method="post" class="m-0">
                      <?= csrf_field() ?>
                      <button type="submit" class="border-0 bg-transparent p-0 w-100 text-end">تسجيل الخروج</button>
                    </form>
                  </li>
                </ul>
              </li>
            <?php else: ?>
              <li class="nav__link">
                <a class="d-flex align-items-center gap-2" href="<?= url('account') ?>">
                  تسجيل الدخول
                  <i class="fa-regular fa-user"></i>
                </a>
              </li>
            <?php endif; ?>
            <li class="nav__link">
              <a class="d-flex align-items-center gap-2" href="<?= url('favourites') ?>">
                المفضلة
                <div class="position-relative">
                  <i class="fa-regular fa-heart"></i>
                  <div class="nav__link-floating-icon">
                    <?= $favouriteCount ?>
                  </div>
                </div>
              </a>
            </li>
            <li class="nav__link">
              <a class="d-flex align-items-center gap-2" data-bs-toggle="offcanvas" data-bs-target="#nav__cart" href="#">
                عربة التسوق
                <div class="position-relative">
                  <i class="fa-solid fa-cart-shopping"></i>
                  <div class="nav__link-floating-icon">
                    <?= $cartCount ?>
                  </div>
                </div>
              </a>
            </li>
          </ul>
        </div>

        <div class="nav-mobile fixed-bottom d-block d-lg-none">
          <ul class="nav-mobile__list d-flex justify-content-around gap-2 list-unstyled m-0 border-top">
            <li class="nav-mobile__link">
              <a class="d-flex align-items-center flex-column gap-1 text-decoration-none" href="<?= url('home') ?>">
                <i class="fa-solid fa-house"></i>
                الرئيسية
              </a>
            </li>
            <li class="nav-mobile__link d-flex align-items-center flex-column gap-1" data-bs-toggle="offcanvas"
              data-bs-target="#nav__categories">
              <i class="fa-solid fa-align-center fa-rotate-180"></i>
              الاقسام
            </li>
            <li class="nav-mobile__link d-flex align-items-center flex-column gap-1">
              <a class="d-flex align-items-center flex-column gap-1 text-decoration-none"
                href="<?= $currentUser !== null ? url('profile') : url('account') ?>">
                <i class="fa-regular fa-user"></i>
                حسابي
              </a>
            </li>
            <li class="nav-mobile__link d-flex align-items-center flex-column gap-1">
              <a class="d-flex align-items-center flex-column gap-1 text-decoration-none" href="<?= url('favourites') ?>">
                <i class="fa-regular fa-heart"></i>
                المفضلة
              </a>
            </li>
            <li class="nav-mobile__link d-flex align-items-center flex-column gap-1" data-bs-toggle="offcanvas"
              data-bs-target="#nav__cart">
              <i class="fa-solid fa-cart-shopping"></i>
              السلة
            </li>
          </ul>
        </div>
      </nav>

      <div class="nav__categories offcanvas offcanvas-start px-4 py-2" tabindex="-1" id="nav__categories"
        aria-labelledby="nav__categories">
        <div class="nav__categories-header offcanvas-header justify-content-end">
          <button type="button" class="border-0 bg-transparent text-danger nav__close" data-bs-dismiss="offcanvas"
            aria-label="Close">
            <i class="fa-solid fa-x fa-1x fw-light"></i>
          </button>
        </div>
        <div class="nav__categories-body offcanvas-body pt-0">
          <div class="nav__side-logo mb-2">
            <img class="w-100" src="<?= base_url('assets/images/logo.png') ?>" alt="مكتبة">
          </div>
          <ul class="nav__list list-unstyled">
            <li class="nav__link nav__side-link"><a href="<?= url('shop') ?>" class="py-3">جميع المنتجات</a></li>
            <li class="nav__link nav__side-link"><a href="<?= url('shop') ?>" class="py-3">كتب عربيه</a></li>
            <li class="nav__link nav__side-link"><a href="<?= url('shop') ?>" class="py-3">كتب انجليزية</a></li>
          </ul>
        </div>
      </div>

      <div class="nav__cart offcanvas offcanvas-end px-3 py-2" tabindex="-1" id="nav__cart" aria-labelledby="nav__cart">
        <div class="nav__categories-header offcanvas-header align-items-center">
          <h5>سلة التسوق</h5>
          <button type="button" class="border-0 bg-transparent text-danger nav__close" data-bs-dismiss="offcanvas"
            aria-label="Close">
            <i class="fa-solid fa-x fa-1x fw-light"></i>
          </button>
        </div>
        <div class="nav__categories-body offcanvas-body pt-4">
          <?php if (empty($cartItems)): ?>
            <p>لا توجد منتجات في سلة المشتريات.</p>
          <?php else: ?>
            <div class="cart-products">
              <ul class="nav__list list-unstyled">
                <?php foreach ($cartItems as $cartItem): ?>
                  <li class="cart-products__item d-flex justify-content-between gap-2">
                    <div class="d-flex gap-2">
                      <div>
                        <form action="<?= base_url('index.php?action=cart-remove') ?>" method="post" class="m-0">
                          <?= csrf_field() ?>
                          <input type="hidden" name="book_id" value="<?= (int) $cartItem['id'] ?>">
                          <button class="cart-products__remove" type="submit" aria-label="حذف">x</button>
                        </form>
                      </div>
                      <div>
                        <a class="cart-products__name m-0 fw-bolder d-block text-black text-decoration-none"
                          href="<?= url('product', ['id' => (int) $cartItem['id']]) ?>">
                          <?= e($cartItem['book_name']) ?>
                        </a>
                        <p class="cart-products__price m-0"><?= (int) $cartItem['quantity'] ?> x <?= Book::formatPrice($cartItem['price']) ?></p>
                        <form action="<?= base_url('index.php?action=cart-update') ?>" method="post"
                          class="d-flex align-items-center gap-1 mt-2">
                          <?= csrf_field() ?>
                          <input type="hidden" name="book_id" value="<?= (int) $cartItem['id'] ?>">
                          <input class="form-control form-control-sm" type="number" name="quantity" min="1"
                            max="<?= (int) $cartItem['stock'] ?>" value="<?= (int) $cartItem['quantity'] ?>"
                            style="max-width: 70px;">
                          <button class="btn btn-sm btn-outline-secondary" type="submit">تحديث</button>
                        </form>
                      </div>
                    </div>
                    <div class="cart-products__img">
                      <img class="w-100" src="<?= e(Book::imageUrl($cartItem['image'], (int) $cartItem['id'])) ?>" alt="<?= e($cartItem['book_name']) ?>">
                    </div>
                  </li>
                <?php endforeach; ?>
              </ul>
              <div class="d-flex justify-content-between">
                <p class="fw-bolder">المجموع:</p>
                <p><?= Book::formatPrice($cartModel->subtotal()) ?></p>
              </div>
            </div>
            <a class="nav__cart-btn text-center text-white w-100 border-0 mb-3 py-2 px-3 bg-success d-block text-decoration-none"
              href="<?= url('checkout') ?>">اتمام الطلب</a>
            <a class="nav__cart-btn text-center w-100 py-2 px-3 bg-transparent d-block text-decoration-none text-black"
              href="<?= url('shop') ?>">تابع التسوق</a>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Account Modal Start -->
    <div class="account__modal modal" id="account__modal" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <button type="button"
            class="btn-close position-absolute top-0 start-0 modal__close-btn d-flex justify-content-center align-items-center opacity-100 rounded-circle bg-white"
            data-bs-dismiss="modal">
            <i class="fa-regular fa-circle-xmark"></i>
          </button>
          <div class="modal-body h-100 p-0 d-flex">
            <div class="px-5 pt-5 account__modal-forms">
              <div class="account account--login w-100 mb-5">
                <div class="account__tabs w-100 d-flex mb-3">
                  <div class="account__tab account__tab--login text-center fs-6 py-3 w-50">تسجيل الدخول</div>
                  <div class="account__tab account__tab--register text-center fs-6 py-3 w-50">حساب جديد</div>
                </div>
                <div class="account__login w-100">
                  <form class="mb-5" action="<?= base_url('index.php?action=login') ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="redirect" value="<?= e($redirectTarget) ?>">
                    <div class="input-group rounded-1 mb-3">
                      <input type="email" class="form-control p-3" name="email" placeholder="البريد الالكتروني"
                        aria-label="email" required>
                      <span class="input-group-text login__input-icon">
                        <i class="fa-solid fa-envelope"></i>
                      </span>
                    </div>
                    <div class="input-group rounded-1 mb-3">
                      <input type="password" class="form-control p-3" name="password" placeholder="كلمة السر"
                        aria-label="password" required>
                      <span class="input-group-text login__input-icon">
                        <i class="fa-solid fa-key"></i>
                      </span>
                    </div>
                    <div class="login__bottom d-flex justify-content-end mb-3">
                      <a class="login__forget-btn" href="<?= url('account') ?>">نسيت كلمة المرور؟</a>
                    </div>
                    <button class="text-center fs-6 py-2 w-100 bg-black text-white border-0 rounded-1" type="submit">تسجيل الدخول</button>
                  </form>
                </div>
                <div class="account__register w-100">
                  <form class="mb-5" action="<?= base_url('index.php?action=register') ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="redirect" value="<?= e($redirectTarget) ?>">
                    <div class="input-group rounded-1 mb-3">
                      <input type="text" class="form-control p-3" name="name" placeholder="الاسم كامل" aria-label="name" required>
                      <span class="input-group-text login__input-icon">
                        <i class="fa-solid fa-user"></i>
                      </span>
                    </div>
                    <div class="input-group rounded-1 mb-3">
                      <input type="email" class="form-control p-3" name="email" placeholder="البريد الالكتروني"
                        aria-label="email" required>
                      <span class="input-group-text login__input-icon">
                        <i class="fa-solid fa-envelope"></i>
                      </span>
                    </div>
                    <div class="input-group rounded-1 mb-3">
                      <input type="password" class="form-control p-3" name="password" placeholder="كلمة السر"
                        aria-label="password" minlength="8" required>
                      <span class="input-group-text login__input-icon">
                        <i class="fa-solid fa-key"></i>
                      </span>
                    </div>
                    <div class="input-group rounded-1 mb-3">
                      <input type="password" class="form-control p-3" name="password_confirmation"
                        placeholder="تأكيد كلمة السر" aria-label="password confirmation" minlength="8" required>
                      <span class="input-group-text login__input-icon">
                        <i class="fa-solid fa-key"></i>
                      </span>
                    </div>
                    <button class="text-center fs-6 py-2 w-100 bg-black text-white border-0 rounded-1" type="submit">حساب جديد</button>
                  </form>
                </div>
                <div class="account__forget">
                  <p>فقدت كلمة المرور الخاصة بك؟ أدخل بريدك الإلكتروني وسنوجهك إلى طريقة التواصل مع الدعم لإعادة تعيينها.</p>
                  <form action="<?= base_url('index.php?action=forgot-password') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="input-group rounded-1 mb-3">
                      <input type="email" class="form-control p-3" name="email" placeholder="البريد الالكتروني"
                        aria-label="email" required>
                      <span class="input-group-text login__input-icon">
                        <i class="fa-solid fa-envelope"></i>
                      </span>
                    </div>
                    <button class="text-center fs-6 py-2 w-100 bg-black text-white border-0 rounded-1" type="submit">اعادة تعيين كلمة المرور</button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- News Content End -->
  </div>
  <!-- Header Content End -->

  <div class="section-container mt-3"><?php flash_messages(); ?></div>
