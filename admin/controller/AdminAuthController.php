<?php

if (!defined('ADMIN_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

class AdminAuthController
{
    private User $users;

    public function __construct(PDO $pdo)
    {
        $this->users = new User($pdo);
    }

    public function login(): void
    {
        if (!is_post()) {
            admin_redirect('login');
        }

        admin_require_csrf('login');

        $email = trim((string) post('email'));
        $password = (string) post('password');
        $validator = new Validator(
            ['email' => $email, 'password' => $password],
            ['email' => 'required|email|max:150', 'password' => 'required']
        );

        if (!$validator->validate()) {
            flash('error', 'يرجى إدخال بريد إلكتروني صحيح وكلمة المرور.');
            admin_redirect('login');
        }

        $user = $this->users->login($email, $password);
        if ($user === null || ($user['role'] ?? '') !== 'admin') {
            flash('error', 'بيانات الدخول غير صحيحة أو لا تملك صلاحية الدخول إلى لوحة الإدارة.');
            admin_redirect('login');
        }

        admin_login_user($user);
        flash('success', 'تم تسجيل الدخول إلى لوحة الإدارة بنجاح.');
        admin_redirect('dashboard');
    }

    public function logout(): void
    {
        if (!is_post()) {
            admin_redirect(admin_is_logged_in() ? 'dashboard' : 'login');
        }

        admin_require_login();
        admin_require_csrf('dashboard');
        admin_logout_user();
        admin_redirect('login');
    }
}
