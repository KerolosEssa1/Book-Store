<?php

class Language
{
    public function __construct(private PDO $pdo) {}

    // -------------------- Get All Language --------------------
    public function getAllLanguages(): array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, name
             FROM languages
             ORDER BY name'
        );
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    // -------------------- Get language By Id --------------------
    public function getLanguageById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, name
             FROM languages
             WHERE id = :id'
        );
        $statement->execute(['id' => $id]);

        return $statement->fetch(PDO::FETCH_ASSOC) ?: null;
    }


    // -------------------- Count Languages --------------------
    public function countLanguages(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM languages')->fetchColumn();
    }

    // -------------------- Create language --------------------
    public function createLanguage(string $name): int
    {
        try {
            $statement = $this->pdo->prepare(
                'INSERT INTO languages (name)
                 VALUES (:name)'
            );
            $statement->execute(['name' => $name]);

            return (int) $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            return 0;
        }
    }

    // -------------------- Update language --------------------
    public function updateLanguage(int $id, string $name): bool
    {
        try {
            $statement = $this->pdo->prepare(
                'UPDATE languages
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

    // -------------------- Delete language --------------------
    public function deleteLanguage(int $id): bool
    {
        try {
            $statement = $this->pdo->prepare('DELETE FROM languages WHERE id = :id');
            $statement->execute(['id' => $id]);

            return $statement->rowCount() > 0;
        } catch (PDOException $e) {
            return false;
        }
    }
}
