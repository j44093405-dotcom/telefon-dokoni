-- phpMyAdmin: avval shu faylni import qiling (Import -> database.sql)
CREATE DATABASE IF NOT EXISTS telefon_dokoni CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE telefon_dokoni;

CREATE TABLE IF NOT EXISTS brands (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE,
  color VARCHAR(7) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  brand_id INT NOT NULL,
  name VARCHAR(120) NOT NULL,
  storage INT NOT NULL,
  price BIGINT NOT NULL,
  rating DECIMAL(2,1) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  FOREIGN KEY (brand_id) REFERENCES brands(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  total BIGINT NOT NULL,
  customer_name VARCHAR(100) NULL,
  customer_phone VARCHAR(20) NULL,
  address VARCHAR(255) NULL,
  status ENUM('yangi','yetkazilmoqda','yetkazildi','bekor') NOT NULL DEFAULT 'yangi',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  qty INT NOT NULL,
  price BIGINT NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id),
  FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
