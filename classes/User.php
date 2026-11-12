<?php

class User
{
    public function __construct(private PDO $pdo) {}

    // -------------------- Get All User (Admin) --------------------
    public function getAllUsers(): array
    {
        $statement = $this->pdo->prepare(
            'SELECT id,name,email,address,role,created_at
             FROM users
             ORDER BY created_at DESC'
        );
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    // -------------------- Get User By Id (Admin) --------------------
    public function getUserById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id,name,email,address,role,created_at
             FROM users
             WHERE id = :id'
        );
        $statement->execute(['id' => $id]);

        return $statement->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // -------------------- Register--------------------
    public function createUser(string $name, string $email, string $password, ?string $address): int
    {
        try {
            $statement = $this->pdo->prepare(
                'INSERT INTO users (name,email,password,address)
                 VALUES (:name,:email,:password,:address)'
            );
            $statement->execute([
                'name' => $name,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'address' => $address
            ]);

            return (int) $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            return 0;
        }
    }

    // -------------------- Login --------------------
    public function login(string $email, string $password): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, name, email, password, address, role
             FROM users
             WHERE email = :email'
        );
        $statement->execute(['email' => $email]);
        $user = $statement->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($password, $user['password'])) {
            return null;
        }

        unset($user['password']);

        return $user;
    }

    // -------------------- Find User By Email --------------------
    public function findByEmail(string $email): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, name, email, address, role, created_at
             FROM users
             WHERE email = :email
             LIMIT 1'
        );
        $statement->execute(['email' => $email]);

        return $statement->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // -------------------- Update Profile --------------------
    public function updateProfile(int $id, string $name, string $email, ?string $address): bool
    {
        try {
            $statement = $this->pdo->prepare(
                'UPDATE users
                 SET name = :name,
                     email = :email,
                     address = :address
                 WHERE id = :id'
            );

            return $statement->execute([
                'id'      => $id,
                'name'    => $name,
                'email'   => $email,
                'address' => $address,
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    // -------------------- Check Current Password --------------------
    public function checkPassword(int $id, string $password): bool
    {
        $statement = $this->pdo->prepare(
            'SELECT password FROM users WHERE id = :id LIMIT 1'
        );
        $statement->execute(['id' => $id]);
        $hash = $statement->fetchColumn();

        return is_string($hash) && password_verify($password, $hash);
    }

    // -------------------- Update Role (Admin) --------------------
    public function updateRole(int $id, string $role): bool
    {
        if (!in_array($role, ['customer', 'admin'], true)) {
            return false;
        }

        $statement = $this->pdo->prepare(
            'UPDATE users SET role = :role WHERE id = :id'
        );

        return $statement->execute([
            'id' => $id,
            'role' => $role,
        ]);
    }

    // -------------------- Count Users --------------------
    public function countUsers(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    }

    // -------------------- Count Admins --------------------
    public function countAdmins(): int
    {
        return (int) $this->pdo->query(
            "SELECT COUNT(*) FROM users WHERE role = 'admin'"
        )->fetchColumn();
    }

    // -------------------- Update Password --------------------
    public function updatePassword(int $id, string $newPassword): bool
    {
        $statement = $this->pdo->prepare(
            'UPDATE users SET password = :password WHERE id = :id'
        );

        return $statement->execute([
            'id'       => $id,
            'password' => password_hash($newPassword, PASSWORD_DEFAULT),
        ]);
    }

    // -------------------- Delete User (Admin) --------------------
    public function deleteUser(int $id): bool
    {
        try {
            $statement = $this->pdo->prepare('DELETE FROM users WHERE id = :id');
            $statement->execute(['id' => $id]);

            return $statement->rowCount() > 0;
        } catch (PDOException $e) {
            return false;
        }
    }
}
