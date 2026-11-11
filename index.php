<?php

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

define('APP_ROOT', __DIR__);
define('APP_ROUTER', true);

require_once APP_ROOT . '/config/app.php';
require_once APP_ROOT . '/config/database.php';

spl_autoload_register(function (string $class): void {
    $candidates = [
        APP_ROOT . '/classes/' . $class . '.php',
        APP_ROOT . '/classes/' . strtolower($class) . '.php',
        APP_ROOT . '/controller/' . $class . '.php',
    ];

    foreach ($candidates as $file) {
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

require_once APP_ROOT . '/helpers/functions.php';

$GLOBALS['db'] = $db;

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$action = $_GET['action'] ?? $_POST['action'] ?? null;
if ($action === null && is_post() && ($_GET['page'] ?? '') === 'track-order') {
    $action = 'order-track';
}

if ($action !== null) {
    $action = is_array($action) ? '' : (string) $action;

    $actions = [
        'login' => ['AuthController', 'login'],
        'register' => ['AuthController', 'register'],
        'logout' => ['AuthController', 'logout'],
        'forgot-password' => ['AuthController', 'forgotPassword'],
        'profile-update' => ['ProfileController', 'updateProfile'],
        'password-update' => ['ProfileController', 'updatePassword'],
        'cart-add' => ['CartController', 'add'],
        'cart-update' => ['CartController', 'update'],
        'cart-remove' => ['CartController', 'remove'],
        'cart-clear' => ['CartController', 'clear'],
        'checkout-place' => ['OrderController', 'checkout'],
        'order-track' => ['OrderController', 'track'],
        'favourite-toggle' => ['FavouriteController', 'toggle'],
        'contact-send' => ['ContactController', 'send'],
        'newsletter-subscribe' => ['ContactController', 'subscribeNewsletter'],
        'admin-save-book' => ['AdminController', 'saveBook'],
        'admin-delete-book' => ['AdminController', 'deleteBook'],
        'admin-save-author' => ['AdminController', 'saveAuthor'],
        'admin-delete-author' => ['AdminController', 'deleteAuthor'],
        'admin-save-category' => ['AdminController', 'saveCategory'],
        'admin-delete-category' => ['AdminController', 'deleteCategory'],
        'admin-save-language' => ['AdminController', 'saveLanguage'],
        'admin-delete-language' => ['AdminController', 'deleteLanguage'],
        'admin-update-order' => ['AdminController', 'updateOrder'],
        'admin-update-role' => ['AdminController', 'updateRole'],
        'admin-delete-user' => ['AdminController', 'deleteUser'],
    ];

    if (!isset($actions[$action])) {
        flash('error', 'الإجراء المطلوب غير معروف.');
        redirect_to('home');
    }

    [$controllerClass, $method] = $actions[$action];
    (new $controllerClass($db))->$method();
    exit;
}

$aliases = [
    'single-product' => 'product',
    'account_details' => 'account-details',
    'order-recieved' => 'order-received',
];

$routes = [
    'home' => 'view/index.php',
    'shop' => 'view/shop.php',
    'product' => 'view/single-product.php',
    'account' => 'view/account.php',
    'profile' => 'view/profile.php',
    'account-details' => 'view/account_details.php',
    'orders' => 'view/orders.php',
    'order-details' => 'view/order-details.php',
    'order-received' => 'view/order-recieved.php',
    'checkout' => 'view/checkout.php',
    'favourites' => 'view/favourites.php',
    'contact' => 'view/contact.php',
    'about' => 'view/about.php',
    'branches' => 'view/branches.php',
    'privacy-policy' => 'view/privacy-policy.php',
    'refund-policy' => 'view/refund-policy.php',
    'track-order' => 'view/track-order.php',
];

$page = (string) ($_GET['page'] ?? 'home');
$page = $aliases[$page] ?? $page;

if (!isset($routes[$page])) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

$file = __DIR__ . '/' . $routes[$page];

if (!is_file($file)) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

$GLOBALS['currentPage'] = $page;

require $file;
