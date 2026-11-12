<?php

define('ADMIN_ROOT', __DIR__);
define('APP_ROOT', dirname(__DIR__));
define('ADMIN_ROUTER', true);

require_once APP_ROOT . '/config/app.php';

if (session_status() === PHP_SESSION_NONE) {
    $adminSecureCookie = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? null) === '443');

    session_name('BOOK_ADMIN_SESSION');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => rtrim(BASE_URL, '/') . '/admin/',
        'httponly' => true,
        'secure' => $adminSecureCookie,
        'samesite' => 'Lax',
    ]);
    session_start();
}

require_once ADMIN_ROOT . '/config/database.php';
require_once APP_ROOT . '/helpers/functions.php';

spl_autoload_register(function (string $class): void {
    $candidates = [
        APP_ROOT . '/classes/' . $class . '.php',
        APP_ROOT . '/classes/' . strtolower($class) . '.php',
        ADMIN_ROOT . '/controller/' . $class . '.php',
    ];

    foreach ($candidates as $file) {
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

require_once ADMIN_ROOT . '/helpers/functions.php';

$GLOBALS['db'] = $db;

if (empty($_SESSION['admin_csrf_token'])) {
    $_SESSION['admin_csrf_token'] = bin2hex(random_bytes(32));
}

require_once ADMIN_ROOT . '/router.php';
