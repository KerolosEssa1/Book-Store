CREATE DATABASE IF NOT EXISTS `bookstore` ;

USE `bookstore` ;

CREATE TABLE authors (
  id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(150) NOT NULL,
  PRIMARY KEY (id)
);


CREATE TABLE categories (
  id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_categories_name (name)
); 

CREATE TABLE languages (
  id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_languages_name (name)
);


CREATE TABLE books (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name        VARCHAR(200) NOT NULL,
  price       DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  image       VARCHAR(255) NULL,
  stock       INT UNSIGNED NOT NULL DEFAULT 0,
  author_id   INT UNSIGNED NOT NULL,
  category_id INT UNSIGNED NOT NULL,
  language_id INT UNSIGNED NOT NULL,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_books_author (author_id),
  KEY idx_books_category (category_id),
  KEY idx_books_language (language_id),
  CONSTRAINT fk_books_author
    FOREIGN KEY (author_id) REFERENCES authors (id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_books_category
    FOREIGN KEY (category_id) REFERENCES categories (id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_books_language
    FOREIGN KEY (language_id) REFERENCES languages (id)
    ON UPDATE CASCADE ON DELETE RESTRICT
); 






CREATE TABLE users (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name       VARCHAR(100) NOT NULL,
  email      VARCHAR(150) NOT NULL,
  password   VARCHAR(255) NOT NULL,  -- store a hash (password_hash), never plain text
  address    VARCHAR(255) NULL,
    role       ENUM('customer','admin') NOT NULL DEFAULT 'customer',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email)
); 




CREATE TABLE orders (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id     INT UNSIGNED NOT NULL,
  total_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  status      ENUM('pending','shipped','delivered','cancelled') NOT NULL DEFAULT 'pending',
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_orders_user (user_id),
  CONSTRAINT fk_orders_user
    FOREIGN KEY (user_id) REFERENCES users (id)
    ON UPDATE CASCADE ON DELETE RESTRICT
); 


CREATE TABLE order_items (
  id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
  order_id INT UNSIGNED NOT NULL,
  book_id  INT UNSIGNED NOT NULL,
  price    DECIMAL(10,2) NOT NULL,          -- book price at the time of purchase
  quantity INT UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  KEY idx_items_order (order_id),
  KEY idx_items_book (book_id),
  CONSTRAINT fk_items_order
    FOREIGN KEY (order_id) REFERENCES orders (id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_items_book
    FOREIGN KEY (book_id) REFERENCES books (id)
    ON UPDATE CASCADE ON DELETE RESTRICT
); 

