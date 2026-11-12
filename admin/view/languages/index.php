<?php

if (!defined('ADMIN_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

$pageTitle = 'اللغات';
$editingId = (int) query('edit', 0);
$languageModel = new Language(db());
$editingLanguage = null;

if ($editingId > 0) {
    $editingLanguage = $languageModel->getLanguageById($editingId);
    if ($editingLanguage === null) {
        flash('error', 'اللغة المطلوبة غير موجودة.');
        admin_redirect('languages');
    }
}

$languages = $languageModel->getAllLanguages();

require ADMIN_ROOT . '/inc/header.php';
?>
<div class="admin-page-head">
  <div>
    <h2>اللغات</h2>
    <p>إضافة وتعديل وحذف لغات الكتب في المتجر.</p>
  </div>
</div>

<div class="admin-card admin-form-card">
  <div class="admin-card-header">
    <div>
      <h3><?= $editingLanguage === null ? 'إضافة لغة' : 'تعديل اللغة' ?></h3>
      <p><?= $editingLanguage === null ? 'أدخل اسم اللغة الجديدة.' : 'حدّث اسم اللغة المحددة.' ?></p>
    </div>
  </div>
  <div class="admin-card-body">
    <form action="<?= base_url('admin/index.php') ?>" method="post" class="admin-inline-form">
      <?= admin_csrf_field() ?>
      <input type="hidden" name="action" value="save-language">
      <input type="hidden" name="id" value="<?= (int) ($editingLanguage['id'] ?? 0) ?>">
      <div class="admin-form-group flex-grow-1">
        <label for="name">اسم اللغة</label>
        <input id="name" type="text" name="name" maxlength="100" required
          value="<?= e($editingLanguage['name'] ?? '') ?>" placeholder="مثال: العربية">
      </div>
      <div class="admin-form-actions">
        <button class="admin-btn admin-btn-primary" type="submit">
          <i class="fa-solid fa-floppy-disk"></i>
          <?= $editingLanguage === null ? 'إضافة' : 'حفظ' ?>
        </button>
        <?php if ($editingLanguage !== null): ?>
          <a class="admin-btn admin-btn-secondary" href="<?= admin_url('languages') ?>">إلغاء</a>
        <?php endif; ?>
      </div>
    </form>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <div>
      <h3>قائمة اللغات</h3>
      <p>إجمالي اللغات: <?= count($languages) ?></p>
    </div>
  </div>
  <div class="admin-table-wrap">
    <?php if (empty($languages)): ?>
      <div class="admin-empty-state">
        <i class="fa-solid fa-language"></i>
        <h3>لا توجد لغات</h3>
        <p>أضف أول لغة من النموذج أعلاه.</p>
      </div>
    <?php else: ?>
      <table class="admin-table">
        <thead>
          <tr>
            <th>#</th>
            <th>اسم اللغة</th>
            <th>إجراءات</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($languages as $language): ?>
            <tr>
              <td><?= (int) $language['id'] ?></td>
              <td><strong><?= e($language['name']) ?></strong></td>
              <td>
                <div class="admin-table-actions">
                  <a class="admin-btn admin-btn-soft admin-btn-sm"
                    href="<?= admin_url('languages', ['edit' => (int) $language['id']]) ?>">
                    <i class="fa-solid fa-pen"></i>
                    تعديل
                  </a>
                  <form action="<?= admin_url('languages') ?>" method="post" class="m-0"
                    data-confirm="هل أنت متأكد من حذف هذه اللغة؟">
                    <?= admin_csrf_field() ?>
                    <input type="hidden" name="action" value="delete-language">
                    <input type="hidden" name="id" value="<?= (int) $language['id'] ?>">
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
