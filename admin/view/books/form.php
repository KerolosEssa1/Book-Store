<?php

if (!defined('ADMIN_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

$pageTitle = 'نموذج الكتاب';
$bookId = (int) query('id', 0);
$bookModel = new Book(db());
$book = null;

if ($bookId > 0) {
    $book = $bookModel->getBookById($bookId);
    if ($book === null) {
        flash('error', 'الكتاب المطلوب غير موجود.');
        admin_redirect('books');
    }
}

$authors = (new Author(db()))->getAllAuthors();
$categories = (new Categories(db()))->getAllCategories();
$languages = (new Language(db()))->getAllLanguages();

$selectedAuthor = (int) ($book['author_id'] ?? 0);
$selectedCategory = (int) ($book['category_id'] ?? 0);
$selectedLanguage = (int) ($book['language_id'] ?? 0);

require ADMIN_ROOT . '/inc/header.php';
?>
<div class="admin-page-head">
  <div>
    <h2><?= $book === null ? 'إضافة كتاب جديد' : 'تعديل الكتاب' ?></h2>
    <p>املأ بيانات الكتاب واختر المؤلف والتصنيف واللغة المناسبة.</p>
  </div>
  <div class="admin-page-actions">
    <a class="admin-btn admin-btn-secondary" href="<?= admin_url('books') ?>">
      <i class="fa-solid fa-arrow-right"></i>
      العودة إلى الكتب
    </a>
  </div>
</div>

<div class="admin-card admin-form-card">
  <div class="admin-card-body">
    <form action="<?= base_url('admin/index.php') ?>" method="post" enctype="multipart/form-data">
      <?= admin_csrf_field() ?>
      <input type="hidden" name="action" value="save-book">
      <input type="hidden" name="id" value="<?= (int) ($book['id'] ?? 0) ?>">

      <div class="admin-form-grid">
        <div class="admin-form-group admin-form-group--full">
          <label for="name">اسم الكتاب</label>
          <input id="name" type="text" name="name" maxlength="200" required
            value="<?= e($book['name'] ?? '') ?>">
        </div>

        <div class="admin-form-group">
          <label for="price">السعر</label>
          <input id="price" type="number" name="price" min="0" step="0.01" required
            value="<?= e($book['price'] ?? '') ?>">
        </div>

        <div class="admin-form-group">
          <label for="stock">المخزون</label>
          <input id="stock" type="number" name="stock" min="0" step="1" required
            value="<?= e($book['stock'] ?? '') ?>">
        </div>

        <div class="admin-form-group">
          <label for="author_id">المؤلف</label>
          <select id="author_id" name="author_id" required>
            <option value="">اختر المؤلف</option>
            <?php foreach ($authors as $author): ?>
              <option value="<?= (int) $author['id'] ?>" <?= $selectedAuthor === (int) $author['id'] ? 'selected' : '' ?>>
                <?= e($author['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="admin-form-group">
          <label for="category_id">التصنيف</label>
          <select id="category_id" name="category_id" required>
            <option value="">اختر التصنيف</option>
            <?php foreach ($categories as $category): ?>
              <option value="<?= (int) $category['id'] ?>" <?= $selectedCategory === (int) $category['id'] ? 'selected' : '' ?>>
                <?= e($category['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="admin-form-group">
          <label for="language_id">اللغة</label>
          <select id="language_id" name="language_id" required>
            <option value="">اختر اللغة</option>
            <?php foreach ($languages as $language): ?>
              <option value="<?= (int) $language['id'] ?>" <?= $selectedLanguage === (int) $language['id'] ? 'selected' : '' ?>>
                <?= e($language['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="admin-form-group admin-form-group--full">
          <label for="image">صورة الكتاب</label>
          <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp">
          <span class="admin-help">الصيغ المسموحة: JPG أو PNG أو WEBP، وبحجم أقصى 2 ميجابايت.</span>

          <?php if (!empty($book['image'])): ?>
            <div class="admin-form-current-image">
              <img src="<?= e(Book::imageUrl($book['image'], (int) $book['id'])) ?>" alt="<?= e($book['name']) ?>">
              <div>
                <strong>الصورة الحالية</strong>
                <p class="admin-help m-0">اترك حقل الصورة فارغاً للاحتفاظ بالصورة الحالية.</p>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div class="admin-form-actions">
        <button class="admin-btn admin-btn-primary" type="submit">
          <i class="fa-solid fa-floppy-disk"></i>
          <?= $book === null ? 'إضافة الكتاب' : 'حفظ التعديلات' ?>
        </button>
        <a class="admin-btn admin-btn-secondary" href="<?= admin_url('books') ?>">إلغاء</a>
      </div>
    </form>
  </div>
</div>
<?php require ADMIN_ROOT . '/inc/footer.php'; ?>
