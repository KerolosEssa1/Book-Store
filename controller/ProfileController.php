<?php

class ProfileController
{
    private User $users;

    public function __construct(PDO $pdo)
    {
        $this->users = new User($pdo);
    }

    public function updateProfile(): void
    {
        require_login();
        require_csrf();

        $currentUser = auth_user() ?? [];
        $userId = (int) ($currentUser['id'] ?? 0);
        $firstName = trim((string) post('first_name'));
        $lastName = trim((string) post('last_name'));
        $name = trim((string) post('name'));
        if ($name === '') {
            $name = trim($firstName . ' ' . $lastName);
        }
        $email = trim((string) post('email'));
        $address = trim((string) post('address', $currentUser['address'] ?? '')) ?: null;
        $validator = new Validator(
            ['name' => $name, 'email' => $email],
            ['name' => 'required|min:2|max:100', 'email' => 'required|email|max:150']
        );

        if (!$validator->validate()) {
            flash('error', $validator->message([
                'name' => 'الاسم',
                'email' => 'البريد الإلكتروني',
            ]));
            redirect_to('account-details');
        }

        $existingUser = $this->users->findByEmail($email);
        if ($existingUser !== null && (int) $existingUser['id'] !== $userId) {
            flash('error', 'هذا البريد الإلكتروني مستخدم بحساب آخر.');
            redirect_to('account-details');
        }

        if (!$this->users->updateProfile($userId, $name, $email, $address)) {
            flash('error', 'تعذر تحديث بيانات الحساب.');
            redirect_to('account-details');
        }

        $refreshedUser = $this->users->getUserById($userId);
        if ($refreshedUser !== null) {
            $_SESSION['user'] = $refreshedUser;
        }

        flash('success', 'تم تحديث بيانات الحساب بنجاح.');
        redirect_to('account-details');
    }

    public function updatePassword(): void
    {
        require_login();
        require_csrf();

        $currentUser = auth_user() ?? [];
        $userId = (int) ($currentUser['id'] ?? 0);
        $currentPassword = (string) post('current_password');
        $newPassword = (string) post('new_password');
        $passwordConfirmation = (string) post('password_confirmation');
        $validator = new Validator(
            [
                'current_password' => $currentPassword,
                'new_password' => $newPassword,
                'password_confirmation' => $passwordConfirmation,
            ],
            [
                'current_password' => 'required',
                'new_password' => 'required|min:8|max:72',
                'password_confirmation' => 'required|same:new_password',
            ]
        );

        if (!$validator->validate()) {
            flash('error', $validator->message([
                'current_password' => 'كلمة المرور الحالية',
                'new_password' => 'كلمة المرور الجديدة',
                'password_confirmation' => 'تأكيد كلمة المرور',
            ]));
            redirect_to('account-details');
        }

        if (!$this->users->checkPassword($userId, $currentPassword)) {
            flash('error', 'كلمة المرور الحالية غير صحيحة.');
            redirect_to('account-details');
        }

        if (!$this->users->updatePassword($userId, $newPassword)) {
            flash('error', 'تعذر تحديث كلمة المرور.');
            redirect_to('account-details');
        }

        flash('success', 'تم تحديث كلمة المرور بنجاح.');
        redirect_to('account-details');
    }
}
