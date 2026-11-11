<?php

class ContactController
{
    public function __construct(private PDO $pdo) {}

    public function send(): void
    {
        if (!is_post()) {
            redirect_to('contact');
        }
        require_csrf();

        $name = trim((string) post('name'));
        $phone = trim((string) post('phone'));
        $email = trim((string) post('email'));
        $reason = trim((string) post('reason'));
        $message = trim((string) post('message'));
        $validator = new Validator(
            [
                'name' => $name,
                'phone' => $phone,
                'email' => $email,
                'reason' => $reason,
                'message' => $message,
            ],
            [
                'name' => 'required|min:2|max:100',
                'phone' => 'required|min:7|max:30',
                'email' => 'required|email|max:150',
                'reason' => 'required|max:100',
                'message' => 'required|min:10|max:2000',
            ]
        );

        if (!$validator->validate()) {
            flash('error', $validator->message([
                'name' => 'الاسم',
                'phone' => 'رقم الهاتف',
                'email' => 'البريد الإلكتروني',
                'reason' => 'سبب التواصل',
                'message' => 'الرسالة',
            ]));
            redirect_to('contact');
        }

        (new Contact($this->pdo))->create($name, $phone, $email, $reason, $message);
        flash('success', 'تم استلام رسالتك. سنتواصل معك في أقرب وقت.');
        redirect_to('contact');
    }

    public function subscribeNewsletter(): void
    {
        require_csrf();

        $email = trim((string) post('email'));
        $validator = new Validator(['email' => $email], ['email' => 'required|email|max:150']);
        if (!$validator->validate()) {
            flash('error', 'يرجى إدخال بريد إلكتروني صحيح.');
            redirect_back('home');
        }

        $subscribed = (new Newsletter($this->pdo))->subscribe($email);
        flash('success', $subscribed ? 'تم الاشتراك في النشرة البريدية.' : 'هذا البريد مشترك بالفعل.');
        redirect_back('home');
    }
}
