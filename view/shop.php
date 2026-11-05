<?php
require_once __DIR__ . '/../inc/header.php';
?>

<main>
      <div
        class="page-top d-flex justify-content-center align-items-center flex-column text-center"
      >
        <div class="page-top__overlay"></div>
        <div class="position-relative">
          <div class="page-top__title mb-3">
            <h2>المتجر</h2>
          </div>
          <div class="page-top__breadcrumb">
            <a class="text-gray" href="<?= BASE_URL ?>view/index.php">الرئيسية</a> /
            <span class="text-gray">المتجر</span>
          </div>
        </div>
      </div>

      <div class="section-container d-block d-lg-flex gap-5 shop mt-5 pt-5">
        <!-- <div class="shop__filter mb-4"> -->
          <!-- <div class="mb-4">
            <h6 class="shop__filter-title">بتدور علي ايه؟</h6>
            <form action="">
              <div class="filter__search position-relative">
                <input
                  class="w-100 py-1 ps-2"
                  type="text"
                  placeholder="بتدور علي ايه؟"
                />
                <div
                  class="filter__search-icon position-absolute h-100 top-0 end-0 p-2 d-flex justify-content-center align-items-center"
                >
                  <i class="fa-solid fa-magnifying-glass"></i>
                </div>
              </div>
            </form>
          </div> -->
        <div class="shop__products col-12">
          <div class="d-flex justify-content-between align-items-center mb-4">
            <p class="m-0">عرض 1 - 40 من أصل 144 نتيجة</p>
            <form action="">
              <div class="filter__search position-relative">
                <input
                  class="w-100 py-1 ps-2"
                  type="text"
                  placeholder="بتدور علي ايه؟"
                />
                <div
                  class="filter__search-icon position-absolute h-100 top-0 end-0 p-2 d-flex justify-content-center align-items-center"
                >
                  <i class="fa-solid fa-magnifying-glass"></i>
                </div>
              </div>
            </form>
          </div>
          <div class="row products__list">
            <div class="products__item col-6 col-md-4 col-lg-3 mb-5">
              <div class="product__header mb-3">
                <a href="<?= BASE_URL ?>view/single-product.php">
                  <div class="product__img-cont">
                    <img
                      class="product__img w-100 h-100 object-fit-cover"
                      src="<?= BASE_URL ?>assets/images/product-1.webp"
                      data-id="white"
                    />
                  </div>
                </a>
                <div
                  class="product__sale position-absolute top-0 start-0 m-1 px-2 py-1 rounded-1 text-white"
                >
                  وفر 10%
                </div>
                <div
                  class="product__favourite position-absolute top-0 end-0 m-1 rounded-circle d-flex justify-content-center align-items-center bg-white"
                >
                  <i class="fa-regular fa-heart"></i>
                </div>
              </div>
              <div class="product__title text-center">
                <a
                  class="text-black text-decoration-none"
                  href="<?= BASE_URL ?>view/single-product.php"
                >
                  Flutter Apprentice
                </a>
              </div>
              <div class="product__author text-center">Mike Katz</div>
              <div
                class="product__price text-center d-flex gap-2 justify-content-center flex-wrap"
              >
                <span class="product__price product__price--old">
                  550.00 جنيه
                </span>
                <span class="product__price"> 350.00 جنيه </span>
              </div>
            </div>
            <div class="products__item col-6 col-md-4 col-lg-3 mb-5">
              <div class="product__header mb-3">
                <a href="<?= BASE_URL ?>view/single-product.php">
                  <div class="product__img-cont">
                    <img
                      class="product__img w-100 h-100 object-fit-cover"
                      src="<?= BASE_URL ?>assets/images/product-2.webp"
                      data-id="white"
                    />
                  </div>
                </a>
                <div
                  class="product__sale position-absolute top-0 start-0 m-1 px-2 py-1 rounded-1 text-white"
                >
                  وفر 10%
                </div>
                <div
                  class="product__favourite position-absolute top-0 end-0 m-1 rounded-circle d-flex justify-content-center align-items-center bg-white"
                >
                  <i class="fa-regular fa-heart"></i>
                </div>
              </div>
              <div class="product__title text-center">
                <a
                  class="text-black text-decoration-none"
                  href="<?= BASE_URL ?>view/single-product.php"
                >
                  Modern Full-Stack Development
                </a>
              </div>
              <div class="product__author text-center">Frank Zammetti</div>
              <div
                class="product__price text-center d-flex gap-2 justify-content-center flex-wrap"
              >
                <span class="product__price product__price--old">
                  450.00 جنيه
                </span>
                <span class="product__price"> 250.00 جنيه </span>
              </div>
            </div>
            <div class="products__item col-6 col-md-4 col-lg-3 mb-5">
              <div class="product__header mb-3">
                <a href="<?= BASE_URL ?>view/single-product.php">
                  <div class="product__img-cont">
                    <img
                      class="product__img w-100 h-100 object-fit-cover"
                      src="<?= BASE_URL ?>assets/images/product-3.webp"
                      data-id="white"
                    />
                  </div>
                </a>
                <div
                  class="product__sale position-absolute top-0 start-0 m-1 px-2 py-1 rounded-1 text-white"
                >
                  وفر 10%
                </div>
                <div
                  class="product__favourite position-absolute top-0 end-0 m-1 rounded-circle d-flex justify-content-center align-items-center bg-white"
                >
                  <i class="fa-regular fa-heart"></i>
                </div>
              </div>
              <div class="product__title text-center">
                <a
                  class="text-black text-decoration-none"
                  href="<?= BASE_URL ?>view/single-product.php"
                >
                  C# 10 in a Nutshell
                </a>
              </div>
              <div class="product__author text-center">Joseph Albahari</div>
              <div
                class="product__price text-center d-flex gap-2 justify-content-center flex-wrap"
              >
                <span class="product__price product__price--old">
                  650.00 جنيه
                </span>
                <span class="product__price"> 450.00 جنيه </span>
              </div>
            </div>
            <div class="products__item col-6 col-md-4 col-lg-3 mb-5">
              <div class="product__header mb-3">
                <a href="<?= BASE_URL ?>view/single-product.php">
                  <div class="product__img-cont">
                    <img
                      class="product__img w-100 h-100 object-fit-cover"
                      src="<?= BASE_URL ?>assets/images/product-4.webp"
                      data-id="white"
                    />
                  </div>
                </a>
                <div
                  class="product__sale position-absolute top-0 start-0 m-1 px-2 py-1 rounded-1 text-white"
                >
                  وفر 10%
                </div>
                <div
                  class="product__favourite position-absolute top-0 end-0 m-1 rounded-circle d-flex justify-content-center align-items-center bg-white"
                >
                  <i class="fa-regular fa-heart"></i>
                </div>
              </div>
              <div class="product__title text-center">
                <a
                  class="text-black text-decoration-none"
                  href="<?= BASE_URL ?>view/single-product.php"
                >
                  Algorithms عربي
                </a>
              </div>
              <div class="product__author text-center">Aditya Y. Bhargava</div>
              <div
                class="product__price text-center d-flex gap-2 justify-content-center flex-wrap"
              >
                <span class="product__price product__price--old">
                  359.00 جنيه
                </span>
                <span class="product__price"> 249.00 جنيه </span>
              </div>
            </div>
            <div class="products__item col-6 col-md-4 col-lg-3 mb-5">
              <div class="product__header mb-3">
                <a href="<?= BASE_URL ?>view/single-product.php">
                  <div class="product__img-cont">
                    <img
                      class="product__img w-100 h-100 object-fit-cover"
                      src="<?= BASE_URL ?>assets/images/product-5.webp"
                      data-id="white"
                    />
                  </div>
                </a>
                <div
                  class="product__sale position-absolute top-0 start-0 m-1 px-2 py-1 rounded-1 text-white"
                >
                  وفر 10%
                </div>
                <div
                  class="product__favourite position-absolute top-0 end-0 m-1 rounded-circle d-flex justify-content-center align-items-center bg-white"
                >
                  <i class="fa-regular fa-heart"></i>
                </div>
              </div>
              <div class="product__title text-center">
                <a
                  class="text-black text-decoration-none"
                  href="<?= BASE_URL ?>view/single-product.php"
                >
                  Head-First Design Patterns
                </a>
              </div>
              <div class="product__author text-center">
                Eric Freeman & Elisabeth Robson
              </div>
              <div
                class="product__price text-center d-flex gap-2 justify-content-center flex-wrap"
              >
                <span class="product__price product__price--old">
                  550.00 جنيه
                </span>
                <span class="product__price"> 350.00 جنيه </span>
              </div>
            </div>
            <div class="products__item col-6 col-md-4 col-lg-3 mb-5">
              <div class="product__header mb-3">
                <a href="<?= BASE_URL ?>view/single-product.php">
                  <div class="product__img-cont">
                    <img
                      class="product__img w-100 h-100 object-fit-cover"
                      src="<?= BASE_URL ?>assets/images/product-1.webp"
                      data-id="white"
                    />
                  </div>
                </a>
                <div
                  class="product__sale position-absolute top-0 start-0 m-1 px-2 py-1 rounded-1 text-white"
                >
                  وفر 10%
                </div>
                <div
                  class="product__favourite position-absolute top-0 end-0 m-1 rounded-circle d-flex justify-content-center align-items-center bg-white"
                >
                  <i class="fa-regular fa-heart"></i>
                </div>
              </div>
              <div class="product__title text-center">
                <a
                  class="text-black text-decoration-none"
                  href="<?= BASE_URL ?>view/single-product.php"
                >
                  Flutter Apprentice
                </a>
              </div>
              <div class="product__author text-center">Mike Katz</div>
              <div
                class="product__price text-center d-flex gap-2 justify-content-center flex-wrap"
              >
                <span class="product__price product__price--old">
                  550.00 جنيه
                </span>
                <span class="product__price"> 350.00 جنيه </span>
              </div>
            </div>
            <div class="products__item col-6 col-md-4 col-lg-3 mb-5">
              <div class="product__header mb-3">
                <a href="<?= BASE_URL ?>view/single-product.php">
                  <div class="product__img-cont">
                    <img
                      class="product__img w-100 h-100 object-fit-cover"
                      src="<?= BASE_URL ?>assets/images/product-2.webp"
                      data-id="white"
                    />
                  </div>
                </a>
                <div
                  class="product__sale position-absolute top-0 start-0 m-1 px-2 py-1 rounded-1 text-white"
                >
                  وفر 10%
                </div>
                <div
                  class="product__favourite position-absolute top-0 end-0 m-1 rounded-circle d-flex justify-content-center align-items-center bg-white"
                >
                  <i class="fa-regular fa-heart"></i>
                </div>
              </div>
              <div class="product__title text-center">
                <a
                  class="text-black text-decoration-none"
                  href="<?= BASE_URL ?>view/single-product.php"
                >
                  Modern Full-Stack Development
                </a>
              </div>
              <div class="product__author text-center">Frank Zammetti</div>
              <div
                class="product__price text-center d-flex gap-2 justify-content-center flex-wrap"
              >
                <span class="product__price product__price--old">
                  450.00 جنيه
                </span>
                <span class="product__price"> 250.00 جنيه </span>
              </div>
            </div>
            <div class="products__item col-6 col-md-4 col-lg-3 mb-5">
              <div class="product__header mb-3">
                <a href="<?= BASE_URL ?>view/single-product.php">
                  <div class="product__img-cont">
                    <img
                      class="product__img w-100 h-100 object-fit-cover"
                      src="<?= BASE_URL ?>assets/images/product-3.webp"
                      data-id="white"
                    />
                  </div>
                </a>
                <div
                  class="product__sale position-absolute top-0 start-0 m-1 px-2 py-1 rounded-1 text-white"
                >
                  وفر 10%
                </div>
                <div
                  class="product__favourite position-absolute top-0 end-0 m-1 rounded-circle d-flex justify-content-center align-items-center bg-white"
                >
                  <i class="fa-regular fa-heart"></i>
                </div>
              </div>
              <div class="product__title text-center">
                <a
                  class="text-black text-decoration-none"
                  href="<?= BASE_URL ?>view/single-product.php"
                >
                  C# 10 in a Nutshell
                </a>
              </div>
              <div class="product__author text-center">Joseph Albahari</div>
              <div
                class="product__price text-center d-flex gap-2 justify-content-center flex-wrap"
              >
                <span class="product__price product__price--old">
                  650.00 جنيه
                </span>
                <span class="product__price"> 450.00 جنيه </span>
              </div>
            </div>
            <div class="products__item col-6 col-md-4 col-lg-3 mb-5">
              <div class="product__header mb-3">
                <a href="<?= BASE_URL ?>view/single-product.php">
                  <div class="product__img-cont">
                    <img
                      class="product__img w-100 h-100 object-fit-cover"
                      src="<?= BASE_URL ?>assets/images/product-4.webp"
                      data-id="white"
                    />
                  </div>
                </a>
                <div
                  class="product__sale position-absolute top-0 start-0 m-1 px-2 py-1 rounded-1 text-white"
                >
                  وفر 10%
                </div>
                <div
                  class="product__favourite position-absolute top-0 end-0 m-1 rounded-circle d-flex justify-content-center align-items-center bg-white"
                >
                  <i class="fa-regular fa-heart"></i>
                </div>
              </div>
              <div class="product__title text-center">
                <a
                  class="text-black text-decoration-none"
                  href="<?= BASE_URL ?>view/single-product.php"
                >
                  Algorithms عربي
                </a>
              </div>
              <div class="product__author text-center">Aditya Y. Bhargava</div>
              <div
                class="product__price text-center d-flex gap-2 justify-content-center flex-wrap"
              >
                <span class="product__price product__price--old">
                  359.00 جنيه
                </span>
                <span class="product__price"> 249.00 جنيه </span>
              </div>
            </div>
            <div class="products__item col-6 col-md-4 col-lg-3 mb-5">
              <div class="product__header mb-3">
                <a href="<?= BASE_URL ?>view/single-product.php">
                  <div class="product__img-cont">
                    <img
                      class="product__img w-100 h-100 object-fit-cover"
                      src="<?= BASE_URL ?>assets/images/product-5.webp"
                      data-id="white"
                    />
                  </div>
                </a>
                <div
                  class="product__sale position-absolute top-0 start-0 m-1 px-2 py-1 rounded-1 text-white"
                >
                  وفر 10%
                </div>
                <div
                  class="product__favourite position-absolute top-0 end-0 m-1 rounded-circle d-flex justify-content-center align-items-center bg-white"
                >
                  <i class="fa-regular fa-heart"></i>
                </div>
              </div>
              <div class="product__title text-center">
                <a
                  class="text-black text-decoration-none"
                  href="<?= BASE_URL ?>view/single-product.php"
                >
                  Head-First Design Patterns
                </a>
              </div>
              <div class="product__author text-center">
                Eric Freeman & Elisabeth Robson
              </div>
              <div
                class="product__price text-center d-flex gap-2 justify-content-center flex-wrap"
              >
                <span class="product__price product__price--old">
                  550.00 جنيه
                </span>
                <span class="product__price"> 350.00 جنيه </span>
              </div>
            </div>
            <div class="products__item col-6 col-md-4 col-lg-3 mb-5">
              <div class="product__header mb-3">
                <a href="<?= BASE_URL ?>view/single-product.php">
                  <div class="product__img-cont">
                    <img
                      class="product__img w-100 h-100 object-fit-cover"
                      src="<?= BASE_URL ?>assets/images/product-1.webp"
                      data-id="white"
                    />
                  </div>
                </a>
                <div
                  class="product__sale position-absolute top-0 start-0 m-1 px-2 py-1 rounded-1 text-white"
                >
                  وفر 10%
                </div>
                <div
                  class="product__favourite position-absolute top-0 end-0 m-1 rounded-circle d-flex justify-content-center align-items-center bg-white"
                >
                  <i class="fa-regular fa-heart"></i>
                </div>
              </div>
              <div class="product__title text-center">
                <a
                  class="text-black text-decoration-none"
                  href="<?= BASE_URL ?>view/single-product.php"
                >
                  Flutter Apprentice
                </a>
              </div>
              <div class="product__author text-center">Mike Katz</div>
              <div
                class="product__price text-center d-flex gap-2 justify-content-center flex-wrap"
              >
                <span class="product__price product__price--old">
                  550.00 جنيه
                </span>
                <span class="product__price"> 350.00 جنيه </span>
              </div>
            </div>
            <div class="products__item col-6 col-md-4 col-lg-3 mb-5">
              <div class="product__header mb-3">
                <a href="<?= BASE_URL ?>view/single-product.php">
                  <div class="product__img-cont">
                    <img
                      class="product__img w-100 h-100 object-fit-cover"
                      src="<?= BASE_URL ?>assets/images/product-2.webp"
                      data-id="white"
                    />
                  </div>
                </a>
                <div
                  class="product__sale position-absolute top-0 start-0 m-1 px-2 py-1 rounded-1 text-white"
                >
                  وفر 10%
                </div>
                <div
                  class="product__favourite position-absolute top-0 end-0 m-1 rounded-circle d-flex justify-content-center align-items-center bg-white"
                >
                  <i class="fa-regular fa-heart"></i>
                </div>
              </div>
              <div class="product__title text-center">
                <a
                  class="text-black text-decoration-none"
                  href="<?= BASE_URL ?>view/single-product.php"
                >
                  Modern Full-Stack Development
                </a>
              </div>
              <div class="product__author text-center">Frank Zammetti</div>
              <div
                class="product__price text-center d-flex gap-2 justify-content-center flex-wrap"
              >
                <span class="product__price product__price--old">
                  450.00 جنيه
                </span>
                <span class="product__price"> 250.00 جنيه </span>
              </div>
            </div>
            <div class="products__item col-6 col-md-4 col-lg-3 mb-5">
              <div class="product__header mb-3">
                <a href="<?= BASE_URL ?>view/single-product.php">
                  <div class="product__img-cont">
                    <img
                      class="product__img w-100 h-100 object-fit-cover"
                      src="<?= BASE_URL ?>assets/images/product-3.webp"
                      data-id="white"
                    />
                  </div>
                </a>
                <div
                  class="product__sale position-absolute top-0 start-0 m-1 px-2 py-1 rounded-1 text-white"
                >
                  وفر 10%
                </div>
                <div
                  class="product__favourite position-absolute top-0 end-0 m-1 rounded-circle d-flex justify-content-center align-items-center bg-white"
                >
                  <i class="fa-regular fa-heart"></i>
                </div>
              </div>
              <div class="product__title text-center">
                <a
                  class="text-black text-decoration-none"
                  href="<?= BASE_URL ?>view/single-product.php"
                >
                  C# 10 in a Nutshell
                </a>
              </div>
              <div class="product__author text-center">Joseph Albahari</div>
              <div
                class="product__price text-center d-flex gap-2 justify-content-center flex-wrap"
              >
                <span class="product__price product__price--old">
                  650.00 جنيه
                </span>
                <span class="product__price"> 450.00 جنيه </span>
              </div>
            </div>
            <div class="products__item col-6 col-md-4 col-lg-3 mb-5">
              <div class="product__header mb-3">
                <a href="<?= BASE_URL ?>view/single-product.php">
                  <div class="product__img-cont">
                    <img
                      class="product__img w-100 h-100 object-fit-cover"
                      src="<?= BASE_URL ?>assets/images/product-4.webp"
                      data-id="white"
                    />
                  </div>
                </a>
                <div
                  class="product__sale position-absolute top-0 start-0 m-1 px-2 py-1 rounded-1 text-white"
                >
                  وفر 10%
                </div>
                <div
                  class="product__favourite position-absolute top-0 end-0 m-1 rounded-circle d-flex justify-content-center align-items-center bg-white"
                >
                  <i class="fa-regular fa-heart"></i>
                </div>
              </div>
              <div class="product__title text-center">
                <a
                  class="text-black text-decoration-none"
                  href="<?= BASE_URL ?>view/single-product.php"
                >
                  Algorithms عربي
                </a>
              </div>
              <div class="product__author text-center">Aditya Y. Bhargava</div>
              <div
                class="product__price text-center d-flex gap-2 justify-content-center flex-wrap"
              >
                <span class="product__price product__price--old">
                  359.00 جنيه
                </span>
                <span class="product__price"> 249.00 جنيه </span>
              </div>
            </div>
            <div class="products__item col-6 col-md-4 col-lg-3 mb-5">
              <div class="product__header mb-3">
                <a href="<?= BASE_URL ?>view/single-product.php">
                  <div class="product__img-cont">
                    <img
                      class="product__img w-100 h-100 object-fit-cover"
                      src="<?= BASE_URL ?>assets/images/product-5.webp"
                      data-id="white"
                    />
                  </div>
                </a>
                <div
                  class="product__sale position-absolute top-0 start-0 m-1 px-2 py-1 rounded-1 text-white"
                >
                  وفر 10%
                </div>
                <div
                  class="product__favourite position-absolute top-0 end-0 m-1 rounded-circle d-flex justify-content-center align-items-center bg-white"
                >
                  <i class="fa-regular fa-heart"></i>
                </div>
              </div>
              <div class="product__title text-center">
                <a
                  class="text-black text-decoration-none"
                  href="<?= BASE_URL ?>view/single-product.php"
                >
                  Head-First Design Patterns
                </a>
              </div>
              <div class="product__author text-center">
                Eric Freeman & Elisabeth Robson
              </div>
              <div
                class="product__price text-center d-flex gap-2 justify-content-center flex-wrap"
              >
                <span class="product__price product__price--old">
                  550.00 جنيه
                </span>
                <span class="product__price"> 350.00 جنيه </span>
              </div>
            </div>
            <div class="products__item col-6 col-md-4 col-lg-3 mb-5">
              <div class="product__header mb-3">
                <a href="<?= BASE_URL ?>view/single-product.php">
                  <div class="product__img-cont">
                    <img
                      class="product__img w-100 h-100 object-fit-cover"
                      src="<?= BASE_URL ?>assets/images/product-1.webp"
                      data-id="white"
                    />
                  </div>
                </a>
                <div
                  class="product__sale position-absolute top-0 start-0 m-1 px-2 py-1 rounded-1 text-white"
                >
                  وفر 10%
                </div>
                <div
                  class="product__favourite position-absolute top-0 end-0 m-1 rounded-circle d-flex justify-content-center align-items-center bg-white"
                >
                  <i class="fa-regular fa-heart"></i>
                </div>
              </div>
              <div class="product__title text-center">
                <a
                  class="text-black text-decoration-none"
                  href="<?= BASE_URL ?>view/single-product.php"
                >
                  Flutter Apprentice
                </a>
              </div>
              <div class="product__author text-center">Mike Katz</div>
              <div
                class="product__price text-center d-flex gap-2 justify-content-center flex-wrap"
              >
                <span class="product__price product__price--old">
                  550.00 جنيه
                </span>
                <span class="product__price"> 350.00 جنيه </span>
              </div>
            </div>
            <div class="products__item col-6 col-md-4 col-lg-3 mb-5">
              <div class="product__header mb-3">
                <a href="<?= BASE_URL ?>view/single-product.php">
                  <div class="product__img-cont">
                    <img
                      class="product__img w-100 h-100 object-fit-cover"
                      src="<?= BASE_URL ?>assets/images/product-2.webp"
                      data-id="white"
                    />
                  </div>
                </a>
                <div
                  class="product__sale position-absolute top-0 start-0 m-1 px-2 py-1 rounded-1 text-white"
                >
                  وفر 10%
                </div>
                <div
                  class="product__favourite position-absolute top-0 end-0 m-1 rounded-circle d-flex justify-content-center align-items-center bg-white"
                >
                  <i class="fa-regular fa-heart"></i>
                </div>
              </div>
              <div class="product__title text-center">
                <a
                  class="text-black text-decoration-none"
                  href="<?= BASE_URL ?>view/single-product.php"
                >
                  Modern Full-Stack Development
                </a>
              </div>
              <div class="product__author text-center">Frank Zammetti</div>
              <div
                class="product__price text-center d-flex gap-2 justify-content-center flex-wrap"
              >
                <span class="product__price product__price--old">
                  450.00 جنيه
                </span>
                <span class="product__price"> 250.00 جنيه </span>
              </div>
            </div>
            <div class="products__item col-6 col-md-4 col-lg-3 mb-5">
              <div class="product__header mb-3">
                <a href="<?= BASE_URL ?>view/single-product.php">
                  <div class="product__img-cont">
                    <img
                      class="product__img w-100 h-100 object-fit-cover"
                      src="<?= BASE_URL ?>assets/images/product-3.webp"
                      data-id="white"
                    />
                  </div>
                </a>
                <div
                  class="product__sale position-absolute top-0 start-0 m-1 px-2 py-1 rounded-1 text-white"
                >
                  وفر 10%
                </div>
                <div
                  class="product__favourite position-absolute top-0 end-0 m-1 rounded-circle d-flex justify-content-center align-items-center bg-white"
                >
                  <i class="fa-regular fa-heart"></i>
                </div>
              </div>
              <div class="product__title text-center">
                <a
                  class="text-black text-decoration-none"
                  href="<?= BASE_URL ?>view/single-product.php"
                >
                  C# 10 in a Nutshell
                </a>
              </div>
              <div class="product__author text-center">Joseph Albahari</div>
              <div
                class="product__price text-center d-flex gap-2 justify-content-center flex-wrap"
              >
                <span class="product__price product__price--old">
                  650.00 جنيه
                </span>
                <span class="product__price"> 450.00 جنيه </span>
              </div>
            </div>
            <div class="products__item col-6 col-md-4 col-lg-3 mb-5">
              <div class="product__header mb-3">
                <a href="<?= BASE_URL ?>view/single-product.php">
                  <div class="product__img-cont">
                    <img
                      class="product__img w-100 h-100 object-fit-cover"
                      src="<?= BASE_URL ?>assets/images/product-4.webp"
                      data-id="white"
                    />
                  </div>
                </a>
                <div
                  class="product__sale position-absolute top-0 start-0 m-1 px-2 py-1 rounded-1 text-white"
                >
                  وفر 10%
                </div>
                <div
                  class="product__favourite position-absolute top-0 end-0 m-1 rounded-circle d-flex justify-content-center align-items-center bg-white"
                >
                  <i class="fa-regular fa-heart"></i>
                </div>
              </div>
              <div class="product__title text-center">
                <a
                  class="text-black text-decoration-none"
                  href="<?= BASE_URL ?>view/single-product.php"
                >
                  Algorithms عربي
                </a>
              </div>
              <div class="product__author text-center">Aditya Y. Bhargava</div>
              <div
                class="product__price text-center d-flex gap-2 justify-content-center flex-wrap"
              >
                <span class="product__price product__price--old">
                  359.00 جنيه
                </span>
                <span class="product__price"> 249.00 جنيه </span>
              </div>
            </div>
            <div class="products__item col-6 col-md-4 col-lg-3 mb-5">
              <div class="product__header mb-3">
                <a href="<?= BASE_URL ?>view/single-product.php">
                  <div class="product__img-cont">
                    <img
                      class="product__img w-100 h-100 object-fit-cover"
                      src="<?= BASE_URL ?>assets/images/product-5.webp"
                      data-id="white"
                    />
                  </div>
                </a>
                <div
                  class="product__sale position-absolute top-0 start-0 m-1 px-2 py-1 rounded-1 text-white"
                >
                  وفر 10%
                </div>
                <div
                  class="product__favourite position-absolute top-0 end-0 m-1 rounded-circle d-flex justify-content-center align-items-center bg-white"
                >
                  <i class="fa-regular fa-heart"></i>
                </div>
              </div>
              <div class="product__title text-center">
                <a
                  class="text-black text-decoration-none"
                  href="<?= BASE_URL ?>view/single-product.php"
                >
                  Head-First Design Patterns
                </a>
              </div>
              <div class="product__author text-center">
                Eric Freeman & Elisabeth Robson
              </div>
              <div
                class="product__price text-center d-flex gap-2 justify-content-center flex-wrap"
              >
                <span class="product__price product__price--old">
                  550.00 جنيه
                </span>
                <span class="product__price"> 350.00 جنيه </span>
              </div>
            </div>
            <div class="products__item col-6 col-md-4 col-lg-3 mb-5">
              <div class="product__header mb-3">
                <a href="<?= BASE_URL ?>view/single-product.php">
                  <div class="product__img-cont">
                    <img
                      class="product__img w-100 h-100 object-fit-cover"
                      src="<?= BASE_URL ?>assets/images/product-1.webp"
                      data-id="white"
                    />
                  </div>
                </a>
                <div
                  class="product__sale position-absolute top-0 start-0 m-1 px-2 py-1 rounded-1 text-white"
                >
                  وفر 10%
                </div>
                <div
                  class="product__favourite position-absolute top-0 end-0 m-1 rounded-circle d-flex justify-content-center align-items-center bg-white"
                >
                  <i class="fa-regular fa-heart"></i>
                </div>
              </div>
              <div class="product__title text-center">
                <a
                  class="text-black text-decoration-none"
                  href="<?= BASE_URL ?>view/single-product.php"
                >
                  Flutter Apprentice
                </a>
              </div>
              <div class="product__author text-center">Mike Katz</div>
              <div
                class="product__price text-center d-flex gap-2 justify-content-center flex-wrap"
              >
                <span class="product__price product__price--old">
                  550.00 جنيه
                </span>
                <span class="product__price"> 350.00 جنيه </span>
              </div>
            </div>
            <div class="products__item col-6 col-md-4 col-lg-3 mb-5">
              <div class="product__header mb-3">
                <a href="<?= BASE_URL ?>view/single-product.php">
                  <div class="product__img-cont">
                    <img
                      class="product__img w-100 h-100 object-fit-cover"
                      src="<?= BASE_URL ?>assets/images/product-2.webp"
                      data-id="white"
                    />
                  </div>
                </a>
                <div
                  class="product__sale position-absolute top-0 start-0 m-1 px-2 py-1 rounded-1 text-white"
                >
                  وفر 10%
                </div>
                <div
                  class="product__favourite position-absolute top-0 end-0 m-1 rounded-circle d-flex justify-content-center align-items-center bg-white"
                >
                  <i class="fa-regular fa-heart"></i>
                </div>
              </div>
              <div class="product__title text-center">
                <a
                  class="text-black text-decoration-none"
                  href="<?= BASE_URL ?>view/single-product.php"
                >
                  Modern Full-Stack Development
                </a>
              </div>
              <div class="product__author text-center">Frank Zammetti</div>
              <div
                class="product__price text-center d-flex gap-2 justify-content-center flex-wrap"
              >
                <span class="product__price product__price--old">
                  450.00 جنيه
                </span>
                <span class="product__price"> 250.00 جنيه </span>
              </div>
            </div>
            <div class="products__item col-6 col-md-4 col-lg-3 mb-5">
              <div class="product__header mb-3">
                <a href="<?= BASE_URL ?>view/single-product.php">
                  <div class="product__img-cont">
                    <img
                      class="product__img w-100 h-100 object-fit-cover"
                      src="<?= BASE_URL ?>assets/images/product-3.webp"
                      data-id="white"
                    />
                  </div>
                </a>
                <div
                  class="product__sale position-absolute top-0 start-0 m-1 px-2 py-1 rounded-1 text-white"
                >
                  وفر 10%
                </div>
                <div
                  class="product__favourite position-absolute top-0 end-0 m-1 rounded-circle d-flex justify-content-center align-items-center bg-white"
                >
                  <i class="fa-regular fa-heart"></i>
                </div>
              </div>
              <div class="product__title text-center">
                <a
                  class="text-black text-decoration-none"
                  href="<?= BASE_URL ?>view/single-product.php"
                >
                  C# 10 in a Nutshell
                </a>
              </div>
              <div class="product__author text-center">Joseph Albahari</div>
              <div
                class="product__price text-center d-flex gap-2 justify-content-center flex-wrap"
              >
                <span class="product__price product__price--old">
                  650.00 جنيه
                </span>
                <span class="product__price"> 450.00 جنيه </span>
              </div>
            </div>
            <div class="products__item col-6 col-md-4 col-lg-3 mb-5">
              <div class="product__header mb-3">
                <a href="<?= BASE_URL ?>view/single-product.php">
                  <div class="product__img-cont">
                    <img
                      class="product__img w-100 h-100 object-fit-cover"
                      src="<?= BASE_URL ?>assets/images/product-4.webp"
                      data-id="white"
                    />
                  </div>
                </a>
                <div
                  class="product__sale position-absolute top-0 start-0 m-1 px-2 py-1 rounded-1 text-white"
                >
                  وفر 10%
                </div>
                <div
                  class="product__favourite position-absolute top-0 end-0 m-1 rounded-circle d-flex justify-content-center align-items-center bg-white"
                >
                  <i class="fa-regular fa-heart"></i>
                </div>
              </div>
              <div class="product__title text-center">
                <a
                  class="text-black text-decoration-none"
                  href="<?= BASE_URL ?>view/single-product.php"
                >
                  Algorithms عربي
                </a>
              </div>
              <div class="product__author text-center">Aditya Y. Bhargava</div>
              <div
                class="product__price text-center d-flex gap-2 justify-content-center flex-wrap"
              >
                <span class="product__price product__price--old">
                  359.00 جنيه
                </span>
                <span class="product__price"> 249.00 جنيه </span>
              </div>
            </div>
          </div>

          <div
            class="products__pagination mb-5 d-flex justify-content-center gap-2"
          >
            <span class="pagination__btn rounded-1 pagination__btn--next"
              ><i class="fa-solid fa-arrow-right-long"></i
            ></span>
            <span class="pagination__btn rounded-1 active">1</span>
            <span class="pagination__btn rounded-1">2</span>
            <span class="pagination__btn rounded-1">3</span>
            <span class="pagination__btn rounded-1">4</span>
            <span class="pagination__btn rounded-1 pagination__btn--prev"
              ><i class="fa-solid fa-arrow-left-long"></i
            ></span>
          </div>
        </div>
      </div>
    </main>

<?php
require_once __DIR__ . '/../inc/footer.php';
?>


    <script src="<?= BASE_URL ?>assets/js/vendors/all.min.js"></script>
    <script src="<?= BASE_URL ?>assets/js/vendors/bootstrap.bundle.min.js"></script>
    <script src="<?= BASE_URL ?>assets/js/vendors/jquery-3.7.0.js"></script>
    <script src="<?= BASE_URL ?>assets/js/vendors/owl.carousel.min.js"></script>
    <script src="<?= BASE_URL ?>assets/js/shop.js"></script>
    <script src="<?= BASE_URL ?>assets/js/app.js"></script>
  </body>
</html>
