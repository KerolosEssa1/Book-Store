<?php

class Newsletter
{
    public function __construct(private PDO $pdo) {}

    public function subscribe(string $email): bool
    {
        $statement = $this->pdo->prepare(
            'INSERT IGNORE INTO newsletter_subscribers (email) VALUES (:email)'
        );
        $statement->execute(['email' => $email]);

        return $statement->rowCount() > 0;
    }

    public function countAll(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM newsletter_subscribers')->fetchColumn();
    }
}
