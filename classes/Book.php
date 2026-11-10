<?php

class Book
{
    public function __construct(private PDO $pdo) {}

    // -------------------- Get All Books --------------------
    public function getAllBooks(): array
    {
        $statement = $this->pdo->prepare(
            'SELECT b.id, b.name AS book_name, a.name AS author_name,
                    b.price, b.image, b.stock
             FROM books AS b
             JOIN authors AS a ON a.id = b.author_id
             ORDER BY b.created_at DESC'
        );
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    // -------------------- Get Book By Id --------------------
    public function getBookById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT b.id, b.name AS book_name, a.name AS author_name,
                    b.price, b.image, b.stock,
                    b.author_id, b.category_id, b.language_id
             FROM books AS b
             JOIN authors AS a ON a.id = b.author_id
             WHERE b.id = :id'
        );

        $statement->execute(['id' => $id]);

        return $statement->fetch(PDO::FETCH_ASSOC) ?: null;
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
        int $languageId = 0
    ): array {
        $sql = 'SELECT b.id, b.name AS book_name, a.name AS author_name,
                       b.price, b.image, b.stock,
                       b.author_id, b.category_id, b.language_id

                FROM books AS b
                JOIN authors AS a ON a.id = b.author_id
                WHERE 1 = 1';

        $values = [];

        if ($value !== '') {
            $sql .= ' AND (b.name LIKE :v_book OR a.name LIKE :v_author)';
            $values += [
                'v_book'   => '%' . $value . '%',
                'v_author' => '%' . $value . '%',
            ];
        }

        if ($categoryId > 0) {
            $sql .= ' AND b.category_id = :category_id';
            $values['category_id'] = $categoryId;
        }

        if ($authorId > 0) {
            $sql .= ' AND b.author_id = :author_id';
            $values['author_id'] = $authorId;
        }

        if ($languageId > 0) {
            $sql .= ' AND b.language_id = :language_id';
            $values['language_id'] = $languageId;
        }

        $sql .= ' ORDER BY b.created_at DESC';

        $statement = $this->pdo->prepare($sql);

        $statement->execute($values);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}
