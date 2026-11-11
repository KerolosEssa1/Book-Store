<?php
if (!defined('APP_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

$bookModel = new Book(db());
$bookId = (int) query('id', 0);
$book = $bookModel->getBookById($bookId);

if ($book === null) {
    flash('error', 'الكتاب المطلوب غير موجود.');
    redirect_to('shop');
}

$relatedBooks = $bookModel->getRelatedBooks((int) $book['category_id'], $bookId, 4);
$suggestedBooks = $bookModel->getBestSellers(4);
$isFavourite = is_logged_in()
    && (new Favourite(db()))->isFavourite((int) $_SESSION['user_id'], $bookId);
$stock = (int) $book['stock'];

require_once __DIR__ . '/../inc/header.php';
?>

<main>

  <!-- Product details Start -->
  <section class="section-container my-5 pt-5 d-md-flex gap-5">
    <div class="single-product__img w-100" id="main-img">
      <img src="<?= e(Book::imageUrl($book['image'], $bookId)) ?>" alt="<?= e($book['book_name']) ?>">
    </div>
    <div class="single-product__details w-100 d-flex flex-column justify-content-between">
      <div>
        <h4><?= e($book['book_name']) ?></h4>
        <div class="product__author"><?= e($book['author_name']) ?></div>
        <div class="product__author"><?= e($book['category_name']) ?> - <?= e($book['language_name']) ?></div>
        <div class="product__author mb-1"><?= Book::stockLabel($stock) ?> (<?= $stock ?> نسخة)</div>
        <div class="product__price mb-3 text-center d-flex gap-2">
          <span class="product__price fs-5">
            <?= Book::formatPrice($book['price']) ?>
          </span>
        </div>

        <?php if ($stock > 0): ?>
          <form action="<?= base_url('index.php?action=cart-add') ?>" method="post" class="d-flex w-100 gap-2 mb-3">
            <?= csrf_field() ?>
            <input type="hidden" name="book_id" value="<?= $bookId ?>">
            <div class="single-product__quanitity position-relative">
              <input class="single-product__input text-center px-3" type="number" name="quantity" value="1" min="1"
                max="<?= $stock ?>">
              <button class="single-product__increase border-0 bg-transparent position-absolute end-0 h-100 px-3"
                type="button">+</button>
              <button class="single-product__decrease border-0 bg-transparent position-absolute start-0 h-100 px-3"
                type="button">-</button>
            </div>
            <button class="single-product__add-to-cart primary-button w-100" type="submit">اضافه الي السلة</button>
          </form>
        <?php else: ?>
          <p class="text-danger fw-bolder mb-3">هذا الكتاب غير متوفر حالياً.</p>
        <?php endif; ?>

        <div class="single-product__favourite d-flex align-items-center gap-2 mb-4">
          <i class="<?= $isFavourite ? 'fa-solid' : 'fa-regular' ?> fa-heart"></i>
          <?php if (is_logged_in()): ?>
            <form action="<?= base_url('index.php?action=favourite-toggle') ?>" method="post" class="m-0">
              <?= csrf_field() ?>
              <input type="hidden" name="book_id" value="<?= $bookId ?>">
              <button type="submit" class="border-0 bg-transparent p-0 text-decoration-underline">
                <?= $isFavourite ? 'إزالة من المفضلة' : 'اضافة للمفضلة' ?>
              </button>
            </form>
          <?php else: ?>
            <a href="<?= url('account') ?>" class="text-black text-decoration-underline">اضافة للمفضلة</a>
          <?php endif; ?>
        </div>
      </div>
      <div class="single-product__categories">
        <p class="mb-0">رمز المنتج: <?= $bookId ?></p>
        <div>
          <span>التصنيفات: </span>
          <a href="<?= url('shop', ['category' => (int) $book['category_id']]) ?>"><?= e($book['category_name']) ?></a>
        </div>
        <div>
          <span>اللغة: </span>
          <a href="<?= url('shop', ['language' => (int) $book['language_id']]) ?>"><?= e($book['language_name']) ?></a>
        </div>
      </div>
    </div>
  </section>
  <!-- Product details End -->

  <!-- Description and questions Start -->
  <section class="section-container">
    <nav class="mb-0">
      <div class="nav nav-tabs single-product__nav pb-0 gap-2" id="nav-tab" role="tablist">
        <button class="single-product__tab nav-link active" id="single-product__describtion-tab" data-bs-toggle="tab"
          data-bs-target="#nav-description" type="button" role="tab" aria-controls="nav-description"
          aria-selected="true">الوصف</button>
        <button class="single-product__tab nav-link" id="single-product__questions-tab" data-bs-toggle="tab"
          data-bs-target="#single-product__questions" type="button" role="tab" aria-controls="single-product__questions"
          aria-selected="false">الاسئلة الشائعة</button>
      </div>
    </nav>
    <div class="tab-content pt-4" id="nav-tabContent">
      <div class="tab-pane show active" id="nav-description" role="tabpanel"
        aria-labelledby="single-product__describtion-tab" tabindex="0">
        <p class="mb-2">
          كتاب <strong><?= e($book['book_name']) ?></strong> من تأليف <?= e($book['author_name']) ?>،
          ضمن تصنيف <?= e($book['category_name']) ?>، ومتاح باللغة <?= e($book['language_name']) ?>.
        </p>
        <p class="mb-0">السعر: <?= Book::formatPrice($book['price']) ?> - <?= Book::stockLabel($stock) ?>.</p>
      </div>
      <div class="questions tab-pane" id="single-product__questions" role="tabpanel"
        aria-labelledby="single-product__questions-tab" tabindex="0">
        <div class="questions__list accordion" id="question__list">
          <div class="questions__item accordion-item">
            <h2 class="questions__header accordion-header" id="question1">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne"
                aria-expanded="true" aria-controls="collapseOne">الشحن بيوصل خلال قد ايه؟</button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="question1"
              data-bs-parent="#question__list">
              <div class="accordion-body">
                خلال 3 ايام داخل القاهرة والجيزة و7 ايام خارج القاهرة والجيزة.
              </div>
            </div>
          </div>
          <div class="questions__item accordion-item">
            <h2 class="questions__header accordion-header" id="headingTwo">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">هل الكتاب أصلي؟</button>
            </h2>
            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
              data-bs-parent="#question__list">
              <div class="accordion-body">
                نعم، جميع الكتب المعروضة أصلية ومطابقة للوصف.
              </div>
            </div>
          </div>
          <div class="questions__item accordion-item">
            <h2 class="questions__header accordion-header" id="headingThree">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">متاح استبدال او استرجاع المنتج</button>
            </h2>
            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
              data-bs-parent="#question__list">
              <div class="accordion-body">
                نعم، متاح الاستبدال والاسترجاع خلال 7 ايام، برجاء مراجعة
                <a class="text-danger" href="<?= url('refund-policy') ?>">سياسة الاسترجاع والاستبدال</a>.
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Description and questions End -->

  <!-- Features Start -->
  <section class="section-container py-5">
    <div class="row">
      <div class="col-md-6 col-lg-3 mb-3">
        <div class="features__item d-flex align-items-center gap-2">
          <div class="features__img">
            <img class="w-100" src="<?= base_url('assets/images/feature-1.png') ?>" alt="">
          </div>
          <div>
            <h6 class="features__item-title m-0">شحن سريع</h6>
            <p class="features__item-text m-0">سعر شحن موحد لجميع المحافظات ويصلك في أقل من 72 ساعة</p>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 mb-3">
        <div class="features__item d-flex align-items-center gap-2">
          <div class="features__img">
            <img class="w-100" src="<?= base_url('assets/images/feature-2.png') ?>" alt="">
          </div>
          <div>
            <h6 class="features__item-title m-0">ضمان الجودة</h6>
            <p class="features__item-text m-0">كتب أصلية ومناسبة للاستخدام والاستبدال</p>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 mb-3">
        <div class="features__item d-flex align-items-center gap-2">
          <div class="features__img">
            <img class="w-100" src="<?= base_url('assets/images/feature-3.png') ?>" alt="">
          </div>
          <div>
            <h6 class="features__item-title m-0">دعم فني</h6>
            <p class="features__item-text m-0">تواصل معنا في أي وقت لأي استفسار</p>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 mb-3">
        <div class="features__item d-flex align-items-center gap-2">
          <div class="features__img">
            <img class="w-100" src="<?= base_url('assets/images/feature-4.png') ?>" alt="">
          </div>
          <div>
            <h6 class="features__item-title m-0">استبدال سهل</h6>
            <p class="features__item-text m-0">يمكنك استبدال واسترجاع المنتج حسب السياسة.</p>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Features End -->

  <!-- May love Start -->
  <section class="section-container">
    <div class="d-flex gap-4 align-items-center w-100 mb-4">
      <h5 class="m-0">قد يعجبك ايضا...</h5>
      <hr class="flex-grow-1">
    </div>
    <div class="row">
      <?php foreach ($suggestedBooks as $suggestedBook): ?>
        <?php if ((int) $suggestedBook['id'] !== $bookId): ?>
          <?php render_product_card($suggestedBook, 'col-6 col-md-4 col-lg-3 mb-5'); ?>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  </section>
  <!-- May love End -->

  <!-- Related products Start -->
  <section class="section-container">
    <div class="d-flex gap-4 align-items-center w-100 mb-4">
      <h5 class="m-0">منتجات ذات صلة</h5>
      <hr class="flex-grow-1">
    </div>
    <?php if (empty($relatedBooks)): ?>
      <p class="text-muted">لا توجد كتب ذات صلة حالياً.</p>
    <?php else: ?>
      <div class="row">
        <?php foreach ($relatedBooks as $relatedBook): ?>
          <?php render_product_card($relatedBook, 'col-6 col-md-4 col-lg-3 mb-5'); ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
  <!-- Related products End -->

  <!-- Users comments Start -->
  <section class="section-container comments mb-5">
    <div class="d-flex gap-4 align-items-center w-100 mb-4">
      <h5 class="m-0">أعرف اراء عملاؤنا</h5>
      <hr class="flex-grow-1">
    </div>
    <div class="comments__slider owl-carousel owl-theme">
      <div class="comments__item">
        <div class="comments__icon">
          <img class="w-100" src="<?= base_url('assets/images/quote.png') ?>" alt="">
        </div>
        <div class="comments__text mb-3">الكتاب جميل جدا والتوصيل كان سريع.</div>
        <div class="comments__author d-flex align-items-center gap-2">
          <div class="comments__author-dash"></div>
          <div class="comments__author-name fw-bolder">Moamen Sherif</div>
        </div>
      </div>
      <div class="comments__item">
        <div class="comments__icon">
          <img class="w-100" src="<?= base_url('assets/images/quote.png') ?>" alt="">
        </div>
        <div class="comments__text mb-3">تجربة شراء ممتازة والكتاب بحالة جيدة.</div>
        <div class="comments__author d-flex align-items-center gap-2">
          <div class="comments__author-dash"></div>
          <div class="comments__author-name fw-bolder">Ahmed Ali</div>
        </div>
      </div>
    </div>
  </section>
  <!-- Users comments End -->
</main>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
