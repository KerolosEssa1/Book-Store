
USE `bookstore`;

-- 1. UPDATE ORDERS TABLE
ALTER TABLE orders
    ADD COLUMN shipping_address VARCHAR(255) DEFAULT NULL,
    ADD COLUMN phone VARCHAR(30) DEFAULT NULL,
    ADD COLUMN payment_method VARCHAR(50) NOT NULL DEFAULT 'cash_on_delivery',
    ADD COLUMN notes TEXT DEFAULT NULL;


-- 2. CREATE FAVOURITES TABLE
CREATE TABLE favourites (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    book_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    UNIQUE KEY uq_favourites_user_book (user_id, book_id),
    KEY idx_favourites_book (book_id),

    CONSTRAINT fk_favourites_book
        FOREIGN KEY (book_id) REFERENCES books (id)
        ON DELETE CASCADE ON UPDATE CASCADE,

    CONSTRAINT fk_favourites_user
        FOREIGN KEY (user_id) REFERENCES users (id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- 3. CREATE CONTACT MESSAGES TABLE
CREATE TABLE contact_messages (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(150) NOT NULL,
    reason VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- 4. CREATE NEWSLETTER SUBSCRIBERS TABLE
CREATE TABLE newsletter_subscribers (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    email VARCHAR(150) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    UNIQUE KEY uq_newsletter_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
