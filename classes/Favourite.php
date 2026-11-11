<?php

class Favourite
{
    public function __construct(private PDO $pdo) {}

    public function idsForUser(int $userId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT book_id FROM favourites WHERE user_id = :user_id'
        );
        $statement->execute(['user_id' => $userId]);

        return array_map('intval', $statement->fetchAll(PDO::FETCH_COLUMN));
    }

    public function isFavourite(int $userId, int $bookId): bool
    {
        $statement = $this->pdo->prepare(
            'SELECT 1 FROM favourites
             WHERE user_id = :user_id AND book_id = :book_id
             LIMIT 1'
        );
        $statement->execute([
            'user_id' => $userId,
            'book_id' => $bookId,
        ]);

        return (bool) $statement->fetchColumn();
    }

    public function add(int $userId, int $bookId): bool
    {
        $statement = $this->pdo->prepare(
            'INSERT IGNORE INTO favourites (user_id, book_id)
             VALUES (:user_id, :book_id)'
        );

        $statement->execute([
            'user_id' => $userId,
            'book_id' => $bookId,
        ]);

        return $statement->rowCount() > 0;
    }

    public function remove(int $userId, int $bookId): bool
    {
        $statement = $this->pdo->prepare(
            'DELETE FROM favourites
             WHERE user_id = :user_id AND book_id = :book_id'
        );

        $statement->execute([
            'user_id' => $userId,
            'book_id' => $bookId,
        ]);

        return $statement->rowCount() > 0;
    }

    public function toggle(int $userId, int $bookId): bool
    {
        if ($this->isFavourite($userId, $bookId)) {
            $this->remove($userId, $bookId);
            return false;
        }

        $this->add($userId, $bookId);
        return true;
    }

    public function allForUser(int $userId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT f.created_at AS added_at,
                    b.id, b.name AS book_name, b.price, b.image, b.stock,
                    a.name AS author_name
             FROM favourites AS f
             JOIN books AS b ON b.id = f.book_id
             JOIN authors AS a ON a.id = b.author_id
             WHERE f.user_id = :user_id
             ORDER BY f.created_at DESC'
        );
        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countForUser(int $userId): int
    {
        $statement = $this->pdo->prepare(
            'SELECT COUNT(*) FROM favourites WHERE user_id = :user_id'
        );
        $statement->execute(['user_id' => $userId]);

        return (int) $statement->fetchColumn();
    }
}
