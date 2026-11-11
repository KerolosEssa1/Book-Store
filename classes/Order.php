<?php

class Order
{
    public function __construct(private PDO $pdo) {}

    public function create(
        int $userId,
        array $items,
        string $shippingAddress,
        string $phone,
        string $paymentMethod,
        ?string $notes = null
    ): int {
        if (empty($items)) {
            throw new InvalidArgumentException('السلة فارغة.');
        }

        $this->pdo->beginTransaction();

        try {
            $bookStatement = $this->pdo->prepare(
                'SELECT id, name, price, stock
                 FROM books
                 WHERE id = :id
                 FOR UPDATE'
            );

            $preparedItems = [];
            $total = 0.0;

            foreach ($items as $item) {
                $bookId = (int) ($item['id'] ?? $item['book_id'] ?? 0);
                $quantity = (int) ($item['quantity'] ?? 0);

                if ($bookId <= 0 || $quantity <= 0) {
                    throw new InvalidArgumentException('بيانات السلة غير صحيحة.');
                }

                $bookStatement->execute(['id' => $bookId]);
                $book = $bookStatement->fetch(PDO::FETCH_ASSOC);

                if (!$book) {
                    throw new RuntimeException('أحد الكتب في السلة لم يعد متوفراً.');
                }

                $stock = (int) $book['stock'];
                if ($quantity > $stock) {
                    throw new RuntimeException(
                        'الكمية المطلوبة من كتاب "' . $book['name'] . '" غير متوفرة. المتاح: ' . $stock . '.'
                    );
                }

                $price = (float) $book['price'];
                $total += $price * $quantity;

                $preparedItems[] = [
                    'book_id' => $bookId,
                    'quantity' => $quantity,
                    'price' => $price,
                ];
            }

            $orderStatement = $this->pdo->prepare(
                'INSERT INTO orders
                    (user_id, total_price, status, shipping_address, phone, payment_method, notes)
                 VALUES
                    (:user_id, :total_price, :status, :shipping_address, :phone, :payment_method, :notes)'
            );
            $orderStatement->execute([
                'user_id' => $userId,
                'total_price' => $total,
                'status' => 'pending',
                'shipping_address' => $shippingAddress,
                'phone' => $phone,
                'payment_method' => $paymentMethod,
                'notes' => $notes,
            ]);

            $orderId = (int) $this->pdo->lastInsertId();

            $itemStatement = $this->pdo->prepare(
                'INSERT INTO order_items (order_id, book_id, price, quantity)
                 VALUES (:order_id, :book_id, :price, :quantity)'
            );

            $stockStatement = $this->pdo->prepare(
                'UPDATE books SET stock = stock - :quantity WHERE id = :id'
            );

            foreach ($preparedItems as $item) {
                $itemStatement->execute([
                    'order_id' => $orderId,
                    'book_id' => $item['book_id'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                ]);

                $stockStatement->execute([
                    'quantity' => $item['quantity'],
                    'id' => $item['book_id'],
                ]);
            }

            $this->pdo->commit();

            return $orderId;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function getByUser(int $userId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT o.*,
                    COALESCE((
                        SELECT SUM(oi.quantity)
                        FROM order_items AS oi
                        WHERE oi.order_id = o.id
                    ), 0) AS items_count
             FROM orders AS o
             WHERE o.user_id = :user_id
             ORDER BY o.created_at DESC, o.id DESC'
        );
        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT o.*, u.name AS user_name, u.email AS user_email
             FROM orders AS o
             JOIN users AS u ON u.id = o.user_id
             WHERE o.id = :id'
        );
        $statement->execute(['id' => $id]);

        return $statement->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function getByIdForUser(int $id, int $userId): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT o.*, u.name AS user_name, u.email AS user_email
             FROM orders AS o
             JOIN users AS u ON u.id = o.user_id
             WHERE o.id = :id AND o.user_id = :user_id'
        );
        $statement->execute([
            'id' => $id,
            'user_id' => $userId,
        ]);

        return $statement->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function getItems(int $orderId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT oi.id, oi.price, oi.quantity,
                    (oi.price * oi.quantity) AS subtotal,
                    b.id AS book_id, b.name AS book_name, b.image,
                    a.name AS author_name
             FROM order_items AS oi
             JOIN books AS b ON b.id = oi.book_id
             JOIN authors AS a ON a.id = b.author_id
             WHERE oi.order_id = :order_id
             ORDER BY oi.id ASC'
        );
        $statement->execute(['order_id' => $orderId]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function track(int $orderId, string $email): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT o.*
             FROM orders AS o
             JOIN users AS u ON u.id = o.user_id
             WHERE o.id = :order_id AND u.email = :email'
        );
        $statement->execute([
            'order_id' => $orderId,
            'email' => $email,
        ]);

        return $statement->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function getAll(): array
    {
        $statement = $this->pdo->prepare(
            'SELECT o.*, u.name AS user_name, u.email AS user_email,
                    COALESCE((
                        SELECT SUM(oi.quantity)
                        FROM order_items AS oi
                        WHERE oi.order_id = o.id
                    ), 0) AS items_count
             FROM orders AS o
             JOIN users AS u ON u.id = o.user_id
             ORDER BY o.created_at DESC, o.id DESC'
        );
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus(int $id, string $status): bool
    {
        if (!in_array($status, ['pending', 'shipped', 'delivered', 'cancelled'], true)) {
            return false;
        }

        $statement = $this->pdo->prepare(
            'UPDATE orders SET status = :status WHERE id = :id'
        );

        return $statement->execute([
            'id' => $id,
            'status' => $status,
        ]);
    }

    public function countAll(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
    }

    public function countByStatus(string $status): int
    {
        $statement = $this->pdo->prepare(
            'SELECT COUNT(*) FROM orders WHERE status = :status'
        );
        $statement->execute(['status' => $status]);

        return (int) $statement->fetchColumn();
    }

    public function totalRevenue(): float
    {
        return (float) $this->pdo->query(
            "SELECT COALESCE(SUM(total_price), 0) FROM orders WHERE status <> 'cancelled'"
        )->fetchColumn();
    }

    public static function statusLabel(string $status): string
    {
        $labels = [
            'pending' => 'قيد الانتظار',
            'shipped' => 'تم الشحن',
            'delivered' => 'تم التسليم',
            'cancelled' => 'ملغي',
        ];

        return $labels[$status] ?? $status;
    }

    public static function paymentLabel(string $method): string
    {
        $labels = [
            'cash_on_delivery' => 'الدفع عند الاستلام',
            'card' => 'بطاقة بنكية',
        ];

        return $labels[$method] ?? $method;
    }
}
