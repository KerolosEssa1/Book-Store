<?php

class FavouriteController
{
    public function __construct(private PDO $pdo) {}

    public function toggle(): void
    {
        require_login();
        require_csrf();

        $bookId = (int) post('book_id');
        $book = (new Book($this->pdo))->getBookById($bookId);
        if ($book === null) {
            flash('error', 'الكتاب غير موجود.');
            redirect_back('shop');
        }

        $added = (new Favourite($this->pdo))->toggle((int) $_SESSION['user_id'], $bookId);
        flash('success', $added ? 'تمت إضافة الكتاب إلى المفضلة.' : 'تم حذف الكتاب من المفضلة.');
        redirect_back('favourites');
    }
}
