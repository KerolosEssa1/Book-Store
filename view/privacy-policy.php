<?php
require_once __DIR__ . '/../inc/header.php';
?>

<main>
      <section
        class="page-top d-flex justify-content-center align-items-center flex-column text-center"
      >
        <div class="page-top__overlay"></div>
        <div class="position-relative">
          <div class="page-top__title mb-3">
            <h2>سياسة الخصوصية</h2>
          </div>
          <div class="page-top__breadcrumb">
            <a class="text-gray" href="<?= BASE_URL ?>view/index.php">الرئيسية</a> /
            <span class="text-gray">سياسة الخصوصية</span>
          </div>
        </div>
      </section>

      <section class="section-container page-full py-5"></section>
    </main>

<?php
require_once __DIR__ . '/../inc/footer.php';
?>


    <script src="<?= BASE_URL ?>assets/js/vendors/all.min.js"></script>
    <script src="<?= BASE_URL ?>assets/js/vendors/bootstrap.bundle.min.js"></script>
    <script src="<?= BASE_URL ?>assets/js/vendors/jquery-3.7.0.js"></script>
    <script src="<?= BASE_URL ?>assets/js/vendors/splide.min.js"></script>
    <script src="<?= BASE_URL ?>assets/js/app.js"></script>
  </body>
</html>
