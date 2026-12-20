-- Mavjud bazaga qo'shish uchun (bir marta phpMyAdmin > SQL da ishga tushiring)
USE telefon_dokoni;
ALTER TABLE orders
  ADD COLUMN customer_name VARCHAR(100) NULL,
  ADD COLUMN customer_phone VARCHAR(20) NULL,
  ADD COLUMN address VARCHAR(255) NULL,
  ADD COLUMN status ENUM('yangi','yetkazilmoqda','yetkazildi','bekor') NOT NULL DEFAULT 'yangi';
