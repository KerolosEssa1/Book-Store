<?php

class Author
{
    public function __construct(private PDO $pdo) {}

    // -------------------- Get All Author --------------------
    public function getAllAuthors(): array
    {
        $statement = $this->pdo->prepare(
            'SELECT name
             FROM authors'
        );
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    // -------------------- Get Author By Id --------------------
    public function getAutherById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT name
             FROM authors
             WHERE id = :id'
        );
        $statement->execute(['id' => $id]);

        return $statement->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // -------------------- Create Author--------------------
    public function createAuthor(
        string $name,
    ): int {
        $statement = $this->pdo->prepare(
            'INSERT INTO authors
                (name)
             VALUES
                (:name)'
        );

        $statement->execute([
            'name'        => $name,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    // -------------------- Update Author --------------------
    public function updateAuthor(
        int $id,
        string $name,
    ): bool {
        $statement = $this->pdo->prepare(
            'UPDATE authors
             SET name        = :name
             WHERE id = :id'
        );

        return $statement->execute([
            'id'          => $id,
            'name'        => $name,
        ]);
    }

    // -------------------- Delete Author --------------------
    public function deleteAuthor(int $id): bool
    {
        try {
            $statement = $this->pdo->prepare('DELETE FROM authors WHERE id = :id');
            $statement->execute(['id' => $id]);

            return $statement->rowCount() > 0;
        } catch (PDOException $e) {
            return false;
        }
    }
}
