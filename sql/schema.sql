-- =====================================================
-- Уголок Мастера — Database Schema
-- MySQL 8.0+
-- =====================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- -----------------------------------------------------
-- Table: users
-- -----------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `full_name` VARCHAR(255) NOT NULL COMMENT 'ФИО',
    `username` VARCHAR(50) NOT NULL UNIQUE COMMENT 'Логин (латиница + цифры)',
    `email` VARCHAR(255) NOT NULL UNIQUE,
    `password_hash` VARCHAR(255) NOT NULL COMMENT 'Хеш пароля (password_hash)',
    `role` ENUM('buyer', 'artisan', 'admin') NOT NULL DEFAULT 'buyer',
    `is_blocked` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 = заблокирован',
    
    -- Поля для профиля ремесленника
    `workshop_name` VARCHAR(255) NULL COMMENT 'Название мастерской',
    `workshop_description` TEXT NULL COMMENT 'Описание мастерской',
    `avatar_path` VARCHAR(255) NULL COMMENT 'Путь к фото профиля',
    
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX `idx_role` (`role`),
    INDEX `idx_is_blocked` (`is_blocked`),
    INDEX `idx_username` (`username`),
    INDEX `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table: categories
-- -----------------------------------------------------
DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL UNIQUE COMMENT 'URL-friendly имя',
    `description` TEXT NULL,
    `parent_id` INT UNSIGNED NULL COMMENT 'Для вложенных категорий',
    `sort_order` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX `idx_parent` (`parent_id`),
    INDEX `idx_slug` (`slug`),
    INDEX `idx_sort` (`sort_order`),
    
    FOREIGN KEY (`parent_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table: products
-- -----------------------------------------------------
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `artisan_id` INT UNSIGNED NOT NULL COMMENT 'ID ремесленника-владельца',
    `category_id` INT UNSIGNED NOT NULL,
    
    `name` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL,
    `description` TEXT NOT NULL,
    `price` DECIMAL(10, 2) NOT NULL COMMENT 'Цена в рублях',
    `quantity` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Количество на складе',
    
    -- Характеристики
    `material` VARCHAR(255) NULL COMMENT 'Материал',
    `dimensions` VARCHAR(100) NULL COMMENT 'Размеры',
    `weight` VARCHAR(50) NULL COMMENT 'Вес',
    
    -- Метаданные
    `is_visible` TINYINT(1) NOT NULL DEFAULT 1 COMMENT '0 = скрыт админом',
    `views_count` INT UNSIGNED NOT NULL DEFAULT 0,
    
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX `idx_artisan` (`artisan_id`),
    INDEX `idx_category` (`category_id`),
    INDEX `idx_price` (`price`),
    INDEX `idx_created` (`created_at`),
    INDEX `idx_visible_quantity` (`is_visible`, `quantity`),
    INDEX `idx_name` (`name`),
    INDEX `idx_slug` (`slug`),
    
    FOREIGN KEY (`artisan_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table: product_images
-- -----------------------------------------------------
DROP TABLE IF EXISTS `product_images`;
CREATE TABLE `product_images` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `product_id` INT UNSIGNED NOT NULL,
    `file_path` VARCHAR(255) NOT NULL,
    `is_main` TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Главное фото',
    `sort_order` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX `idx_product` (`product_id`),
    INDEX `idx_main` (`product_id`, `is_main`),
    
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table: orders
-- -----------------------------------------------------
DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `buyer_id` INT UNSIGNED NOT NULL,
    
    `status` ENUM('new', 'processing', 'shipped', 'delivered', 'cancelled') 
        NOT NULL DEFAULT 'new',
    
    `total_amount` DECIMAL(10, 2) NOT NULL,
    
    -- Данные доставки (снапшот на момент заказа)
    `delivery_address` TEXT NOT NULL,
    `contact_phone` VARCHAR(20) NOT NULL,
    
    `notes` TEXT NULL COMMENT 'Комментарий к заказу',
    
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX `idx_buyer` (`buyer_id`),
    INDEX `idx_status` (`status`),
    INDEX `idx_created` (`created_at`),
    
    FOREIGN KEY (`buyer_id`) REFERENCES `users`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table: order_items
-- -----------------------------------------------------
DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `order_id` INT UNSIGNED NOT NULL,
    `product_id` INT UNSIGNED NOT NULL,
    `artisan_id` INT UNSIGNED NOT NULL COMMENT 'Для быстрой фильтрации заказов ремесленника',
    
    `quantity` INT UNSIGNED NOT NULL,
    `price_at_order` DECIMAL(10, 2) NOT NULL COMMENT 'Цена на момент заказа',
    
    -- Статус позиции (ремесленник управляет своими позициями)
    `item_status` ENUM('new', 'processing', 'shipped', 'delivered') 
        NOT NULL DEFAULT 'new',
    
    INDEX `idx_order` (`order_id`),
    INDEX `idx_product` (`product_id`),
    INDEX `idx_artisan` (`artisan_id`),
    INDEX `idx_artisan_status` (`artisan_id`, `item_status`),
    
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`artisan_id`) REFERENCES `users`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table: reviews
-- -----------------------------------------------------
DROP TABLE IF EXISTS `reviews`;
CREATE TABLE `reviews` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `product_id` INT UNSIGNED NOT NULL,
    `buyer_id` INT UNSIGNED NOT NULL,
    `order_item_id` INT UNSIGNED NOT NULL COMMENT 'Связь с конкретной покупкой',
    
    `rating` TINYINT UNSIGNED NOT NULL COMMENT '1-5',
    `comment` TEXT NULL,
    
    `is_visible` TINYINT(1) NOT NULL DEFAULT 1 COMMENT '0 = скрыт админом',
    
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX `idx_product` (`product_id`),
    INDEX `idx_buyer` (`buyer_id`),
    INDEX `idx_rating` (`rating`),
    INDEX `idx_visible` (`is_visible`),
    
    UNIQUE KEY `unique_review` (`order_item_id`),
    
    CONSTRAINT `chk_rating` CHECK (`rating` >= 1 AND `rating` <= 5),
    
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`buyer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`order_item_id`) REFERENCES `order_items`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table: cart
-- -----------------------------------------------------
DROP TABLE IF EXISTS `cart`;
CREATE TABLE `cart` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NOT NULL,
    `product_id` INT UNSIGNED NOT NULL,
    `quantity` INT UNSIGNED NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX `idx_user` (`user_id`),
    INDEX `idx_product` (`product_id`),
    
    UNIQUE KEY `unique_user_product` (`user_id`, `product_id`),
    
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- View: v_products_with_rating
-- -----------------------------------------------------
DROP VIEW IF EXISTS `v_products_with_rating`;
CREATE VIEW `v_products_with_rating` AS
SELECT 
    p.*,
    COALESCE(AVG(r.rating), 0) AS avg_rating,
    COUNT(r.id) AS reviews_count,
    u.workshop_name AS artisan_name,
    u.full_name AS artisan_full_name,
    c.name AS category_name,
    c.slug AS category_slug,
    (SELECT file_path FROM product_images pi 
     WHERE pi.product_id = p.id AND pi.is_main = 1 LIMIT 1) AS main_image
FROM products p
LEFT JOIN reviews r ON p.id = r.product_id AND r.is_visible = 1
LEFT JOIN users u ON p.artisan_id = u.id
LEFT JOIN categories c ON p.category_id = c.id
WHERE p.is_visible = 1
GROUP BY p.id;

-- -----------------------------------------------------
-- Default Admin User
-- Password: admin00
-- -----------------------------------------------------
INSERT INTO `users` (`full_name`, `username`, `email`, `password_hash`, `role`) VALUES
('Администратор', 'admin', 'admin@ugolok-mastera.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- -----------------------------------------------------
-- Default Categories
-- -----------------------------------------------------
INSERT INTO `categories` (`name`, `slug`, `description`, `sort_order`) VALUES
('Керамика', 'keramika', 'Изделия из глины и керамики', 1),
('Текстиль', 'tekstil', 'Ткани, вышивка, вязаные изделия', 2),
('Дерево', 'derevo', 'Изделия из дерева', 3),
('Украшения', 'ukrasheniya', 'Бижутерия и авторские украшения', 4),
('Кожа', 'kozha', 'Изделия из натуральной кожи', 5),
('Свечи и ароматы', 'svechi-i-aromaty', 'Свечи ручной работы, аромадиффузоры', 6),
('Живопись', 'zhivopis', 'Картины и художественные работы', 7),
('Игрушки', 'igrushki', 'Авторские игрушки и куклы', 8);

SET FOREIGN_KEY_CHECKS = 1;
