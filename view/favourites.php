<?php
if (!defined('APP_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

require_once __DIR__ . '/../inc/header.php';

$currentUser = auth_user();
$favourites = (new Favourite(db()))->allForUser((int) $currentUser['id']);
?>

<main>
      <div
        class="page-top d-flex justify-content-center align-items-center flex-column text-center"
      >
        <div class="page-top__overlay"></div>
        <div class="position-relative">
          <div class="page-top__title mb-3">
            <h2>المفضلة</h2>
          </div>
          <div class="page-top__breadcrumb">
            <a class="text-gray" href="<?= url('home') ?>">الرئيسية</a> /
            <span class="text-gray">المفضلة</span>
          </div>
        </div>
      </div>

      <div class="my-5 py-5">
        <section class="section-container favourites">
          <?php if (empty($favourites)): ?>
            <div class="text-center py-5">
              <p class="mb-3">لا توجد كتب في المفضلة.</p>
              <a class="primary-button text-decoration-none" href="<?= url('shop') ?>">تصفح المنتجات</a>
            </div>
          <?php else: ?>
            <table class="w-100">
              <thead>
                <th class="d-none d-md-table-cell"></th>
                <th class="d-none d-md-table-cell"></th>
                <th class="d-none d-md-table-cell">الاسم</th>
                <th class="d-none d-md-table-cell">السعر</th>
                <th class="d-none d-md-table-cell">تاريخ الاضافه</th>
                <th class="d-none d-md-table-cell">المخزون</th>
                <th class="d-table-cell d-md-none">product</th>
              </thead>
              <tbody class="text-center">
                <?php foreach ($favourites as $favourite): ?>
                  <tr>
                    <td class="d-block d-md-table-cell">
                      <form action="<?= base_url('index.php?action=favourite-toggle') ?>" method="post" class="m-0">
                        <?= csrf_field() ?>
                        <input type="hidden" name="book_id" value="<?= (int) $favourite['id'] ?>">
                        <button type="submit" class="favourites__remove m-auto border-0 bg-transparent" aria-label="حذف">
                          <i class="fa-solid fa-xmark"></i>
                        </button>
                      </form>
                    </td>
                    <td class="d-block d-md-table-cell favourites__img">
                      <img src="<?= e(Book::imageUrl($favourite['image'], (int) $favourite['id'])) ?>" alt="<?= e($favourite['book_name']) ?>" />
                    </td>
                    <td class="d-block d-md-table-cell">
                      <a href="<?= url('product', ['id' => (int) $favourite['id']]) ?>"><?= e($favourite['book_name']) ?></a>
                    </td>
                    <td class="d-block d-md-table-cell">
                      <span class="product__price"><?= e(Book::formatPrice($favourite['price'])) ?></span>
                    </td>
                    <td class="d-block d-md-table-cell"><?= e(format_date($favourite['added_at'])) ?></td>
                    <td class="d-block d-md-table-cell">
                      <span class="me-2"><i class="fa-solid <?= (int) $favourite['stock'] > 0 ? 'fa-check' : 'fa-xmark' ?>"></i></span>
                      <span class="d-inline-block d-md-none d-lg-inline-block"><?= e(Book::stockLabel((int) $favourite['stock'])) ?></span>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          <?php endif; ?>
        </section>
      </div>
    </main>

<?php
require_once __DIR__ . '/../inc/footer.php';
?>
