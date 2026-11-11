<?php

class AuthController
{
    private User $users;

    public function __construct(PDO $pdo)
    {
        $this->users = new User($pdo);
    }

    public function login(): void
    {
        if (!is_post()) {
            redirect_to('account');
        }
        require_csrf();

        $email = trim((string) post('email'));
        $password = (string) post('password');
        $validator = new Validator(
            ['email' => $email, 'password' => $password],
            ['email' => 'required|email', 'password' => 'required']
        );

        if (!$validator->validate()) {
            flash('error', 'يرجى إدخال بريد إلكتروني صحيح وكلمة المرور.');
            redirect_to('account');
        }

        $user = $this->users->login($email, $password);
        if ($user === null) {
            flash('error', 'البريد الإلكتروني أو كلمة المرور غير صحيحة.');
            redirect_to('account');
        }

        login_user($user);
        flash('success', 'تم تسجيل الدخول بنجاح.');
        redirect(safe_redirect_target(post('redirect'), 'profile'));
    }

    public function register(): void
    {
        if (!is_post()) {
            redirect_to('account');
        }
        require_csrf();

        $name = trim((string) post('name'));
        $email = trim((string) post('email'));
        $password = (string) post('password');
        $passwordConfirmation = (string) post('password_confirmation');
        $address = trim((string) post('address')) ?: null;
        $validator = new Validator(
            [
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'password_confirmation' => $passwordConfirmation,
            ],
            [
                'name' => 'required|min:2|max:100',
                'email' => 'required|email|max:150',
                'password' => 'required|min:8|max:72',
                'password_confirmation' => 'required|same:password',
            ]
        );

        if (!$validator->validate()) {
            flash('error', $validator->message([
                'name' => 'الاسم',
                'email' => 'البريد الإلكتروني',
                'password' => 'كلمة المرور',
                'password_confirmation' => 'تأكيد كلمة المرور',
            ]));
            redirect_to('account');
        }

        if ($this->users->findByEmail($email) !== null) {
            flash('error', 'هذا البريد الإلكتروني مسجل بالفعل.');
            redirect_to('account');
        }

        $userId = $this->users->createUser($name, $email, $password, $address);
        if ($userId === 0) {
            flash('error', 'تعذر إنشاء الحساب. يرجى المحاولة مرة أخرى.');
            redirect_to('account');
        }

        $user = $this->users->getUserById($userId);
        if ($user !== null) {
            login_user($user);
        }

        flash('success', 'تم إنشاء الحساب وتسجيل الدخول بنجاح.');
        redirect(safe_redirect_target(post('redirect'), 'profile'));
    }

    public function logout(): void
    {
        if (!is_post()) {
            redirect_to('home');
        }
        require_csrf();
        logout_user();
        redirect_to('home');
    }

    public function forgotPassword(): void
    {
        if (!is_post()) {
            redirect_to('account');
        }
        require_csrf();

        $email = trim((string) post('email'));
        $validator = new Validator(['email' => $email], ['email' => 'required|email']);
        if (!$validator->validate()) {
            flash('error', 'يرجى إدخال بريد إلكتروني صحيح.');
            redirect_to('account');
        }

        flash('info', 'لإعادة تعيين كلمة المرور، يرجى التواصل مع الدعم عبر صفحة اتصل بنا.');
        redirect_to('contact');
    }
}
