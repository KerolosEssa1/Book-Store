<?php

if (!defined('ADMIN_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

function admin_url(string $page = 'dashboard', array $params = []): string
{
    $query = array_merge(['page' => $page], $params);

    return base_url('admin/index.php?' . http_build_query($query));
}

function admin_base_url(string $path = ''): string
{
    return base_url('admin/' . ltrim($path, '/'));
}

function admin_asset(string $path): string
{
    return admin_base_url('assets/' . ltrim($path, '/'));
}

function admin_redirect(string $page = 'dashboard', array $params = []): void
{
    redirect(admin_url($page, $params));
}

function admin_redirect_back(string $fallbackPage = 'dashboard'): void
{
    $referer = $_SERVER['HTTP_REFERER'] ?? '';
    $host = $_SERVER['HTTP_HOST'] ?? '';
    $adminPath = rtrim(BASE_URL, '/') . '/admin/';

    if ($referer !== '') {
        $parts = parse_url($referer);

        if (!empty($parts['path']) && (empty($parts['host']) || $parts['host'] === $host)
            && strpos($parts['path'], $adminPath) === 0) {
            $target = $parts['path'];
            if (!empty($parts['query'])) {
                $target .= '?' . $parts['query'];
            }
            redirect($target);
        }
    }

    admin_redirect($fallbackPage);
}

function admin_auth(): ?array
{
    if (empty($_SESSION['admin_user_id'])) {
        return null;
    }

    $userId = (int) $_SESSION['admin_user_id'];
    $user = (new User(db()))->getUserById($userId);

    if ($user === null || ($user['role'] ?? '') !== 'admin') {
        unset($_SESSION['admin_user_id'], $_SESSION['admin_user']);

        return null;
    }

    $_SESSION['admin_user'] = $user;

    return $user;
}

function admin_is_logged_in(): bool
{
    return admin_auth() !== null;
}

function admin_require_login(): void
{
    if (admin_is_logged_in()) {
        return;
    }

    flash('error', 'يجب تسجيل الدخول إلى لوحة الإدارة أولاً.');
    admin_redirect('login');
}

function admin_csrf_token(): string
{
    if (empty($_SESSION['admin_csrf_token'])) {
        $_SESSION['admin_csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['admin_csrf_token'];
}

function admin_csrf_field(): string
{
    return '<input type="hidden" name="admin_csrf_token" value="' . e(admin_csrf_token()) . '">';
}

function admin_verify_csrf(?string $token = null): bool
{
    $token = $token ?? (string) post('admin_csrf_token', '');

    return $token !== '' && hash_equals(admin_csrf_token(), $token);
}

function admin_require_csrf(string $fallbackPage = 'login'): void
{
    if (!is_post() || !admin_verify_csrf()) {
        flash('error', 'انتهت صلاحية الطلب. يرجى المحاولة مرة أخرى.');
        admin_redirect_back($fallbackPage);
    }
}

function admin_login_user(array $user): void
{
    unset($user['password']);
    session_regenerate_id(true);
    $_SESSION['admin_user_id'] = (int) $user['id'];
    $_SESSION['admin_user'] = $user;
    $_SESSION['admin_csrf_token'] = bin2hex(random_bytes(32));
}

function admin_logout_user(): void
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
