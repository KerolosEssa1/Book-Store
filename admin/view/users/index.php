<?php

if (!defined('ADMIN_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

$pageTitle = 'المستخدمون';
$search = trim((string) query('search', ''));
$role = (string) query('role', '');
$allowedRoles = ['admin', 'customer'];

if (!in_array($role, $allowedRoles, true)) {
    $role = '';
}

$currentAdmin = admin_auth();
$currentAdminId = (int) ($currentAdmin['id'] ?? 0);
$userModel = new User(db());
$users = $userModel->getAllUsers();
$adminCount = $userModel->countAdmins();

if ($role !== '') {
    $users = array_values(array_filter(
        $users,
        static fn(array $user): bool => ($user['role'] ?? '') === $role
    ));
}

if ($search !== '') {
    $users = array_values(array_filter(
        $users,
        static function (array $user) use ($search): bool {
            $haystack = implode(' ', [
                (string) ($user['name'] ?? ''),
                (string) ($user['email'] ?? ''),
            ]);

            return stripos($haystack, $search) !== false;
        }
    ));
}

require ADMIN_ROOT . '/inc/header.php';
?>
<div class="admin-page-head">
  <div>
    <h2>المستخدمون</h2>
    <p>إدارة حسابات المتجر وصلاحيات الوصول إلى لوحة التحكم.</p>
  </div>
</div>

<div class="admin-card">
  <form class="admin-search-bar" action="<?= base_url('admin/index.php') ?>" method="get">
    <input type="hidden" name="page" value="users">
    <input type="search" name="search" value="<?= e($search) ?>" placeholder="ابحث بالاسم أو البريد الإلكتروني...">
    <select name="role" aria-label="الصلاحية">
      <option value="">كل الصلاحيات</option>
      <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>إداري</option>
      <option value="customer" <?= $role === 'customer' ? 'selected' : '' ?>>عميل</option>
    </select>
    <button class="admin-btn admin-btn-primary" type="submit">
      <i class="fa-solid fa-magnifying-glass"></i>
      بحث
    </button>
    <a class="admin-btn admin-btn-secondary" href="<?= admin_url('users') ?>">إعادة تعيين</a>
  </form>

  <div class="admin-card-body" style="padding-bottom:0;">
    <p class="admin-help m-0">
      إجمالي المستخدمين: <?= count($users) ?> — الحسابات الإدارية: <?= $adminCount ?>
    </p>
  </div>

  <div class="admin-table-wrap">
    <?php if (empty($users)): ?>
      <div class="admin-empty-state">
        <i class="fa-solid fa-users"></i>
        <h3>لا يوجد مستخدمون مطابقون</h3>
        <p>جرّب تغيير كلمات البحث أو عامل تصفية الصلاحية.</p>
      </div>
    <?php else: ?>
      <table class="admin-table">
        <thead>
          <tr>
            <th>المستخدم</th>
            <th>البريد الإلكتروني</th>
            <th>الصلاحية</th>
            <th>تاريخ التسجيل</th>
            <th>إجراءات</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $user): ?>
            <?php
            $userId = (int) $user['id'];
            $isCurrentUser = $userId === $currentAdminId;
            $userRole = (string) ($user['role'] ?? 'customer');
            ?>
            <tr>
              <td>
                <strong><?= e($user['name']) ?></strong>
                <?php if ($isCurrentUser): ?>
                  <span class="admin-badge admin-badge--info" style="margin-inline-start:6px;">حسابك</span>
                <?php endif; ?>
              </td>
              <td><?= e($user['email']) ?></td>
              <td>
                <span class="admin-badge admin-badge--<?= $userRole === 'admin' ? 'success' : 'info' ?>">
                  <?= $userRole === 'admin' ? 'إداري' : 'عميل' ?>
                </span>
              </td>
              <td><?= e(format_date($user['created_at'])) ?></td>
              <td>
                <div class="admin-table-actions">
                  <?php if ($isCurrentUser): ?>
                    <span class="admin-help">لا يمكن تغيير صلاحية حسابك الحالي.</span>
                  <?php else: ?>
                    <form action="<?= admin_url('users') ?>" method="post" class="admin-status-form">
                      <?= admin_csrf_field() ?>
                      <input type="hidden" name="action" value="update-role">
                      <input type="hidden" name="user_id" value="<?= $userId ?>">
                      <select name="role" aria-label="صلاحية المستخدم">
                        <option value="customer" <?= $userRole === 'customer' ? 'selected' : '' ?>>عميل</option>
                        <option value="admin" <?= $userRole === 'admin' ? 'selected' : '' ?>>إداري</option>
                      </select>
                      <button class="admin-btn admin-btn-soft admin-btn-sm" type="submit" title="حفظ الصلاحية">
                        <i class="fa-solid fa-check"></i>
                      </button>
                    </form>
                    <form action="<?= admin_url('users') ?>" method="post" class="m-0"
                      data-confirm="هل أنت متأكد من حذف هذا المستخدم؟">
                      <?= admin_csrf_field() ?>
                      <input type="hidden" name="action" value="delete-user">
                      <input type="hidden" name="id" value="<?= $userId ?>">
                      <button class="admin-btn admin-btn-danger admin-btn-sm" type="submit">
                        <i class="fa-solid fa-trash"></i>
                        حذف
                      </button>
                    </form>
                  <?php endif; ?>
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
