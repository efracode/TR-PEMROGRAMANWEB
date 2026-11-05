CREATE DATABASE IF NOT EXISTS `tr_pemrogramanweb`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE `tr_pemrogramanweb`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `transaction_items`, `stock_logs`, `transactions`, `products`, `categories`, `sessions`, `password_reset_tokens`, `users`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `users` (
    `id` bigint unsigned NOT NULL AUTO_INCREMENT,
    `name` varchar(255) NOT NULL,
    `email` varchar(255) NOT NULL,
    `email_verified_at` timestamp NULL,
    `password` varchar(255) NOT NULL,
    `role` enum('admin','kasir') NOT NULL DEFAULT 'kasir',
    `remember_token` varchar(100) NULL,
    `created_at` timestamp NULL,
    `updated_at` timestamp NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
    `id` varchar(255) NOT NULL,
    `user_id` bigint unsigned NULL,
    `ip_address` varchar(45) NULL,
    `user_agent` text NULL,
    `payload` longtext NOT NULL,
    `last_activity` int NOT NULL,
    PRIMARY KEY (`id`),
    KEY `sessions_user_id_index` (`user_id`),
    KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `categories` (
    `id` bigint unsigned NOT NULL AUTO_INCREMENT,
    `name` varchar(255) NOT NULL,
    `created_at` timestamp NULL,
    `updated_at` timestamp NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `categories_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `products` (
    `id` bigint unsigned NOT NULL AUTO_INCREMENT,
    `category_id` bigint unsigned NOT NULL,
    `name` varchar(255) NOT NULL,
    `sku` varchar(255) NOT NULL,
    `price` decimal(12,2) NOT NULL,
    `stock` int unsigned NOT NULL DEFAULT 0,
    `min_stock` int unsigned NOT NULL DEFAULT 0,
    `created_at` timestamp NULL,
    `updated_at` timestamp NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `products_sku_unique` (`sku`),
    CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `stock_logs` (
    `id` bigint unsigned NOT NULL AUTO_INCREMENT,
    `product_id` bigint unsigned NOT NULL,
    `user_id` bigint unsigned NOT NULL,
    `type` enum('in','out') NOT NULL,
    `qty` int unsigned NOT NULL,
    `notes` text NULL,
    `created_at` timestamp NULL,
    `updated_at` timestamp NULL,
    PRIMARY KEY (`id`),
    KEY `stock_logs_product_id_created_at_index` (`product_id`, `created_at`),
    CONSTRAINT `stock_logs_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `stock_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `transactions` (
    `id` bigint unsigned NOT NULL AUTO_INCREMENT,
    `user_id` bigint unsigned NOT NULL,
    `total` decimal(12,2) NOT NULL,
    `paid` decimal(12,2) NOT NULL,
    `change` decimal(12,2) NOT NULL,
    `notes` text NULL,
    `created_at` timestamp NULL,
    `updated_at` timestamp NULL,
    PRIMARY KEY (`id`),
    KEY `transactions_created_at_index` (`created_at`),
    CONSTRAINT `transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `transaction_items` (
    `id` bigint unsigned NOT NULL AUTO_INCREMENT,
    `transaction_id` bigint unsigned NOT NULL,
    `product_id` bigint unsigned NOT NULL,
    `qty` int unsigned NOT NULL,
    `price` decimal(12,2) NOT NULL,
    `subtotal` decimal(12,2) NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `transaction_items_transaction_id_product_id_unique` (`transaction_id`, `product_id`),
    CONSTRAINT `transaction_items_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE,
    CONSTRAINT `transaction_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`name`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
('Admin Toko', 'admin@toko.com', '$2y$12$.syAjY8VlUX1ULm.yJEUyexqV0p1aaXn7wZBTW38YLBIbUtB/sIgC', 'admin', NOW(), NOW()),
('Kasir Toko', 'kasir@toko.com', '$2y$12$.syAjY8VlUX1ULm.yJEUyexqV0p1aaXn7wZBTW38YLBIbUtB/sIgC', 'kasir', NOW(), NOW());

INSERT INTO `categories` (`name`, `created_at`, `updated_at`) VALUES
('Makanan', NOW(), NOW()), ('Minuman', NOW(), NOW()), ('Sembako', NOW(), NOW());

INSERT INTO `products` (`category_id`, `name`, `sku`, `price`, `stock`, `min_stock`, `created_at`, `updated_at`)
SELECT c.id, p.name, p.sku, p.price, p.stock, p.min_stock, NOW(), NOW()
FROM (SELECT 'Makanan' category, 'Roti Tawar' name, 'MKN-001' sku, 15000 price, 20 stock, 5 min_stock
      UNION ALL SELECT 'Minuman', 'Air Mineral 600ml', 'MNM-001', 4000, 50, 10
      UNION ALL SELECT 'Sembako', 'Beras 5kg', 'SMB-001', 75000, 10, 3) p
JOIN categories c ON c.name = p.category;
