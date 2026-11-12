<?php

class Book
{
    public function __construct(private PDO $pdo) {}

    private function columns(): string
    {
        return 'b.id, b.name AS book_name, b.name, a.name AS author_name,
                b.price, b.image, b.stock, b.author_id, b.category_id, b.language_id,
                c.name AS category_name, l.name AS language_name';
    }

    private function joins(): string
    {
        return 'FROM books AS b
                JOIN authors AS a ON a.id = b.author_id
                LEFT JOIN categories AS c ON c.id = b.category_id
                LEFT JOIN languages AS l ON l.id = b.language_id';
    }

    private function searchFilters(
        string $value,
        int $categoryId,
        int $authorId,
        int $languageId
    ): array {
        $where = ' WHERE 1 = 1';
        $values = [];

        if ($value !== '') {
            $where .= ' AND (b.name LIKE :v_book OR a.name LIKE :v_author)';
            $values['v_book'] = '%' . $value . '%';
            $values['v_author'] = '%' . $value . '%';
        }

        if ($categoryId > 0) {
            $where .= ' AND b.category_id = :category_id';
            $values['category_id'] = $categoryId;
        }

        if ($authorId > 0) {
            $where .= ' AND b.author_id = :author_id';
            $values['author_id'] = $authorId;
        }

        if ($languageId > 0) {
            $where .= ' AND b.language_id = :language_id';
            $values['language_id'] = $languageId;
        }

        return [$where, $values];
    }

    // -------------------- Get All Books --------------------
    public function getAllBooks(int $limit = 0, int $offset = 0): array
    {
        $sql = 'SELECT ' . $this->columns() . ' ' . $this->joins()
            . ' ORDER BY b.created_at DESC';

        if ($limit > 0) {
            $sql .= ' LIMIT :limit OFFSET :offset';
        }

        $statement = $this->pdo->prepare($sql);

        if ($limit > 0) {
            $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
            $statement->bindValue(':offset', max(0, $offset), PDO::PARAM_INT);
        }

        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    // -------------------- Get Latest Books --------------------
    public function getLatestBooks(int $limit = 10, int $offset = 0): array
    {
        return $this->getAllBooks($limit, $offset);
    }

    // -------------------- Get Best Sellers --------------------
    public function getBestSellers(int $limit = 10): array
    {
        $sql = 'SELECT ' . $this->columns() . ',
                    COALESCE((
                        SELECT SUM(oi.quantity)
                        FROM order_items AS oi
                        WHERE oi.book_id = b.id
                    ), 0) AS sold
                ' . $this->joins() . '
                ORDER BY sold DESC, b.created_at DESC
                LIMIT :limit';

        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    // -------------------- Get Book By Id --------------------
    public function getBookById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT ' . $this->columns() . ' ' . $this->joins() . ' WHERE b.id = :id'
        );

        $statement->execute(['id' => $id]);

        return $statement->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // -------------------- Get Related Books --------------------
    public function getRelatedBooks(int $categoryId, int $excludeId = 0, int $limit = 4): array
    {
        $sql = 'SELECT ' . $this->columns() . ' ' . $this->joins()
            . ' WHERE b.category_id = :category_id';

        $values = ['category_id' => $categoryId];

        if ($excludeId > 0) {
            $sql .= ' AND b.id <> :exclude_id';
            $values['exclude_id'] = $excludeId;
        }

        $sql .= ' ORDER BY b.created_at DESC LIMIT :limit';

        $statement = $this->pdo->prepare($sql);

        foreach ($values as $key => $value) {
            $statement->bindValue(':' . $key, $value, PDO::PARAM_INT);
        }

        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    // -------------------- Create Book --------------------
    public function createBook(
        string $name,
        float $price,
        ?string $image,
        int $stock,
        int $authorId,
        int $categoryId,
        int $languageId
    ): int {
        $statement = $this->pdo->prepare(
            'INSERT INTO books
                (name, price, image, stock, author_id, category_id, language_id)
             VALUES
                (:name, :price, :image, :stock, :author_id, :category_id, :language_id)'
        );

        $statement->execute([
            'name'        => $name,
            'price'       => $price,
            'image'       => $image,
            'stock'       => $stock,
            'author_id'   => $authorId,
            'category_id' => $categoryId,
            'language_id' => $languageId,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    // -------------------- Update Book --------------------
    public function updateBook(
        int $id,
        string $name,
        float $price,
        ?string $image,
        int $stock,
        int $authorId,
        int $categoryId,
        int $languageId
    ): bool {
        $statement = $this->pdo->prepare(
            'UPDATE books
             SET name        = :name,
                 price       = :price,
                 stock       = :stock,
                 author_id   = :author_id,
                 category_id = :category_id,
                 language_id = :language_id,
                 image       = COALESCE(:image, image)
             WHERE id = :id'
        );

        return $statement->execute([
            'id'          => $id,
            'name'        => $name,
            'price'       => $price,
            'stock'       => $stock,
            'author_id'   => $authorId,
            'category_id' => $categoryId,
            'language_id' => $languageId,
            'image'       => $image,
        ]);
    }

    // -------------------- Delete Book --------------------
    public function deleteBook(int $id): bool
    {
        try {
            $statement = $this->pdo->prepare('DELETE FROM books WHERE id = :id');
            $statement->execute(['id' => $id]);

            return $statement->rowCount() > 0;
        } catch (PDOException $e) {
            return false;
        }
    }

    // -------------------- Search Book --------------------
    public function searchBook(
        string $value = '',
        int $categoryId = 0,
        int $authorId = 0,
        int $languageId = 0,
        int $limit = 0,
        int $offset = 0
    ): array {
        [$where, $values] = $this->searchFilters($value, $categoryId, $authorId, $languageId);

        $sql = 'SELECT ' . $this->columns() . ' ' . $this->joins()
            . $where . ' ORDER BY b.created_at DESC';

        if ($limit > 0) {
            $sql .= ' LIMIT :limit OFFSET :offset';
        }

        $statement = $this->pdo->prepare($sql);

        foreach ($values as $key => $filterValue) {
            $statement->bindValue(':' . $key, $filterValue, PDO::PARAM_STR);
        }

        if ($limit > 0) {
            $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
            $statement->bindValue(':offset', max(0, $offset), PDO::PARAM_INT);
        }

        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    // -------------------- Count Search Results --------------------
    public function countSearchBooks(
        string $value = '',
        int $categoryId = 0,
        int $authorId = 0,
        int $languageId = 0
    ): int {
        [$where, $values] = $this->searchFilters($value, $categoryId, $authorId, $languageId);

        $sql = 'SELECT COUNT(*) FROM books AS b
                JOIN authors AS a ON a.id = b.author_id' . $where;

        $statement = $this->pdo->prepare($sql);
        $statement->execute($values);

        return (int) $statement->fetchColumn();
    }

    // -------------------- Count All Books --------------------
    public function countBooks(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM books')->fetchColumn();
    }

    public static function imageUrl($image, int $bookId = 0): string
    {
        $image = trim((string) $image);

        if ($image !== '') {
            if (preg_match('~^https?://~i', $image)) {
                return $image;
            }

            $normalized = str_replace('\\', '/', $image);
            $filename = basename($normalized);

            $candidates = [
                'assets/images/books/' . $filename,
                'assets/images/' . $filename,
                ltrim(str_replace('../', '', $normalized), '/'),
            ];

            foreach ($candidates as $candidate) {
                if (is_file(APP_ROOT . '/' . $candidate)) {
                    return base_url($candidate);
                }
            }
        }

        $fallbacks = [
            'assets/images/product-1.webp',
            'assets/images/product-2.webp',
            'assets/images/product-3.webp',
            'assets/images/product-4.webp',
            'assets/images/product-5.webp',
        ];

        $index = $bookId > 0 ? ($bookId - 1) % count($fallbacks) : 0;

        return base_url($fallbacks[$index]);
    }

    public static function stockLabel(int $stock): string
    {
        return $stock > 0 ? 'متوفر' : 'غير متوفر';
    }

    public static function formatPrice($amount): string
    {
        return number_format((float) $amount, 2) . ' ج.م';
    }
}
