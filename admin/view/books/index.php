<?php

if (!defined('ADMIN_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

$pageTitle = 'الكتب';

$search = trim((string) query('search', ''));
$categoryId = (int) query('category_id', 0);
$authorId = (int) query('author_id', 0);
$languageId = (int) query('language_id', 0);
$currentPage = max(1, (int) query('page_number', 1));
$perPage = 15;

$bookModel = new Book(db());
$totalBooks = $bookModel->countSearchBooks($search, $categoryId, $authorId, $languageId);
$totalPages = max(1, (int) ceil($totalBooks / $perPage));

if ($currentPage > $totalPages) {
    $currentPage = $totalPages;
}

$offset = ($currentPage - 1) * $perPage;
$books = $bookModel->searchBook($search, $categoryId, $authorId, $languageId, $perPage, $offset);
$authors = (new Author(db()))->getAllAuthors();
$categories = (new Categories(db()))->getAllCategories();
$languages = (new Language(db()))->getAllLanguages();

$filterParams = [
    'search' => $search,
    'category_id' => $categoryId,
    'author_id' => $authorId,
    'language_id' => $languageId,
];

require ADMIN_ROOT . '/inc/header.php';
?>
<div class="admin-page-head">
  <div>
    <h2>الكتب</h2>
    <p>إدارة كتب المتجر، البحث فيها، وتحديث المخزون والأسعار.</p>
  </div>
  <div class="admin-page-actions">
    <a class="admin-btn admin-btn-primary" href="<?= admin_url('book-form') ?>">
      <i class="fa-solid fa-plus"></i>
      إضافة كتاب
    </a>
  </div>
</div>

<div class="admin-card">
  <form class="admin-search-bar" action="<?= base_url('admin/index.php') ?>" method="get">
    <input type="hidden" name="page" value="books">
    <input type="search" name="search" value="<?= e($search) ?>" placeholder="ابحث باسم الكتاب أو المؤلف...">
    <select name="category_id" aria-label="التصنيف">
      <option value="0">كل التصنيفات</option>
      <?php foreach ($categories as $category): ?>
        <option value="<?= (int) $category['id'] ?>" <?= $categoryId === (int) $category['id'] ? 'selected' : '' ?>>
          <?= e($category['name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <select name="author_id" aria-label="المؤلف">
      <option value="0">كل المؤلفين</option>
      <?php foreach ($authors as $author): ?>
        <option value="<?= (int) $author['id'] ?>" <?= $authorId === (int) $author['id'] ? 'selected' : '' ?>>
          <?= e($author['name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <select name="language_id" aria-label="اللغة">
      <option value="0">كل اللغات</option>
      <?php foreach ($languages as $language): ?>
        <option value="<?= (int) $language['id'] ?>" <?= $languageId === (int) $language['id'] ? 'selected' : '' ?>>
          <?= e($language['name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <button class="admin-btn admin-btn-primary" type="submit">
      <i class="fa-solid fa-magnifying-glass"></i>
      بحث
    </button>
    <a class="admin-btn admin-btn-secondary" href="<?= admin_url('books') ?>">إعادة تعيين</a>
  </form>

  <div class="admin-table-wrap">
    <?php if (empty($books)): ?>
      <div class="admin-empty-state">
        <i class="fa-solid fa-book-open"></i>
        <h3>لا توجد كتب مطابقة</h3>
        <p>جرّب تغيير كلمات البحث أو أضف كتاباً جديداً إلى المتجر.</p>
      </div>
    <?php else: ?>
      <table class="admin-table">
        <thead>
          <tr>
            <th>الكتاب</th>
            <th>التصنيف</th>
            <th>اللغة</th>
            <th>السعر</th>
            <th>المخزون</th>
            <th>إجراءات</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($books as $book): ?>
            <tr>
              <td>
                <div class="admin-book-cell">
                  <img class="admin-book-thumb"
                    src="<?= e(Book::imageUrl($book['image'] ?? '', (int) $book['id'])) ?>"
                    alt="<?= e($book['name']) ?>">
                  <div>
                    <strong><?= e($book['name']) ?></strong>
                    <span><?= e($book['author_name']) ?></span>
                  </div>
                </div>
              </td>
              <td><?= e($book['category_name'] ?? '—') ?></td>
              <td><?= e($book['language_name'] ?? '—') ?></td>
              <td><?= e(Book::formatPrice($book['price'])) ?></td>
              <td>
                <span class="admin-badge admin-badge--<?= (int) $book['stock'] > 0 ? 'success' : 'danger' ?>">
                  <?= (int) $book['stock'] ?>
                </span>
              </td>
              <td>
                <div class="admin-table-actions">
                  <a class="admin-btn admin-btn-soft admin-btn-sm"
                    href="<?= admin_url('book-form', ['id' => (int) $book['id']]) ?>">
                    <i class="fa-solid fa-pen"></i>
                    تعديل
                  </a>
                  <form action="<?= admin_url('books') ?>" method="post" class="m-0"
                    data-confirm="هل أنت متأكد من حذف هذا الكتاب؟">
                    <?= admin_csrf_field() ?>
                    <input type="hidden" name="action" value="delete-book">
                    <input type="hidden" name="id" value="<?= (int) $book['id'] ?>">
                    <button class="admin-btn admin-btn-danger admin-btn-sm" type="submit">
                      <i class="fa-solid fa-trash"></i>
                      حذف
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>

<?php if ($totalPages > 1): ?>
  <div class="admin-card">
    <div class="admin-card-body d-flex flex-wrap align-items-center justify-content-between gap-2">
      <span class="admin-help">إجمالي النتائج: <?= $totalBooks ?> — الصفحة <?= $currentPage ?> من <?= $totalPages ?></span>
      <div class="admin-page-actions">
        <?php
        $previousParams = $filterParams;
        $previousParams['page_number'] = max(1, $currentPage - 1);
        $nextParams = $filterParams;
        $nextParams['page_number'] = min($totalPages, $currentPage + 1);
        ?>
        <a class="admin-btn admin-btn-secondary admin-btn-sm <?= $currentPage <= 1 ? 'disabled' : '' ?>"
          href="<?= admin_url('books', $previousParams) ?>">السابق</a>
        <a class="admin-btn admin-btn-secondary admin-btn-sm <?= $currentPage >= $totalPages ? 'disabled' : '' ?>"
          href="<?= admin_url('books', $nextParams) ?>">التالي</a>
      </div>
    </div>
  </div>
<?php endif; ?>
<?php require ADMIN_ROOT . '/inc/footer.php'; ?>
