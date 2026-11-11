<?php
if (!defined('APP_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

$footerPage = current_page();
?>
<!-- Footer Section Start -->
<footer class="footer text-white">
  <div class="footer__upper">
    <div class="section-container row">
      <div class="col-md-6 col-lg-3 mb-5 mb-lg-0">
        <div class="footer__logo">
          <img class="w-100" src="<?= base_url('assets/images/logo.png') ?>" alt="مكتبة">
        </div>
        <p class="my-3 text-gray">وجهتك لشراء الكتب العربية والإنجليزية، مع توصيل سريع لجميع المحافظات.</p>
        <div class="footer__social d-flex gap-3">
          <a href="#" aria-label="فيسبوك"><i class="fa-brands fa-facebook fa-2x text-white"></i></a>
          <a href="#" aria-label="إنستجرام"><i class="fa-brands fa-instagram fa-2x text-white"></i></a>
          <a href="#" aria-label="تيك توك"><i class="fa-brands fa-tiktok fa-2x text-white"></i></a>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 px-md-4 mb-5 mb-lg-0">
        <div class="footer__list-title fw-bolder mb-1">
          عن مكتبتنا
        </div>
        <div class="footer__list list-unstyled p-0">
          <li><a class="footer__link text-decoration-none d-inline-block text-gray py-1" href="<?= url('about') ?>">من نحن</a></li>
          <li><a class="footer__link text-decoration-none d-inline-block text-gray py-1" href="<?= url('contact') ?>">تواصل معنا</a></li>
          <li><a class="footer__link text-decoration-none d-inline-block text-gray py-1" href="<?= url('privacy-policy') ?>">سياسة الخصوصية</a></li>
          <li><a class="footer__link text-decoration-none d-inline-block text-gray py-1" href="<?= url('refund-policy') ?>">سياسة الاستبدال والاسترجاع</a></li>
          <li><a class="footer__link text-decoration-none d-inline-block text-gray py-1" href="<?= url('track-order') ?>">تتبع طلبك</a></li>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 px-md-4 mb-5 mb-lg-0">
        <div class="footer__list-title fw-bolder mb-1">
          فروعنا
        </div>
        <div class="footer__list">
          <div class="d-flex gap-3 mb-3">
            <div class="fs-5"><i class="fa-solid fa-location-dot"></i></div>
            <div class="text-gray">فرع طنطا: ش بطرس مع سعيد امام المركز الطبى - طنطا.</div>
          </div>
          <div class="d-flex gap-3">
            <div class="fs-5"><i class="fa-solid fa-location-dot"></i></div>
            <div class="text-gray">فرع اسكندرية: ش جمال عبد الناصر - تحت كوبرى 45 - ميامى.</div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 mb-5 mb-lg-0">
        <div>
          <div class="footer__list-title fw-bolder mb-1">
            تحتاج مساعدة ؟
          </div>
          <div class="d-flex gap-3 mb-3">
            <div class="fs-5"><i class="fa-solid fa-envelope"></i></div>
            <div class="text-gray">coding.arabic@gmail.com</div>
          </div>
        </div>
        <div>
          <div class="footer__list-title fw-bolder mb-3">
            اشترك في نشرتنا
          </div>
          <form class="footer__form position-relative" action="<?= base_url('index.php?action=newsletter-subscribe') ?>" method="post">
            <?= csrf_field() ?>
            <input
              class="footer__email-input w-100 bg-transparent border border-white py-2 px-3 rounded-2 text-white pe-5"
              type="email" name="email" placeholder="البريد الالكتروني" required>
            <button type="submit"
              class="footer__submit mx-3 position-absolute top-50 translate-middle-y end-0 bg-transparent border-0 text-white d-flex align-items-center"
              aria-label="اشتراك"><i class="fa-solid fa-paper-plane"></i></button>
          </form>
        </div>
      </div>
    </div>
  </div>
  <div class="footer__bottom text-center p-3 section-container">
    جميع الحقوق محفوظة مكتبة <?= date('Y') ?>
  </div>
</footer>
<!-- Footer Section End -->

<script src="<?= base_url('assets/js/vendors/all.min.js') ?>"></script>
<script src="<?= base_url('assets/js/vendors/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/js/vendors/jquery-3.7.0.js') ?>"></script>
<script src="<?= base_url('assets/js/vendors/owl.carousel.min.js') ?>"></script>
<script src="<?= base_url('assets/js/app.js') ?>"></script>
<?php if (in_array($footerPage, ['home', 'index'], true)): ?>
  <script src="<?= base_url('assets/js/main.js') ?>"></script>
<?php elseif (in_array($footerPage, ['product', 'single-product'], true)): ?>
  <script src="<?= base_url('assets/js/single-product.js') ?>"></script>
<?php endif; ?>
</body>

</html>
