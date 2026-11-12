<?php

if (!defined('ADMIN_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

$pageTitle = 'التصنيفات';
$editingId = (int) query('edit', 0);
$categoryModel = new Categories(db());
$editingCategory = null;

if ($editingId > 0) {
    $editingCategory = $categoryModel->getCategoryById($editingId);
    if ($editingCategory === null) {
        flash('error', 'التصنيف المطلوب غير موجود.');
        admin_redirect('categories');
    }
}

$categories = $categoryModel->getAllCategories();

require ADMIN_ROOT . '/inc/header.php';
?>
<div class="admin-page-head">
  <div>
    <h2>التصنيفات</h2>
    <p>إضافة وتعديل وحذف تصنيفات الكتب في المتجر.</p>
  </div>
</div>

<div class="admin-card admin-form-card">
  <div class="admin-card-header">
    <div>
      <h3><?= $editingCategory === null ? 'إضافة تصنيف' : 'تعديل التصنيف' ?></h3>
      <p><?= $editingCategory === null ? 'أدخل اسم التصنيف الجديد.' : 'حدّث اسم التصنيف المحدد.' ?></p>
    </div>
  </div>
  <div class="admin-card-body">
    <form action="<?= base_url('admin/index.php') ?>" method="post" class="admin-inline-form">
      <?= admin_csrf_field() ?>
      <input type="hidden" name="action" value="save-category">
      <input type="hidden" name="id" value="<?= (int) ($editingCategory['id'] ?? 0) ?>">
      <div class="admin-form-group flex-grow-1">
        <label for="name">اسم التصنيف</label>
        <input id="name" type="text" name="name" maxlength="100" required
          value="<?= e($editingCategory['name'] ?? '') ?>" placeholder="مثال: روايات">
      </div>
      <div class="admin-form-actions">
        <button class="admin-btn admin-btn-primary" type="submit">
          <i class="fa-solid fa-floppy-disk"></i>
          <?= $editingCategory === null ? 'إضافة' : 'حفظ' ?>
        </button>
        <?php if ($editingCategory !== null): ?>
          <a class="admin-btn admin-btn-secondary" href="<?= admin_url('categories') ?>">إلغاء</a>
        <?php endif; ?>
      </div>
    </form>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <div>
      <h3>قائمة التصنيفات</h3>
      <p>إجمالي التصنيفات: <?= count($categories) ?></p>
    </div>
  </div>
  <div class="admin-table-wrap">
    <?php if (empty($categories)): ?>
      <div class="admin-empty-state">
        <i class="fa-solid fa-layer-group"></i>
        <h3>لا توجد تصنيفات</h3>
        <p>أضف أول تصنيف من النموذج أعلاه.</p>
      </div>
    <?php else: ?>
      <table class="admin-table">
        <thead>
          <tr>
            <th>#</th>
            <th>اسم التصنيف</th>
            <th>إجراءات</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($categories as $category): ?>
            <tr>
              <td><?= (int) $category['id'] ?></td>
              <td><strong><?= e($category['name']) ?></strong></td>
              <td>
                <div class="admin-table-actions">
                  <a class="admin-btn admin-btn-soft admin-btn-sm"
                    href="<?= admin_url('categories', ['edit' => (int) $category['id']]) ?>">
                    <i class="fa-solid fa-pen"></i>
                    تعديل
                  </a>
                  <form action="<?= admin_url('categories') ?>" method="post" class="m-0"
                    data-confirm="هل أنت متأكد من حذف هذا التصنيف؟">
                    <?= admin_csrf_field() ?>
                    <input type="hidden" name="action" value="delete-category">
                    <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">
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
