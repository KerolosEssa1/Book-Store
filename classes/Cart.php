<?php

class Cart
{
    public function __construct(private PDO $pdo) {}

    private function raw(): array
    {
        $cart = $_SESSION['cart'] ?? [];

        return is_array($cart) ? $cart : [];
    }

    private function save(array $cart): void
    {
        $_SESSION['cart'] = $cart;
    }

    public function items(): array
    {
        $cart = $this->raw();

        if (empty($cart)) {
            return [];
        }

        $ids = array_values(array_filter(array_map('intval', array_keys($cart)), static fn ($id) => $id > 0));

        if (empty($ids)) {
            $this->clear();
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $statement = $this->pdo->prepare(
            'SELECT b.id, b.name AS book_name, a.name AS author_name,
                    b.price, b.image, b.stock
             FROM books AS b
             JOIN authors AS a ON a.id = b.author_id
             WHERE b.id IN (' . $placeholders . ')'
        );
        $statement->execute($ids);
        $books = $statement->fetchAll(PDO::FETCH_ASSOC);

        $items = [];
        $changed = false;

        foreach ($books as $book) {
            $bookId = (int) $book['id'];
            $stock = (int) $book['stock'];
            $quantity = (int) ($cart[$bookId] ?? 0);

            if ($quantity <= 0) {
                unset($cart[$bookId]);
                $changed = true;
                continue;
            }

            if ($stock <= 0) {
                unset($cart[$bookId]);
                $changed = true;
                continue;
            }

            if ($quantity > $stock) {
                $quantity = $stock;
                $cart[$bookId] = $quantity;
                $changed = true;
            }

            $book['quantity'] = $quantity;
            $book['subtotal'] = (float) $book['price'] * $quantity;
            $items[] = $book;
        }

        $knownIds = array_map(static fn ($book) => (int) $book['id'], $books);
        foreach (array_keys($cart) as $bookId) {
            if (!in_array((int) $bookId, $knownIds, true)) {
                unset($cart[$bookId]);
                $changed = true;
            }
        }

        if ($changed) {
            $this->save($cart);
        }

        return $items;
    }

    public function add(int $bookId, int $quantity = 1): array
    {
        $quantity = max(1, $quantity);
        $bookId = (int) $bookId;

        if ($bookId <= 0) {
            return [false, 'الكتاب غير موجود.'];
        }

        $statement = $this->pdo->prepare(
            'SELECT id, name, stock FROM books WHERE id = :id LIMIT 1'
        );
        $statement->execute(['id' => $bookId]);
        $book = $statement->fetch(PDO::FETCH_ASSOC);

        if (!$book) {
            return [false, 'الكتاب غير موجود.'];
        }

        $stock = (int) $book['stock'];
        if ($stock <= 0) {
            return [false, 'هذا الكتاب غير متوفر حالياً.'];
        }

        $cart = $this->raw();
        $current = (int) ($cart[$bookId] ?? 0);
        $newQuantity = $current + $quantity;

        if ($newQuantity > $stock) {
            return [false, 'الكمية المتاحة من هذا الكتاب هي ' . $stock . ' فقط.'];
        }

        $cart[$bookId] = $newQuantity;
        $this->save($cart);

        return [true, 'تمت إضافة الكتاب إلى السلة.'];
    }

    public function update(int $bookId, int $quantity): array
    {
        $bookId = (int) $bookId;
        $quantity = (int) $quantity;
        $cart = $this->raw();

        if (!isset($cart[$bookId])) {
            return [false, 'الكتاب غير موجود في السلة.'];
        }

        if ($quantity <= 0) {
            unset($cart[$bookId]);
            $this->save($cart);
            return [true, 'تم حذف الكتاب من السلة.'];
        }

        $statement = $this->pdo->prepare(
            'SELECT stock FROM books WHERE id = :id LIMIT 1'
        );
        $statement->execute(['id' => $bookId]);
        $stock = $statement->fetchColumn();

        if ($stock === false) {
            unset($cart[$bookId]);
            $this->save($cart);
            return [false, 'الكتاب غير موجود.'];
        }

        $stock = (int) $stock;
        if ($quantity > $stock) {
            return [false, 'الكمية المتاحة من هذا الكتاب هي ' . $stock . ' فقط.'];
        }

        $cart[$bookId] = $quantity;
        $this->save($cart);

        return [true, 'تم تحديث السلة.'];
    }

    public function remove(int $bookId): void
    {
        $cart = $this->raw();
        unset($cart[(int) $bookId]);
        $this->save($cart);
    }

    public function clear(): void
    {
        unset($_SESSION['cart']);
    }

    public function count(): int
    {
        return array_sum(array_map('intval', $this->raw()));
    }

    public function subtotal(): float
    {
        $total = 0.0;

        foreach ($this->items() as $item) {
            $total += (float) $item['subtotal'];
        }

        return $total;
    }

    public function total(): float
    {
        return $this->subtotal();
    }

    public function isEmpty(): bool
    {
        return $this->count() === 0;
    }
}
