<?php

if (!defined('ADMIN_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

$pageTitle = 'المؤلفون';
$editingId = (int) query('edit', 0);
$authorModel = new Author(db());
$editingAuthor = null;

if ($editingId > 0) {
    $editingAuthor = $authorModel->getAuthorById($editingId);
    if ($editingAuthor === null) {
        flash('error', 'المؤلف المطلوب غير موجود.');
        admin_redirect('authors');
    }
}

$authors = $authorModel->getAllAuthors();

require ADMIN_ROOT . '/inc/header.php';
?>
<div class="admin-page-head">
  <div>
    <h2>المؤلفون</h2>
    <p>إضافة وتعديل وحذف مؤلفي الكتب في المتجر.</p>
  </div>
</div>

<div class="admin-card admin-form-card">
  <div class="admin-card-header">
    <div>
      <h3><?= $editingAuthor === null ? 'إضافة مؤلف' : 'تعديل المؤلف' ?></h3>
      <p><?= $editingAuthor === null ? 'أدخل اسم المؤلف الجديد.' : 'حدّث اسم المؤلف المحدد.' ?></p>
    </div>
  </div>
  <div class="admin-card-body">
    <form action="<?= base_url('admin/index.php') ?>" method="post" class="admin-inline-form">
      <?= admin_csrf_field() ?>
      <input type="hidden" name="action" value="save-author">
      <input type="hidden" name="id" value="<?= (int) ($editingAuthor['id'] ?? 0) ?>">
      <div class="admin-form-group flex-grow-1">
        <label for="name">اسم المؤلف</label>
        <input id="name" type="text" name="name" maxlength="100" required
          value="<?= e($editingAuthor['name'] ?? '') ?>" placeholder="مثال: نجيب محفوظ">
      </div>
      <div class="admin-form-actions">
        <button class="admin-btn admin-btn-primary" type="submit">
          <i class="fa-solid fa-floppy-disk"></i>
          <?= $editingAuthor === null ? 'إضافة' : 'حفظ' ?>
        </button>
        <?php if ($editingAuthor !== null): ?>
          <a class="admin-btn admin-btn-secondary" href="<?= admin_url('authors') ?>">إلغاء</a>
        <?php endif; ?>
      </div>
    </form>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <div>
      <h3>قائمة المؤلفين</h3>
      <p>إجمالي المؤلفين: <?= count($authors) ?></p>
    </div>
  </div>
  <div class="admin-table-wrap">
    <?php if (empty($authors)): ?>
      <div class="admin-empty-state">
        <i class="fa-solid fa-user-pen"></i>
        <h3>لا يوجد مؤلفون</h3>
        <p>أضف أول مؤلف من النموذج أعلاه.</p>
      </div>
    <?php else: ?>
      <table class="admin-table">
        <thead>
          <tr>
            <th>#</th>
            <th>اسم المؤلف</th>
            <th>إجراءات</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($authors as $author): ?>
            <tr>
              <td><?= (int) $author['id'] ?></td>
              <td><strong><?= e($author['name']) ?></strong></td>
              <td>
                <div class="admin-table-actions">
                  <a class="admin-btn admin-btn-soft admin-btn-sm"
                    href="<?= admin_url('authors', ['edit' => (int) $author['id']]) ?>">
                    <i class="fa-solid fa-pen"></i>
                    تعديل
                  </a>
                  <form action="<?= admin_url('authors') ?>" method="post" class="m-0"
                    data-confirm="هل أنت متأكد من حذف هذا المؤلف؟">
                    <?= admin_csrf_field() ?>
                    <input type="hidden" name="action" value="delete-author">
                    <input type="hidden" name="id" value="<?= (int) $author['id'] ?>">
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
<?php require ADMIN_ROOT . '/inc/footer.php'; ?>
