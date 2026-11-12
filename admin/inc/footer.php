<?php

if (!defined('ADMIN_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

$adminAuthPage = $adminAuthPage ?? false;
?>
  <?php if ($adminAuthPage): ?>
    </div>
  <?php else: ?>
        </main>
        <footer class="admin-footer">
          <span>لوحة إدارة متجر الكتب</span>
          <span><?= date('Y') ?></span>
        </footer>
      </div>
    </div>
  <?php endif; ?>

  <script src="<?= base_url('assets/js/vendors/bootstrap.bundle.min.js') ?>"></script>
  <script src="<?= admin_asset('js/admin.js') ?>"></script>
</body>

</html>
