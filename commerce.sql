-- Create and use the database
CREATE DATABASE IF NOT EXISTS ecommerce_db;
USE ecommerce_db;

-- Drop tables if they exist (to prevent errors during testing)
DROP TABLE IF EXISTS carts;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS users;

-- Table: users
CREATE TABLE users (
  id_user INT(11) NOT NULL AUTO_INCREMENT,
  username VARCHAR(50) DEFAULT NULL,
  password VARCHAR(255) DEFAULT NULL,
  email VARCHAR(100) DEFAULT NULL,
  PRIMARY KEY (id_user)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: products
CREATE TABLE products (
  id_product INT(11) NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) DEFAULT NULL,
  price DECIMAL(10,2) DEFAULT NULL,
  description TEXT DEFAULT NULL,
  image_url VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (id_product)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: orders
CREATE TABLE orders (
  id_order INT(11) NOT NULL AUTO_INCREMENT,
  id_user INT(11) DEFAULT NULL,
  total_price DECIMAL(10,2) DEFAULT NULL,
  order_date DATETIME DEFAULT NULL,
  PRIMARY KEY (id_order),
  FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: order_items
CREATE TABLE order_items (
  id_order_item INT(11) NOT NULL AUTO_INCREMENT,
  id_order INT(11) DEFAULT NULL,
  id_product INT(11) DEFAULT NULL,
  quantity INT(11) DEFAULT NULL,
  price DECIMAL(10,2) DEFAULT NULL,
  PRIMARY KEY (id_order_item),
  FOREIGN KEY (id_order) REFERENCES orders(id_order) ON DELETE CASCADE,
  FOREIGN KEY (id_product) REFERENCES products(id_product) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table: carts
CREATE TABLE carts (
  id_cart INT(11) NOT NULL AUTO_INCREMENT,
  id_user INT(11) DEFAULT NULL,
  id_product INT(11) DEFAULT NULL,
  quantity INT(11) DEFAULT NULL,
  PRIMARY KEY (id_cart),
  FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE,
  FOREIGN KEY (id_product) REFERENCES products(id_product) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Sample user data
INSERT INTO users (id_user, username, password, email) VALUES
(1, '', '$2y$10$wwZms37DARWbM8Coai2ocewUwx01YKU0ZI4jlmgMTuPxRNKv7y13y', 'maulaya@gmail.com');

-- Optional: Reset AUTO_INCREMENT to 2 if needed
ALTER TABLE users AUTO_INCREMENT = 2;
