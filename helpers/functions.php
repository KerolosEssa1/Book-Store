<?php

/**
 * Shared helper functions used by the pages and controllers.
 */

function db(): PDO
{
    return $GLOBALS['db'];
}

function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function base_url(string $path = ''): string
{
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}

function url(string $page = 'home', array $params = []): string
{
    $query = array_merge(['page' => $page], $params);

    return base_url('index.php?' . http_build_query($query));
}

function redirect(string $location): void
{
    header('Location: ' . $location);
    exit;
}

function redirect_to(string $page = 'home', array $params = []): void
{
    redirect(url($page, $params));
}

function redirect_back(string $fallbackPage = 'home'): void
{
    $referer = $_SERVER['HTTP_REFERER'] ?? '';
    $host = $_SERVER['HTTP_HOST'] ?? '';

    if ($referer !== '') {
        $parts = parse_url($referer);

        if (!empty($parts['path']) && (empty($parts['host']) || $parts['host'] === $host)) {
            $target = $parts['path'];
            if (!empty($parts['query'])) {
                $target .= '?' . $parts['query'];
            }
            redirect($target);
        }
    }

    redirect_to($fallbackPage);
}

function current_page(): string
{
    if (!empty($GLOBALS['currentPage'])) {
        return (string) $GLOBALS['currentPage'];
    }

    return basename($_SERVER['SCRIPT_NAME'] ?? 'index.php', '.php');
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function post(string $key, $default = '')
{
    return $_POST[$key] ?? $default;
}

function query(string $key, $default = '')
{
    return $_GET[$key] ?? $default;
}

function flash(string $key, ?string $message = null)
{
    if ($message === null) {
        $value = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);

        return $value;
    }

    $_SESSION['flash'][$key] = $message;

    return null;
}

function flash_messages(): void
{
    $types = [
        'success' => 'success',
        'error' => 'danger',
        'warning' => 'warning',
        'info' => 'info',
    ];

    foreach ($types as $key => $class) {
        $message = flash($key);
        if ($message !== null && $message !== '') {
            echo '<div class="alert alert-' . $class . ' alert-dismissible fade show text-end" role="alert">'
                . e($message)
                . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button>'
                . '</div>';
        }
    }
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(?string $token = null): bool
{
    $token = $token ?? (string) post('csrf_token', '');

    return $token !== '' && hash_equals(csrf_token(), $token);
}

function require_csrf(): void
{
    if (!is_post() || !verify_csrf()) {
        flash('error', 'انتهت صلاحية الطلب. يرجى المحاولة مرة أخرى.');
        redirect_back();
    }
}

function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

function auth_user(): ?array
{
    if (!is_logged_in()) {
        return null;
    }

    $userId = (int) $_SESSION['user_id'];
    $sessionUser = $_SESSION['user'] ?? null;

    if (!is_array($sessionUser) || (int) ($sessionUser['id'] ?? 0) !== $userId) {
        $userModel = new User(db());
        $user = $userModel->getUserById($userId);

        if ($user === null) {
            logout_user();
            return null;
        }

        $_SESSION['user'] = $user;
    }

    return $_SESSION['user'];
}

function is_admin(): bool
{
    $user = auth_user();

    return $user !== null && ($user['role'] ?? '') === 'admin';
}

function login_user(array $user): void
{
    unset($user['password']);
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['user'] = $user;
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function logout_user(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}

function require_login(): void
{
    if (is_logged_in()) {
        return;
    }

    flash('error', 'يجب تسجيل الدخول أولاً للمتابعة.');
    redirect(url('account', ['redirect' => $_SERVER['REQUEST_URI'] ?? url('home')]));
}

function require_admin(): void
{
    require_login();

    if (!is_admin()) {
        flash('error', 'لا تملك صلاحية الوصول إلى هذه الصفحة.');
        redirect_to('home');
    }
}

function safe_redirect_target($target, string $fallbackPage = 'home'): string
{
    $target = trim((string) $target);

    if ($target !== '' && strpos($target, BASE_URL) === 0 && strpos($target, '//') !== 0) {
        return $target;
    }

    return url($fallbackPage);
}

function format_date($date): string
{
    $timestamp = strtotime((string) $date);

    return $timestamp ? date('Y/m/d', $timestamp) : '';
}

function render_product_card(array $book, string $columnClass = ''): void
{
    $columnClass = $columnClass;
    include APP_ROOT . '/inc/product-card.php';
}

function render_pagination(int $currentPage, int $totalPages, array $params = [], string $page = 'shop'): void
{
    if ($totalPages <= 1) {
        return;
    }

    $currentPage = max(1, min($currentPage, $totalPages));
    $start = max(1, $currentPage - 2);
    $end = min($totalPages, $currentPage + 2);

    echo '<nav aria-label="ترقيم الصفحات"><ul class="pagination justify-content-center gap-2 mt-5">';

    $previousParams = $params;
    $previousParams['page_number'] = max(1, $currentPage - 1);
    echo '<li class="page-item ' . ($currentPage <= 1 ? 'disabled' : '') . '">';
    echo '<a class="pagination__btn page-link" href="' . e(url($page, $previousParams)) . '">السابق</a>';
    echo '</li>';

    if ($start > 1) {
        $firstParams = $params;
        $firstParams['page_number'] = 1;
        echo '<li class="page-item"><a class="pagination__btn page-link" href="' . e(url($page, $firstParams)) . '">1</a></li>';
        if ($start > 2) {
            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
    }

    for ($number = $start; $number <= $end; $number++) {
        $numberParams = $params;
        $numberParams['page_number'] = $number;
        $active = $number === $currentPage ? 'active' : '';
        echo '<li class="page-item ' . $active . '">';
        echo '<a class="pagination__btn page-link" href="' . e(url($page, $numberParams)) . '">' . $number . '</a>';
        echo '</li>';
    }

    if ($end < $totalPages) {
        if ($end < $totalPages - 1) {
            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
        $lastParams = $params;
        $lastParams['page_number'] = $totalPages;
        echo '<li class="page-item"><a class="pagination__btn page-link" href="' . e(url($page, $lastParams)) . '">' . $totalPages . '</a></li>';
    }

    $nextParams = $params;
    $nextParams['page_number'] = min($totalPages, $currentPage + 1);
    echo '<li class="page-item ' . ($currentPage >= $totalPages ? 'disabled' : '') . '">';
    echo '<a class="pagination__btn page-link" href="' . e(url($page, $nextParams)) . '">التالي</a>';
    echo '</li>';

    echo '</ul></nav>';
}
