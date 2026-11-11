<?php

class OrderController
{
    private PDO $pdo;
    private Order $orders;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->orders = new Order($pdo);
    }

    public function checkout(): void
    {
        require_login();
        require_csrf();

        $currentUser = auth_user() ?? [];
        $cart = new Cart($this->pdo);
        $items = $cart->items();
        if (empty($items)) {
            flash('error', 'السلة فارغة. أضف كتباً قبل إتمام الطلب.');
            redirect_to('shop');
        }

        $firstName = trim((string) post('first_name'));
        $lastName = trim((string) post('last_name'));
        $city = trim((string) post('city'));
        $address = trim((string) post('address'));
        $phone = trim((string) post('phone'));
        $email = trim((string) post('email'));
        $notes = trim((string) post('notes')) ?: null;
        $validator = new Validator(
            [
                'first_name' => $firstName,
                'last_name' => $lastName,
                'city' => $city,
                'address' => $address,
                'phone' => $phone,
                'email' => $email,
            ],
            [
                'first_name' => 'required|min:2|max:50',
                'last_name' => 'required|min:2|max:50',
                'city' => 'required|max:100',
                'address' => 'required|min:10|max:255',
                'phone' => 'required|min:7|max:30',
                'email' => 'required|email|max:150',
            ]
        );

        if (!$validator->validate()) {
            flash('error', $validator->message([
                'first_name' => 'الاسم الأول',
                'last_name' => 'اسم العائلة',
                'city' => 'المحافظة',
                'address' => 'العنوان',
                'phone' => 'رقم الهاتف',
                'email' => 'البريد الإلكتروني',
            ]));
            redirect_to('checkout');
        }

        $paymentMethod = (string) post('payment_method', 'cash_on_delivery');
        if (!in_array($paymentMethod, ['cash_on_delivery', 'card'], true)) {
            $paymentMethod = 'cash_on_delivery';
        }

        try {
            $orderId = $this->orders->create(
                (int) ($currentUser['id'] ?? 0),
                $items,
                $city . ' - ' . $address,
                $phone,
                $paymentMethod,
                $notes
            );
            $cart->clear();
            flash('success', 'تم إرسال طلبك بنجاح.');
            redirect_to('order-received', ['order' => $orderId]);
        } catch (Throwable $e) {
            flash('error', $e->getMessage());
            redirect_to('checkout');
        }
    }

    public function track(): void
    {
        if (!is_post()) {
            redirect_to('track-order');
        }
        require_csrf();

        $orderId = trim((string) post('order_id'));
        $email = trim((string) post('email'));
        $validator = new Validator(
            ['order_id' => $orderId, 'email' => $email],
            ['order_id' => 'required|integer|gte:1', 'email' => 'required|email|max:150']
        );
        if (!$validator->validate()) {
            flash('error', 'يرجى إدخال رقم الطلب والبريد الإلكتروني.');
            redirect_to('track-order');
        }

        $orderId = (int) $orderId;
        $trackedOrder = $this->orders->track($orderId, $email);
        if ($trackedOrder === null) {
            flash('error', 'لم يتم العثور على طلب بهذه البيانات.');
            redirect_to('track-order');
        }

        $_SESSION['tracked_order'] = $trackedOrder;
        $_SESSION['tracked_items'] = $this->orders->getItems($orderId);
        redirect_to('track-order');
    }

}
