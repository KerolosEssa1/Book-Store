<?php

class Contact
{
    public function __construct(private PDO $pdo) {}

    public function create(
        string $name,
        string $phone,
        string $email,
        string $reason,
        string $message
    ): int {
        $statement = $this->pdo->prepare(
            'INSERT INTO contact_messages (name, phone, email, reason, message)
             VALUES (:name, :phone, :email, :reason, :message)'
        );
        $statement->execute([
            'name' => $name,
            'phone' => $phone,
            'email' => $email,
            'reason' => $reason,
            'message' => $message,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function getAll(): array
    {
        $statement = $this->pdo->query(
            'SELECT * FROM contact_messages ORDER BY created_at DESC, id DESC'
        );

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM contact_messages')->fetchColumn();
    }
}
