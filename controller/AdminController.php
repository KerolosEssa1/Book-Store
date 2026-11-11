<?php

class AdminController
{
    public function __construct(private PDO $pdo) {}

    public function saveBook(): void
    {
        require_admin();
        require_csrf();

        $id = (int) post('id', 0);
        $name = trim((string) post('name'));
        $price = (float) post('price');
        $stock = (int) post('stock');
        $authorId = (int) post('author_id');
        $categoryId = (int) post('category_id');
        $languageId = (int) post('language_id');
        $validator = new Validator(
            [
                'name' => $name,
                'price' => (string) post('price'),
                'stock' => (string) post('stock'),
                'author_id' => (string) $authorId,
                'category_id' => (string) $categoryId,
                'language_id' => (string) $languageId,
            ],
            [
                'name' => 'required|min:2|max:200',
                'price' => 'required|numeric|gte:0',
                'stock' => 'required|integer|gte:0',
                'author_id' => 'required|integer|gte:1',
                'category_id' => 'required|integer|gte:1',
                'language_id' => 'required|integer|gte:1',
            ]
        );
        if (!$validator->validate()) {
            flash('error', $validator->message([
                'name' => 'اسم الكتاب',
                'price' => 'السعر',
                'stock' => 'المخزون',
                'author_id' => 'المؤلف',
                'category_id' => 'التصنيف',
                'language_id' => 'اللغة',
            ]));
            redirect_back('admin');
        }

        $image = $this->saveUploadedBookImage();
        $books = new Book($this->pdo);
        if ($id > 0) {
            $success = $books->updateBook($id, $name, $price, $image, $stock, $authorId, $categoryId, $languageId);
            flash($success ? 'success' : 'error', $success ? 'تم تحديث الكتاب.' : 'تعذر تحديث الكتاب.');
        } else {
            $createdId = $books->createBook($name, $price, $image, $stock, $authorId, $categoryId, $languageId);
            flash($createdId > 0 ? 'success' : 'error', $createdId > 0 ? 'تمت إضافة الكتاب.' : 'تعذر إضافة الكتاب.');
        }

        redirect_back('admin');
    }

    public function deleteBook(): void
    {
        require_admin();
        require_csrf();
        $success = (new Book($this->pdo))->deleteBook((int) post('id'));
        flash($success ? 'success' : 'error', $success ? 'تم حذف الكتاب.' : 'تعذر حذف الكتاب. قد تكون هناك طلبات مرتبطة به.');
        redirect_back('admin');
    }

    public function saveAuthor(): void
    {
        require_admin();
        require_csrf();
        $id = (int) post('id', 0);
        $name = trim((string) post('name'));
        $validator = new Validator(['name' => $name], ['name' => 'required|min:2|max:100']);
        if (!$validator->validate()) {
            flash('error', 'يرجى إدخال اسم مؤلف صحيح.');
            redirect_back('admin');
        }

        $authors = new Author($this->pdo);
        $success = $id > 0
            ? $authors->updateAuthor($id, $name)
            : $authors->createAuthor($name) > 0;
        flash($success ? 'success' : 'error', $success ? 'تم حفظ المؤلف.' : 'تعذر حفظ المؤلف.');
        redirect_back('admin');
    }

    public function deleteAuthor(): void
    {
        require_admin();
        require_csrf();
        $success = (new Author($this->pdo))->deleteAuthor((int) post('id'));
        flash($success ? 'success' : 'error', $success ? 'تم حذف المؤلف.' : 'تعذر حذف المؤلف. قد تكون هناك كتب مرتبطة به.');
        redirect_back('admin');
    }

    public function saveCategory(): void
    {
        require_admin();
        require_csrf();
        $id = (int) post('id', 0);
        $name = trim((string) post('name'));
        $validator = new Validator(['name' => $name], ['name' => 'required|min:2|max:100']);
        if (!$validator->validate()) {
            flash('error', 'يرجى إدخال اسم تصنيف صحيح.');
            redirect_back('admin');
        }

        $categories = new Categories($this->pdo);
        $success = $id > 0
            ? $categories->updateCategory($id, $name)
            : $categories->createCategory($name) > 0;
        flash($success ? 'success' : 'error', $success ? 'تم حفظ التصنيف.' : 'تعذر حفظ التصنيف.');
        redirect_back('admin');
    }

    public function deleteCategory(): void
    {
        require_admin();
        require_csrf();
        $success = (new Categories($this->pdo))->deleteCategory((int) post('id'));
        flash($success ? 'success' : 'error', $success ? 'تم حذف التصنيف.' : 'تعذر حذف التصنيف. قد تكون هناك كتب مرتبطة به.');
        redirect_back('admin');
    }

    public function saveLanguage(): void
    {
        require_admin();
        require_csrf();
        $id = (int) post('id', 0);
        $name = trim((string) post('name'));
        $validator = new Validator(['name' => $name], ['name' => 'required|min:2|max:100']);
        if (!$validator->validate()) {
            flash('error', 'يرجى إدخال اسم لغة صحيح.');
            redirect_back('admin');
        }

        $languages = new Language($this->pdo);
        $success = $id > 0
            ? $languages->updateLanguage($id, $name)
            : $languages->createLanguage($name) > 0;
        flash($success ? 'success' : 'error', $success ? 'تم حفظ اللغة.' : 'تعذر حفظ اللغة.');
        redirect_back('admin');
    }

    public function deleteLanguage(): void
    {
        require_admin();
        require_csrf();
        $success = (new Language($this->pdo))->deleteLanguage((int) post('id'));
        flash($success ? 'success' : 'error', $success ? 'تم حذف اللغة.' : 'تعذر حذف اللغة. قد تكون هناك كتب مرتبطة بها.');
        redirect_back('admin');
    }

    public function updateOrder(): void
    {
        require_admin();
        require_csrf();
        $success = (new Order($this->pdo))->updateStatus(
            (int) post('order_id'),
            (string) post('status')
        );
        flash($success ? 'success' : 'error', $success ? 'تم تحديث حالة الطلب.' : 'تعذر تحديث حالة الطلب.');
        redirect_back('admin');
    }

    public function updateRole(): void
    {
        require_admin();
        require_csrf();
        $targetId = (int) post('user_id');
        if ($targetId === (int) $_SESSION['user_id']) {
            flash('error', 'لا يمكنك تغيير صلاحية حسابك الحالي.');
            redirect_back('admin');
        }

        $success = (new User($this->pdo))->updateRole($targetId, (string) post('role'));
        flash($success ? 'success' : 'error', $success ? 'تم تحديث صلاحية المستخدم.' : 'تعذر تحديث الصلاحية.');
        redirect_back('admin');
    }

    public function deleteUser(): void
    {
        require_admin();
        require_csrf();
        $targetId = (int) post('id');
        if ($targetId === (int) $_SESSION['user_id']) {
            flash('error', 'لا يمكنك حذف حسابك الحالي.');
            redirect_back('admin');
        }

        $success = (new User($this->pdo))->deleteUser($targetId);
        flash($success ? 'success' : 'error', $success ? 'تم حذف المستخدم.' : 'تعذر حذف المستخدم. قد تكون هناك طلبات مرتبطة به.');
        redirect_back('admin');
    }

    private function saveUploadedBookImage(): ?string
    {
        $file = $_FILES['image'] ?? null;
        if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            flash('error', 'تعذر رفع صورة الكتاب. يرجى المحاولة مرة أخرى.');
            redirect_back('admin');
        }

        if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
            flash('error', 'يجب أن يكون حجم الصورة أقل من 2 ميجابايت.');
            redirect_back('admin');
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        if (!isset($extensions[$mime])) {
            flash('error', 'يجب أن تكون الصورة بصيغة JPG أو PNG أو WEBP.');
            redirect_back('admin');
        }

        $directory = APP_ROOT . '/assets/images/books';
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            flash('error', 'تعذر إنشاء مجلد صور الكتب.');
            redirect_back('admin');
        }

        $filename = 'book_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $extensions[$mime];
        if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $filename)) {
            flash('error', 'تعذر حفظ صورة الكتاب.');
            redirect_back('admin');
        }

        return 'assets/images/books/' . $filename;
    }
}
