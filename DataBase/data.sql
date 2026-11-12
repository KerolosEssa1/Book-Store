
USE bookstore;

-- 1. Authors
INSERT INTO authors (name) VALUES
('Ahmed Khaled Tawfik'),
('Naguib Mahfouz'),
('Dan Brown'),
('Robert Kiyosaki'),
('George Orwell');

-- 2. Categories
INSERT IGNORE INTO categories (name) VALUES
('Programming'),
('Science Fiction'),
('Mystery'),
('Business'),
('Self Development'),
('History');


-- 3. Languages
INSERT IGNORE INTO languages (name) VALUES
('Arabic'),
('English'),
('French'),
('German');

-- 4. Books
INSERT INTO books
(name, price, image, stock, author_id, category_id, language_id)
VALUES
('PHP for Beginners', 250.00, 'php.jpg', 20, 1, 1, 2),
('Laravel Mastery', 350.00, 'laravel.jpg', 15, 1, 1, 2),
('JavaScript Essentials', 200.00, 'javascript.jpg', 30, 1, 1, 2),
('HTML and CSS Guide', 150.00, 'html-css.jpg', 25, 1, 1, 2),
('The Blue Elephant', 180.00, 'blue-elephant.jpg', 12, 1, 3, 1),
('Utopia', 120.00, 'utopia.jpg', 18, 1, 2, 1),
('Palace Walk', 220.00, 'palace-walk.jpg', 10, 2, 6, 1),
('The Thief and the Dogs', 160.00, 'thief-dogs.jpg', 14, 2, 3, 1),
('The Da Vinci Code', 300.00, 'da-vinci.jpg', 20, 3, 3, 2),
('Angels and Demons', 280.00, 'angels-demons.jpg', 16, 3, 3, 2),
('Rich Dad Poor Dad', 190.00, 'rich-dad.jpg', 25, 4, 4, 2),
('Cashflow Quadrant', 230.00, 'cashflow.jpg', 11, 4, 4, 2),
('1984', 170.00, '1984.jpg', 22, 5, 2, 2),
('Animal Farm', 140.00, 'animal-farm.jpg', 19, 5, 2, 2),
('Homage to Catalonia', 210.00, 'catalonia.jpg', 8, 5, 6, 2);

-- 5. Users
-- Passwords here are demo placeholders, not real login hashes.
INSERT IGNORE INTO users (name, email, password, address) VALUES
('Omar Hassan', 'omar@example.com', 'demo_hash_001', 'Cairo'),
('Sara Mohamed', 'sara@example.com', 'demo_hash_002', 'Giza'),
('Ali Ahmed', 'ali@example.com', 'demo_hash_003', 'Alexandria'),
('Mariam Adel', 'mariam@example.com', 'demo_hash_004', 'Mansoura'),
('Youssef Samir', 'youssef@example.com', 'demo_hash_005', 'Tanta');

-- 6. Orders
INSERT INTO orders (user_id, total_price, status) VALUES
(1, 600.00, 'pending'),
(2, 480.00, 'shipped'),
(3, 350.00, 'delivered'),
(1, 280.00, 'delivered'),
(4, 520.00, 'pending'),
(5, 310.00, 'cancelled'),
(2, 420.00, 'shipped'),
(3, 190.00, 'pending');

-- 7. Order Items
INSERT INTO order_items (order_id, book_id, price, quantity) VALUES
(1, 1, 250.00, 1),
(1, 2, 350.00, 1),
(2, 5, 180.00, 1),
(2, 6, 120.00, 1),
(2, 3, 200.00, 1),
(3, 11, 190.00, 1),
(3, 12, 160.00, 1),
(4, 10, 280.00, 1),
(5, 9, 300.00, 1),
(5, 8, 220.00, 1),
(6, 14, 140.00, 1),
(6, 13, 170.00, 1);



UPDATE books
SET image = 'book.jpg' WHERE name = 'PHP for Beginners';


SELECT id, name, image
FROM books;



INSERT INTO users (name, email, password, address, role)
VALUES (
    'Store Admin',
    'admin@admin.com',
    '$2y$10$DMkbFVYJBI6rRAoMsGkw6.7YuN/jo/zve48U8Zg55mdYDlZl4d9n.',
    NULL,
    'admin'
);