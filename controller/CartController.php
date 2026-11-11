<?php

class CartController
{
    private Cart $cart;

    public function __construct(PDO $pdo)
    {
        $this->cart = new Cart($pdo);
    }

    public function add(): void
    {
        require_csrf();
        [$success, $message] = $this->cart->add((int) post('book_id'), (int) post('quantity', 1));
        flash($success ? 'success' : 'error', $message);
        redirect_back('shop');
    }

    public function update(): void
    {
        require_csrf();
        [$success, $message] = $this->cart->update((int) post('book_id'), (int) post('quantity', 1));
        flash($success ? 'success' : 'error', $message);
        redirect_back('checkout');
    }

    public function remove(): void
    {
        require_csrf();
        $this->cart->remove((int) post('book_id'));
        flash('success', 'تم حذف الكتاب من السلة.');
        redirect_back('checkout');
    }

    public function clear(): void
    {
        require_csrf();
        $this->cart->clear();
        flash('success', 'تم تفريغ السلة.');
        redirect_back('shop');
    }
}
