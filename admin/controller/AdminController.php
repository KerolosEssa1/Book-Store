<?php

if (!defined('ADMIN_ROUTER')) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

class AdminController
{
    public function __construct(private PDO $pdo) {}

    public function saveBook(): void
    {
        admin_require_login();
        admin_require_csrf('books');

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
            admin_redirect_back('books');
        }

        $authors = new Author($this->pdo);
        $categories = new Categories($this->pdo);
        $languages = new Language($this->pdo);
        $books = new Book($this->pdo);

        if ($authors->getAuthorById($authorId) === null) {
            flash('error', 'المؤلف المحدد غير موجود.');
            admin_redirect_back('books');
        }
        if ($categories->getCategoryById($categoryId) === null) {
            flash('error', 'التصنيف المحدد غير موجود.');
            admin_redirect_back('books');
        }
        if ($languages->getLanguageById($languageId) === null) {
            flash('error', 'اللغة المحددة غير موجودة.');
            admin_redirect_back('books');
        }

        if ($id > 0 && $books->getBookById($id) === null) {
            flash('error', 'الكتاب المطلوب غير موجود.');
            admin_redirect('books');
        }

        $image = $this->saveUploadedBookImage();

        try {
            if ($id > 0) {
                $success = $books->updateBook($id, $name, $price, $image, $stock, $authorId, $categoryId, $languageId);
                flash($success ? 'success' : 'error', $success ? 'تم تحديث الكتاب.' : 'تعذر تحديث الكتاب.');
            } else {
                $createdId = $books->createBook($name, $price, $image, $stock, $authorId, $categoryId, $languageId);
                flash($createdId > 0 ? 'success' : 'error', $createdId > 0 ? 'تمت إضافة الكتاب.' : 'تعذر إضافة الكتاب.');
            }
        } catch (Throwable $e) {
            if ($image !== null) {
                $this->deleteBookImageFile($image);
            }
            error_log('Admin book save failed: ' . $e->getMessage());
            flash('error', 'تعذر حفظ الكتاب. يرجى التحقق من البيانات والمحاولة مرة أخرى.');
        }

        admin_redirect_back('books');
    }

    public function deleteBook(): void
    {
        admin_require_login();
        admin_require_csrf('books');

        $id = (int) post('id');
        $books = new Book($this->pdo);

        if ($id <= 0 || $books->getBookById($id) === null) {
            flash('error', 'الكتاب المطلوب غير موجود.');
            admin_redirect_back('books');
        }

        $success = $books->deleteBook($id);
        flash($success ? 'success' : 'error', $success ? 'تم حذف الكتاب.' : 'تعذر حذف الكتاب. قد تكون هناك طلبات مرتبطة به.');
        admin_redirect_back('books');
    }

    public function saveAuthor(): void
    {
        admin_require_login();
        admin_require_csrf('authors');

        $id = (int) post('id', 0);
        $name = trim((string) post('name'));
        $validator = new Validator(['name' => $name], ['name' => 'required|min:2|max:100']);
        if (!$validator->validate()) {
            flash('error', 'يرجى إدخال اسم مؤلف صحيح.');
            admin_redirect_back('authors');
        }

        $authors = new Author($this->pdo);

        if ($id > 0 && $authors->getAuthorById($id) === null) {
            flash('error', 'المؤلف المطلوب غير موجود.');
            admin_redirect('authors');
        }

        try {
            $success = $id > 0
                ? $authors->updateAuthor($id, $name)
                : $authors->createAuthor($name) > 0;
            flash($success ? 'success' : 'error', $success ? 'تم حفظ المؤلف.' : 'تعذر حفظ المؤلف.');
        } catch (Throwable $e) {
            error_log('Admin author save failed: ' . $e->getMessage());
            flash('error', 'تعذر حفظ المؤلف. يرجى المحاولة مرة أخرى.');
        }

        admin_redirect_back('authors');
    }

    public function deleteAuthor(): void
    {
        admin_require_login();
        admin_require_csrf('authors');

        $id = (int) post('id');
        $authors = new Author($this->pdo);

        if ($id <= 0 || $authors->getAuthorById($id) === null) {
            flash('error', 'المؤلف المطلوب غير موجود.');
            admin_redirect_back('authors');
        }

        $success = $authors->deleteAuthor($id);
        flash($success ? 'success' : 'error', $success ? 'تم حذف المؤلف.' : 'تعذر حذف المؤلف. قد تكون هناك كتب مرتبطة به.');
        admin_redirect_back('authors');
    }

    public function saveCategory(): void
    {
        admin_require_login();
        admin_require_csrf('categories');

        $id = (int) post('id', 0);
        $name = trim((string) post('name'));
        $validator = new Validator(['name' => $name], ['name' => 'required|min:2|max:100']);
        if (!$validator->validate()) {
            flash('error', 'يرجى إدخال اسم تصنيف صحيح.');
            admin_redirect_back('categories');
        }

        $categories = new Categories($this->pdo);

        if ($id > 0 && $categories->getCategoryById($id) === null) {
            flash('error', 'التصنيف المطلوب غير موجود.');
            admin_redirect('categories');
        }

        try {
            $success = $id > 0
                ? $categories->updateCategory($id, $name)
                : $categories->createCategory($name) > 0;
            flash($success ? 'success' : 'error', $success ? 'تم حفظ التصنيف.' : 'تعذر حفظ التصنيف. تأكد من أن الاسم غير مستخدم.');
        } catch (Throwable $e) {
            error_log('Admin category save failed: ' . $e->getMessage());
            flash('error', 'تعذر حفظ التصنيف. تأكد من أن الاسم غير مستخدم.');
        }

        admin_redirect_back('categories');
    }

    public function deleteCategory(): void
    {
        admin_require_login();
        admin_require_csrf('categories');

        $id = (int) post('id');
        $categories = new Categories($this->pdo);

        if ($id <= 0 || $categories->getCategoryById($id) === null) {
            flash('error', 'التصنيف المطلوب غير موجود.');
            admin_redirect_back('categories');
        }

        $success = $categories->deleteCategory($id);
        flash($success ? 'success' : 'error', $success ? 'تم حذف التصنيف.' : 'تعذر حذف التصنيف. قد تكون هناك كتب مرتبطة به.');
        admin_redirect_back('categories');
    }

    public function saveLanguage(): void
    {
        admin_require_login();
        admin_require_csrf('languages');

        $id = (int) post('id', 0);
        $name = trim((string) post('name'));
        $validator = new Validator(['name' => $name], ['name' => 'required|min:2|max:100']);
        if (!$validator->validate()) {
            flash('error', 'يرجى إدخال اسم لغة صحيح.');
            admin_redirect_back('languages');
        }

        $languages = new Language($this->pdo);

        if ($id > 0 && $languages->getLanguageById($id) === null) {
            flash('error', 'اللغة المطلوبة غير موجودة.');
            admin_redirect('languages');
        }

        try {
            $success = $id > 0
                ? $languages->updateLanguage($id, $name)
                : $languages->createLanguage($name) > 0;
            flash($success ? 'success' : 'error', $success ? 'تم حفظ اللغة.' : 'تعذر حفظ اللغة. تأكد من أن الاسم غير مستخدم.');
        } catch (Throwable $e) {
            error_log('Admin language save failed: ' . $e->getMessage());
            flash('error', 'تعذر حفظ اللغة. تأكد من أن الاسم غير مستخدم.');
        }

        admin_redirect_back('languages');
    }

    public function deleteLanguage(): void
    {
        admin_require_login();
        admin_require_csrf('languages');

        $id = (int) post('id');
        $languages = new Language($this->pdo);

        if ($id <= 0 || $languages->getLanguageById($id) === null) {
            flash('error', 'اللغة المطلوبة غير موجودة.');
            admin_redirect_back('languages');
        }

        $success = $languages->deleteLanguage($id);
        flash($success ? 'success' : 'error', $success ? 'تم حذف اللغة.' : 'تعذر حذف اللغة. قد تكون هناك كتب مرتبطة بها.');
        admin_redirect_back('languages');
    }

    public function updateOrder(): void
    {
        admin_require_login();
        admin_require_csrf('orders');

        $orderId = (int) post('order_id');
        $status = (string) post('status');
        $allowedStatuses = ['pending', 'shipped', 'delivered', 'cancelled'];

        if ($orderId <= 0 || !in_array($status, $allowedStatuses, true)) {
            flash('error', 'بيانات تحديث الطلب غير صحيحة.');
            admin_redirect_back('orders');
        }

        $orders = new Order($this->pdo);
        if ($orders->getById($orderId) === null) {
            flash('error', 'الطلب المطلوب غير موجود.');
            admin_redirect('orders');
        }

        $success = $orders->updateStatus($orderId, $status);
        flash($success ? 'success' : 'error', $success ? 'تم تحديث حالة الطلب.' : 'تعذر تحديث حالة الطلب.');
        admin_redirect_back('orders');
    }

    public function updateRole(): void
    {
        admin_require_login();
        admin_require_csrf('users');

        $targetId = (int) post('user_id');
        $role = (string) post('role');
        $currentAdmin = admin_auth();
        $currentId = (int) ($currentAdmin['id'] ?? 0);

        if ($targetId <= 0 || !in_array($role, ['customer', 'admin'], true)) {
            flash('error', 'بيانات تغيير الصلاحية غير صحيحة.');
            admin_redirect_back('users');
        }

        if ($targetId === $currentId) {
            flash('error', 'لا يمكنك تغيير صلاحية حسابك الحالي.');
            admin_redirect_back('users');
        }

        $users = new User($this->pdo);
        $targetUser = $users->getUserById($targetId);

        if ($targetUser === null) {
            flash('error', 'المستخدم المطلوب غير موجود.');
            admin_redirect('users');
        }

        $currentRole = (string) ($targetUser['role'] ?? '');
        if ($currentRole === $role) {
            flash('info', 'المستخدم يمتلك هذه الصلاحية بالفعل.');
            admin_redirect_back('users');
        }

        if ($currentRole === 'admin' && $role === 'customer' && $users->countAdmins() <= 1) {
            flash('error', 'لا يمكن إزالة صلاحية آخر حساب إداري في النظام.');
            admin_redirect_back('users');
        }

        $success = $users->updateRole($targetId, $role);
        flash($success ? 'success' : 'error', $success ? 'تم تحديث صلاحية المستخدم.' : 'تعذر تحديث الصلاحية.');
        admin_redirect_back('users');
    }

    public function deleteUser(): void
    {
        admin_require_login();
        admin_require_csrf('users');

        $targetId = (int) post('id');
        $currentAdmin = admin_auth();
        $currentId = (int) ($currentAdmin['id'] ?? 0);

        if ($targetId <= 0) {
            flash('error', 'المستخدم المطلوب غير موجود.');
            admin_redirect_back('users');
        }

        if ($targetId === $currentId) {
            flash('error', 'لا يمكنك حذف حسابك الحالي.');
            admin_redirect_back('users');
        }

        $users = new User($this->pdo);
        $targetUser = $users->getUserById($targetId);

        if ($targetUser === null) {
            flash('error', 'المستخدم المطلوب غير موجود.');
            admin_redirect('users');
        }

        if (($targetUser['role'] ?? '') === 'admin' && $users->countAdmins() <= 1) {
            flash('error', 'لا يمكن حذف آخر حساب إداري في النظام.');
            admin_redirect_back('users');
        }

        $success = $users->deleteUser($targetId);
        flash($success ? 'success' : 'error', $success ? 'تم حذف المستخدم.' : 'تعذر حذف المستخدم. قد تكون هناك طلبات مرتبطة به.');
        admin_redirect_back('users');
    }

    private function saveUploadedBookImage(): ?string
    {
        $file = $_FILES['image'] ?? null;
        if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            flash('error', 'تعذر رفع صورة الكتاب. يرجى المحاولة مرة أخرى.');
            admin_redirect_back('books');
        }

        if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
            flash('error', 'يجب أن يكون حجم الصورة أقل من 2 ميجابايت.');
            admin_redirect_back('books');
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        if (!isset($extensions[$mime])) {
            flash('error', 'يجب أن تكون الصورة بصيغة JPG أو PNG أو WEBP.');
            admin_redirect_back('books');
        }

        $directory = APP_ROOT . '/assets/images/books';
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            flash('error', 'تعذر إنشاء مجلد صور الكتب.');
            admin_redirect_back('books');
        }

        $filename = 'book_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $extensions[$mime];
        if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $filename)) {
            flash('error', 'تعذر حفظ صورة الكتاب.');
            admin_redirect_back('books');
        }

        return 'assets/images/books/' . $filename;
    }

    private function deleteBookImageFile(string $image): void
    {
        $normalized = str_replace('\\', '/', $image);
        $path = APP_ROOT . '/' . ltrim($normalized, '/');

        if (is_file($path)) {
            unlink($path);
        }
    }
}
