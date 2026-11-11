<?php
if (!defined('APP_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

require_once __DIR__ . '/../inc/header.php';

$bookModel = new Book(db());
$latestBooks = $bookModel->getLatestBooks(10);
$bestSellerBooks = $bookModel->getBestSellers(10);
?>

<!-- Page Content Start -->
<main class="pt-4">
  <!-- Categories Section Start -->
  <section class="section-container mb-5">
    <div class="categories row gx-4">
      <div class="col-md-6 p-2">
        <a class="d-block p-4 border rounded-3 text-decoration-none" href="<?= url('shop') ?>">
          <img class="w-100" src="<?= base_url('assets/images/category-1.png') ?>" alt="كتب عربية">
        </a>
      </div>
      <div class="col-md-6 p-2">
        <a class="d-block p-4 border rounded-3 text-decoration-none" href="<?= url('shop') ?>">
          <img class="w-100" src="<?= base_url('assets/images/category-2.png') ?>" alt="كتب إنجليزية">
        </a>
      </div>
    </div>
  </section>

  <!-- Hero Section End -->

  <!-- Offer Section Start -->
  <section class="section-container mb-5 mt-3">
    <div class="offer d-flex align-items-center justify-content-between rounded-3 p-3 text-white">
     
    </div>
  </section>

  <!-- Products Section Start -->
  <section class="section-container mb-4">
    <?php if (empty($latestBooks)): ?>
      <p class="text-center py-5">لا توجد كتب متاحة حالياً.</p>
    <?php else: ?>
      <div class="owl-carousel products__slider owl-theme">
        <?php foreach ($latestBooks as $book): ?>
          <?php render_product_card($book); ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
  <!-- Products Section End -->


  <!-- Categories Section End -->

  <!-- Categories Section Start -->
  <!-- <section class="section-container mb-5">
    <div class="categories row gx-4">
      <div class="col-md-6 p-2">
        <a class="d-block p-4 border rounded-3 text-decoration-none" href="<?= url('shop') ?>">
          <img class="w-100" src="<?= base_url('assets/images/category-1.png') ?>" alt="كتب عربية">
        </a>
      </div>
      <div class="col-md-6 p-2">
        <a class="d-block p-4 border rounded-3 text-decoration-none" href="<?= url('shop') ?>">
          <img class="w-100" src="<?= base_url('assets/images/category-2.png') ?>" alt="كتب إنجليزية">
        </a>
      </div>
    </div>
  </section> -->
  <!-- Categories Section End -->

  <!-- Best Sales Section Start -->
  <section class="section-container mb-5">
    <div class="products__header mb-4 d-flex align-items-center justify-content-between">
      <h4 class="m-0">الاكثر مبيعا</h4>
      <a class="products__btn py-2 px-3 rounded-1 text-decoration-none" href="<?= url('shop') ?>">تسوق الأن</a>
    </div>
    <?php if (empty($bestSellerBooks)): ?>
      <p class="text-center py-5">لا توجد كتب متاحة حالياً.</p>
    <?php else: ?>
      <div class="owl-carousel products__slider owl-theme">
        <?php foreach ($bestSellerBooks as $book): ?>
          <?php render_product_card($book); ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
  <!-- Best Sales Section End -->

  <!-- Newest Section Start -->
  <section class="section-container mb-5">
    <div class="products__header mb-4 d-flex align-items-center justify-content-between">
      <h4 class="m-0">وصل حديثا</h4>
      <a class="products__btn py-2 px-3 rounded-1 text-decoration-none" href="<?= url('shop') ?>">تسوق الأن</a>
    </div>
    <?php if (empty($latestBooks)): ?>
      <p class="text-center py-5">لا توجد كتب متاحة حالياً.</p>
    <?php else: ?>
      <div class="owl-carousel products__slider owl-theme">
        <?php foreach ($latestBooks as $book): ?>
          <?php render_product_card($book); ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
  <!-- Newest Section End -->
</main>
<!-- Page Content End -->

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
