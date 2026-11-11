<?php
if (!defined('APP_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

$productId = (int) ($book['id'] ?? 0);
$productName = $book['book_name'] ?? ($book['name'] ?? '');
$productStock = (int) ($book['stock'] ?? 0);
$productUrl = url('product', ['id' => $productId]);
$columnClass = $columnClass ?? '';
$favourite = false;
if (is_logged_in()) {
  $user = auth_user();
  $favourite = $user !== null
      && (new Favourite(db()))->isFavourite((int) $user['id'], $productId);
}
?>
<div class="products__item <?= e($columnClass) ?>">
  <div class="product__header mb-3">
    <a href="<?= e($productUrl) ?>">
      <div class="product__img-cont">
        <img class="product__img w-100 h-100 object-fit-cover"
          src="<?= e(Book::imageUrl($book['image'] ?? '', $productId)) ?>"
          alt="<?= e($productName) ?>">
      </div>
    </a>
    <div class="product__sale position-absolute top-0 start-0 m-1 px-2 py-1 rounded-1 text-white <?= $productStock > 0 ? '' : 'bg-secondary' ?>">
      <?= Book::stockLabel($productStock) ?>
    </div>
    <?php if (is_logged_in()): ?>
      <form action="<?= base_url('index.php?action=favourite-toggle') ?>" method="post"
        class="product__favourite position-absolute top-0 end-0 m-1 rounded-circle d-flex justify-content-center align-items-center bg-white">
        <?= csrf_field() ?>
        <input type="hidden" name="book_id" value="<?= $productId ?>">
        <button type="submit" class="border-0 bg-transparent p-0" aria-label="المفضلة">
          <i class="<?= $favourite ? 'fa-solid' : 'fa-regular' ?> fa-heart"></i>
        </button>
      </form>
    <?php else: ?>
      <a href="<?= url('account') ?>"
        class="product__favourite position-absolute top-0 end-0 m-1 rounded-circle d-flex justify-content-center align-items-center bg-white"
        aria-label="المفضلة">
        <i class="fa-regular fa-heart"></i>
      </a>
    <?php endif; ?>
  </div>
  <div class="product__title text-center">
    <a class="text-black text-decoration-none" href="<?= e($productUrl) ?>">
      <?= e($productName) ?>
    </a>
  </div>
  <div class="product__author text-center">
    <?= e($book['author_name'] ?? '') ?>
  </div>
  <div class="product__price text-center d-flex gap-2 justify-content-center flex-wrap">
    <span class="product__price">
      <?= Book::formatPrice($book['price'] ?? 0) ?>
    </span>
  </div>
</div>
