
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';

$page = $_GET['page'] ?? 'home';

if ($page === 'home') {
    require __DIR__ . '/view/index.php';
} elseif ($page === 'about') {
    require __DIR__ . '/view/about.php';
} elseif ($page === 'account') {
    require __DIR__ . '/view/account.php';
} elseif ($page === 'account_details') {
    require __DIR__ . '/view/account_details.php';
} elseif ($page === 'branches') {
    require __DIR__ . '/view/branches.php';
} elseif ($page === 'checkout') {
    require __DIR__ . '/view/checkout.php';
} elseif ($page === 'contact') {
    require __DIR__ . '/view/contact.php';
} elseif ($page === 'favourites') {
    require __DIR__ . '/view/favourites.php';
} elseif ($page === 'order-details') {
    require __DIR__ . '/view/order-details.php';
} elseif ($page === 'order-recieved') {
    require __DIR__ . '/view/order-recieved.php';
} elseif ($page === 'orders') {
    require __DIR__ . '/view/orders.php';
} elseif ($page === 'privacy-policy') {
    require __DIR__ . '/view/privacy-policy.php';
} elseif ($page === 'profile') {
    require __DIR__ . '/view/profile.php';
} elseif ($page === 'refund-policy') {
    require __DIR__ . '/view/refund-policy.php';
} elseif ($page === 'shop') {
    require __DIR__ . '/view/shop.php';
} elseif ($page === 'single-product') {
    require __DIR__ . '/view/single-product.php';
} elseif ($page === 'track-order') {
    require __DIR__ . '/view/track-order.php';
} elseif ($page === 'tast') {
    require __DIR__ . '/tast.php';
} else {
    http_response_code(404);
    echo '404 - Page Not Found';
}
