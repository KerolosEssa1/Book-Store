<?php

class Categories
{
    public function __construct(private PDO $pdo) {}

    // -------------------- Get All Categories --------------------
    public function getAllCategories(): array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, name
             FROM categories
             ORDER BY name'
        );
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    // -------------------- Get Category By Id --------------------
    public function getCategoryById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, name
             FROM categories
             WHERE id = :id'
        );
        $statement->execute(['id' => $id]);

        return $statement->fetch(PDO::FETCH_ASSOC) ?: null;
    }


    // -------------------- Count Categories --------------------
    public function countCategories(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
    }

    // -------------------- Create Category --------------------
    public function createCategory(string $name): int
    {
        try {
            $statement = $this->pdo->prepare(
                'INSERT INTO categories (name)
                 VALUES (:name)'
            );
            $statement->execute(['name' => $name]);

            return (int) $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            return 0;
        }
    }

    // -------------------- Update Category --------------------
    public function updateCategory(int $id, string $name): bool
    {
        try {
            $statement = $this->pdo->prepare(
                'UPDATE categories
                 SET name = :name
                 WHERE id = :id'
            );

            return $statement->execute([
                'id'   => $id,
                'name' => $name,
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    // -------------------- Delete Category --------------------
    public function deleteCategory(int $id): bool
    {
        try {
            $statement = $this->pdo->prepare('DELETE FROM categories WHERE id = :id');
            $statement->execute(['id' => $id]);

            return $statement->rowCount() > 0;
        } catch (PDOException $e) {
            return false;
        }
    }
}
