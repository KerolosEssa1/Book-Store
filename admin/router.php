<?php

if (!defined('ADMIN_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

$page = (string) ($_GET['page'] ?? 'dashboard');
$action = $_GET['action'] ?? $_POST['action'] ?? null;

if ($action !== null) {
    $action = is_array($action) ? '' : (string) $action;

    $actions = [
        'login' => ['AdminAuthController', 'login'],
        'logout' => ['AdminAuthController', 'logout'],
        'save-book' => ['AdminController', 'saveBook'],
        'delete-book' => ['AdminController', 'deleteBook'],
        'save-author' => ['AdminController', 'saveAuthor'],
        'delete-author' => ['AdminController', 'deleteAuthor'],
        'save-category' => ['AdminController', 'saveCategory'],
        'delete-category' => ['AdminController', 'deleteCategory'],
        'save-language' => ['AdminController', 'saveLanguage'],
        'delete-language' => ['AdminController', 'deleteLanguage'],
        'update-order' => ['AdminController', 'updateOrder'],
        'update-role' => ['AdminController', 'updateRole'],
        'delete-user' => ['AdminController', 'deleteUser'],
    ];

    if (!isset($actions[$action])) {
        flash('error', 'الإجراء المطلوب غير معروف.');
        admin_redirect(admin_is_logged_in() ? 'dashboard' : 'login');
    }

    if ($action !== 'login') {
        admin_require_login();
    }

    [$controllerClass, $method] = $actions[$action];
    (new $controllerClass($db))->$method();
    exit;
}

if ($page === 'login') {
    if (admin_is_logged_in()) {
        admin_redirect('dashboard');
    }

    require ADMIN_ROOT . '/view/login.php';
    exit;
}

admin_require_login();

$routes = [
    'dashboard' => 'dashboard.php',
    'books' => 'books/index.php',
    'book-form' => 'books/form.php',
    'authors' => 'authors/index.php',
    'categories' => 'categories/index.php',
    'languages' => 'languages/index.php',
    'orders' => 'orders/index.php',
    'order-details' => 'orders/show.php',
    'users' => 'users/index.php',
];

$GLOBALS['adminPage'] = $page;

if (!isset($routes[$page])) {
    http_response_code(404);
    require ADMIN_ROOT . '/view/404.php';
    exit;
}

$file = ADMIN_ROOT . '/view/' . $routes[$page];

if (!is_file($file)) {
    http_response_code(404);
    require ADMIN_ROOT . '/view/404.php';
    exit;
}

require $file;
