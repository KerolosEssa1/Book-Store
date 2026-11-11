<?php
if (!defined('APP_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

require_once __DIR__ . '/../inc/header.php';

$bookModel = new Book(db());
$categoryModel = new Categories(db());
$authorModel = new Author(db());
$languageModel = new Language(db());

$search = trim((string) query('search'));
$categoryId = (int) query('category', 0);
$authorId = (int) query('author', 0);
$languageId = (int) query('language', 0);
$requestedPage = max(1, (int) query('page_number', 1));
$perPage = 12;

$totalBooks = $bookModel->countSearchBooks($search, $categoryId, $authorId, $languageId);
$totalPages = max(1, (int) ceil($totalBooks / $perPage));
$currentPageNumber = min($requestedPage, $totalPages);
$offset = ($currentPageNumber - 1) * $perPage;
$books = $bookModel->searchBook($search, $categoryId, $authorId, $languageId, $perPage, $offset);

$filterParams = [];
if ($search !== '') {
    $filterParams['search'] = $search;
}
if ($categoryId > 0) {
    $filterParams['category'] = $categoryId;
}
if ($authorId > 0) {
    $filterParams['author'] = $authorId;
}
if ($languageId > 0) {
    $filterParams['language'] = $languageId;
}

$categories = $categoryModel->getAllCategories();
$authors = $authorModel->getAllAuthors();
$languages = $languageModel->getAllLanguages();

$startResult = $totalBooks > 0 ? $offset + 1 : 0;
$endResult = min($offset + $perPage, $totalBooks);
?>

<main>

  <div class="page-top d-flex justify-content-center align-items-center flex-column text-center">
    <div class="page-top__overlay"></div>
    <div class="position-relative">
      <div class="page-top__title mb-3">
        <h2>المتجر</h2>
      </div>
      <div class="page-top__breadcrumb">
        <a class="text-gray" href="<?= url('home') ?>">الرئيسية</a> /
        <span class="text-gray">المتجر</span>
      </div>
    </div>
  </div>

  <div class="section-container d-block gap-5 shop mt-5 pt-5">
    <div class="shop__products col-12">
      <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <p class="m-0">عرض <?= $startResult ?> - <?= $endResult ?> من أصل <?= $totalBooks ?> نتيجة</p>
        <form action="<?= url('shop') ?>" method="get" class="d-flex">
          <input type="hidden" name="page" value="shop">
          <?php foreach (['category' => $categoryId, 'author' => $authorId, 'language' => $languageId] as $key => $value): ?>
            <?php if ($value > 0): ?>
              <input type="hidden" name="<?= e($key) ?>" value="<?= (int) $value ?>">
            <?php endif; ?>
          <?php endforeach; ?>
          <div class="filter__search position-relative">
            <input class="w-100 py-1 ps-2" type="search" name="search" value="<?= e($search) ?>"
              placeholder="بتدور علي ايه؟">
            <button class="filter__search-icon position-absolute h-100 top-0 end-0 p-2 d-flex justify-content-center align-items-center border-0 bg-transparent"
              type="submit" aria-label="بحث">
              <i class="fa-solid fa-magnifying-glass"></i>
            </button>
          </div>
        </form>
      </div>

      <div class="shop__filter mb-4 p-3 border rounded-3">
        <form action="<?= url('shop') ?>" method="get" class="row g-2 align-items-end">
          <input type="hidden" name="page" value="shop">
          <?php if ($search !== ''): ?>
            <input type="hidden" name="search" value="<?= e($search) ?>">
          <?php endif; ?>
          <div class="col-md-3">
            <label class="form-label" for="filter-category">التصنيف</label>
            <select class="form-select" id="filter-category" name="category">
              <option value="0">كل التصنيفات</option>
              <?php foreach ($categories as $category): ?>
                <option value="<?= (int) $category['id'] ?>" <?= $categoryId === (int) $category['id'] ? 'selected' : '' ?>>
                  <?= e($category['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label" for="filter-author">المؤلف</label>
            <select class="form-select" id="filter-author" name="author">
              <option value="0">كل المؤلفين</option>
              <?php foreach ($authors as $author): ?>
                <option value="<?= (int) $author['id'] ?>" <?= $authorId === (int) $author['id'] ? 'selected' : '' ?>>
                  <?= e($author['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label" for="filter-language">اللغة</label>
            <select class="form-select" id="filter-language" name="language">
              <option value="0">كل اللغات</option>
              <?php foreach ($languages as $language): ?>
                <option value="<?= (int) $language['id'] ?>" <?= $languageId === (int) $language['id'] ? 'selected' : '' ?>>
                  <?= e($language['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-dark flex-grow-1" type="submit">تصفية</button>
            <a class="btn btn-outline-secondary" href="<?= url('shop') ?>">إلغاء</a>
          </div>
        </form>
      </div>

      <?php if (empty($books)): ?>
        <div class="text-center py-5">
          <p class="mb-3">لا توجد كتب مطابقة لبحثك.</p>
          <a class="btn btn-dark" href="<?= url('shop') ?>">عرض كل الكتب</a>
        </div>
      <?php else: ?>
        <div class="row products__list">
          <?php foreach ($books as $book): ?>
            <?php render_product_card($book, 'col-6 col-md-4 col-lg-3 mb-5'); ?>
          <?php endforeach; ?>
        </div>

        <?php render_pagination($currentPageNumber, $totalPages, $filterParams, 'shop'); ?>
      <?php endif; ?>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
