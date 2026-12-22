-- ==========================================================
-- Bộ dữ liệu MÔ PHỎNG để luyện SQL phần 25 (SUM, AVG, GROUP BY, JOIN...)
-- Tất cả dữ liệu đều là GIẢ, chỉ dùng để học.
-- Mật khẩu của mọi tài khoản trong tbl_users: 123456 (đã băm bằng password_hash)
-- Cách dùng: phpMyAdmin → Import → chọn file này → Import
-- LƯU Ý: file sẽ XÓA rồi tạo lại 6 bảng tbl_* bên dưới (không đụng tới products, users...)
-- ==========================================================

CREATE DATABASE IF NOT EXISTS `mini_shop` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `mini_shop`;
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `tbl_comments`;
DROP TABLE IF EXISTS `tbl_order_items`;
DROP TABLE IF EXISTS `tbl_orders`;
DROP TABLE IF EXISTS `tbl_products`;
DROP TABLE IF EXISTS `tbl_categories`;
DROP TABLE IF EXISTS `tbl_users`;
SET FOREIGN_KEY_CHECKS = 1;

-- 1) Người dùng / khách hàng
CREATE TABLE `tbl_users` (
    `user_id`    INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `username`   VARCHAR(50)  NOT NULL UNIQUE,
    `fullname`   VARCHAR(100) NOT NULL,
    `email`      VARCHAR(100) NOT NULL,
    `age`        TINYINT UNSIGNED NOT NULL,
    `gender`     ENUM('male','female') NOT NULL,
    `city`       VARCHAR(50)  NOT NULL,
    `password`   VARCHAR(255) NOT NULL,
    `earn`       INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Thu nhập, đơn vị $',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2) Danh mục sản phẩm
CREATE TABLE `tbl_categories` (
    `cat_id`      INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `cat_name`    VARCHAR(100) NOT NULL,
    `description` VARCHAR(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3) Sản phẩm (mỗi sản phẩm thuộc 1 danh mục)
CREATE TABLE `tbl_products` (
    `product_id`   INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `product_name` VARCHAR(150) NOT NULL,
    `cat_id`       INT UNSIGNED NOT NULL,
    `price`        INT UNSIGNED NOT NULL COMMENT 'Giá bán, đơn vị đồng',
    `stock`        INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Số lượng tồn kho',
    `created_at`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_products_cat` FOREIGN KEY (`cat_id`) REFERENCES `tbl_categories`(`cat_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4) Đơn hàng (mỗi đơn của 1 người dùng)
CREATE TABLE `tbl_orders` (
    `order_id`       INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `user_id`        INT UNSIGNED NOT NULL,
    `order_date`     DATETIME NOT NULL,
    `status`         ENUM('pending','shipping','completed','cancelled') NOT NULL DEFAULT 'pending',
    `payment_method` ENUM('cod','bank') NOT NULL DEFAULT 'cod',
    CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `tbl_users`(`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5) Chi tiết đơn hàng (1 đơn có nhiều sản phẩm)
CREATE TABLE `tbl_order_items` (
    `item_id`    INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `order_id`   INT UNSIGNED NOT NULL,
    `product_id` INT UNSIGNED NOT NULL,
    `qty`        INT UNSIGNED NOT NULL,
    `unit_price` INT UNSIGNED NOT NULL COMMENT 'Giá tại thời điểm mua',
    CONSTRAINT `fk_items_order`   FOREIGN KEY (`order_id`)   REFERENCES `tbl_orders`(`order_id`),
    CONSTRAINT `fk_items_product` FOREIGN KEY (`product_id`) REFERENCES `tbl_products`(`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6) Bình luận / đánh giá sản phẩm
CREATE TABLE `tbl_comments` (
    `comment_id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `user_id`    INT UNSIGNED NOT NULL,
    `product_id` INT UNSIGNED NOT NULL,
    `rating`     TINYINT UNSIGNED NOT NULL COMMENT 'Số sao, từ 1 đến 5',
    `content`    VARCHAR(255) NOT NULL,
    `created_at` DATETIME NOT NULL,
    CONSTRAINT `fk_comments_user`    FOREIGN KEY (`user_id`)    REFERENCES `tbl_users`(`user_id`),
    CONSTRAINT `fk_comments_product` FOREIGN KEY (`product_id`) REFERENCES `tbl_products`(`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_users` (`user_id`,`username`,`fullname`,`email`,`age`,`gender`,`city`,`password`,`earn`,`created_at`) VALUES
(1, 'hoangson', 'Hoàng Sơn', 'hoangson@example.com', 25, 'male', 'Hà Nội', '$2y$10$5ByKa/Cne1gjXh9pycekpuJzjMNFEyM/Wt8WbJ24dJ2d0vaS0HGAS', 16, '2026-01-01 09:00:00'),
(2, 'hongnhung', 'Hồng Nhung', 'hongnhung@example.com', 35, 'female', 'Hồ Chí Minh', '$2y$10$M6DiQak1T.HYPh3P9.gbx.bHIbjt6g35FGr7u9TRP6dfj2eFsgXlK', 67, '2026-01-03 09:07:00'),
(3, 'trungthanh', 'Nguyễn Trung Thành', 'trungthanh@example.com', 18, 'male', 'Đà Nẵng', '$2y$10$SW3IiG8vNQ0dF2/s6tExpuEqHp82hvxFqrc0omYuz6D0qK6OKTSh2', 200, '2026-01-05 09:14:00'),
(4, 'quocvuong', 'Bùi Quốc Vương', 'quocvuong@example.com', 26, 'male', 'Hà Nội', '$2y$10$eDrY1gzBD.N/E6RH1kP/xuUWuD56dkWaUs56vE4tDp6oS2PktE7Fi', 1000, '2026-02-07 09:21:00'),
(5, 'tranghang', 'Trần Thị Hằng', 'tranghang@example.com', 27, 'female', 'Hải Phòng', '$2y$10$sYYZ3xeHGC6rEmOJKB9sFOXpDsXgqVyq9/MAbBMRywrbmPaQOBHni', 456, '2026-02-09 09:28:00'),
(6, 'phanhue', 'Phan Thị Huệ', 'phanhue@example.com', 35, 'female', 'Huế', '$2y$10$Sak8sijwA6QdEP//xRfVA.AXVML5sDU/9Itomyqp8KlLa1PsJeDm2', 67, '2026-02-11 09:35:00'),
(7, 'haiyen', 'Chu Hải Yến', 'haiyen@example.com', 22, 'female', 'Hà Nội', '$2y$10$ntZ4OmRFD92YbeSsIKeUJuib56YCNV/HCnp8C4flVvKjgakEjyOW6', 12, '2026-03-13 09:42:00'),
(8, 'vanthang', 'Nguyễn Văn Thắng', 'vanthang@example.com', 27, 'male', 'Cần Thơ', '$2y$10$o9UIXkDJPC31GYoHOxE/KuCXr.ue.Jvfe48alOmowmYb7TmjPhtYW', 34, '2026-03-15 09:49:00'),
(9, 'nguyenphat', 'Phạm Nguyên Phát', 'nguyenphat@example.com', 29, 'male', 'Hồ Chí Minh', '$2y$10$iSDIXtEoZQRQKE3kM8jt.OY22ppi46n3AH64jYf5RzIGNy5G4/QrW', 56, '2026-03-17 09:56:00'),
(10, 'minhnha', 'Phạm Trần Minh Nhã', 'minhnha@example.com', 45, 'male', 'Đà Nẵng', '$2y$10$xQ/OhkjorWsd5fYxKAaweer9U0lMDl9u.KTfhiwjEFUkIX/L8ouO2', 300, '2026-04-19 09:03:00'),
(11, 'thuha', 'Nguyễn Thu Hà', 'thuha@example.com', 35, 'female', 'Hà Nội', '$2y$10$0TVDVx6WiB8X9FHm6cqWF.KLoZmv6x3zoacG2vow.rGKiGCshy6u.', 150, '2026-04-21 09:10:00'),
(12, 'kimhang', 'Lê Kim Hằng', 'kimhang@example.com', 26, 'female', 'Hồ Chí Minh', '$2y$10$OSVrKaqxNu.zEBZWD79FeO7ZOZk5yb4.CtX/ZskzH6fi3gtaINH4W', 89, '2026-04-23 09:17:00'),
(13, 'ducanh', 'Đỗ Đức Anh', 'ducanh@example.com', 31, 'male', 'Hải Phòng', '$2y$10$Woo40GppvHP0n/eVYh24WOB8d8M3QXl/fMWkjCSqxlxT8y1/memem', 520, '2026-05-25 09:24:00'),
(14, 'ngoclan', 'Vũ Ngọc Lan', 'ngoclan@example.com', 24, 'female', 'Huế', '$2y$10$mMM1s4Ou.V2FNpRgGR6OzuvMliIUxjBvEucJ9vLSrwyM.URpv4IaG', 75, '2026-05-27 09:31:00'),
(15, 'quanghuy', 'Trịnh Quang Huy', 'quanghuy@example.com', 40, 'male', 'Hà Nội', '$2y$10$uToF2cyzDyTVwVz7mUZ1z.wJCe2axoBpg8JYuZrSW7DaWIM3wb.Cq', 640, '2026-05-01 09:38:00');

INSERT INTO `tbl_categories` (`cat_id`,`cat_name`,`description`) VALUES
(1, 'Nước ngọt', 'Nước giải khát có ga và không ga'),
(2, 'Bia', 'Các loại bia lon, bia chai'),
(3, 'Trà', 'Trà đóng chai'),
(4, 'Cà phê', 'Cà phê pha sẵn, cà phê lon'),
(5, 'Sữa', 'Sữa tươi, sữa hạt'),
(6, 'Nước suối', 'Nước khoáng, nước tinh khiết'),
(7, 'Rượu vang', 'Danh mục mới, chưa có sản phẩm nào');

INSERT INTO `tbl_products` (`product_id`,`product_name`,`cat_id`,`price`,`stock`,`created_at`) VALUES
(1, 'Coca-Cola lon 320ml', 1, 10000, 120, '2026-01-01 08:00:00'),
(2, 'Pepsi lon 320ml', 1, 10000, 95, '2026-01-01 08:00:00'),
(3, '7Up lon 320ml', 1, 10000, 80, '2026-01-01 08:00:00'),
(4, 'Sting dâu 330ml', 1, 12000, 150, '2026-01-01 08:00:00'),
(5, 'Red Bull Thái 250ml', 1, 15000, 60, '2026-01-01 08:00:00'),
(6, 'Monster Energy Ultra', 1, 35000, 25, '2026-01-01 08:00:00'),
(7, 'Nước cam Twister 455ml', 1, 12000, 70, '2026-01-01 08:00:00'),
(8, 'Bia Hà Nội lon 330ml', 2, 15000, 200, '2026-01-01 08:00:00'),
(9, 'Bia Saigon Special 330ml', 2, 19000, 180, '2026-01-01 08:00:00'),
(10, 'Bia Tiger lon 330ml', 2, 20000, 160, '2026-01-01 08:00:00'),
(11, 'Bia Heineken lon 330ml', 2, 24000, 90, '2026-01-01 08:00:00'),
(12, 'Trà xanh Không Độ 455ml', 3, 11000, 110, '2026-01-01 08:00:00'),
(13, 'Trà Ô Long Tea+ 450ml', 3, 12000, 85, '2026-01-01 08:00:00'),
(14, 'C2 hương chanh 455ml', 3, 9000, 130, '2026-01-01 08:00:00'),
(15, 'Trà đào Cozy 450ml', 3, 13000, 0, '2026-01-01 08:00:00'),
(16, 'Cà phê sữa Highlands lon 235ml', 4, 18000, 75, '2026-01-01 08:00:00'),
(17, 'Nescafé cà phê sữa đá 180ml', 4, 15000, 90, '2026-01-01 08:00:00'),
(18, 'Cà phê đen G7 lon', 4, 14000, 40, '2026-01-01 08:00:00'),
(19, 'Sữa tươi Vinamilk 180ml', 5, 8000, 250, '2026-01-01 08:00:00'),
(20, 'Sữa đậu nành Fami 200ml', 5, 6500, 220, '2026-01-01 08:00:00'),
(21, 'Sữa hạt óc chó TH 180ml', 5, 16000, 55, '2026-01-01 08:00:00'),
(22, 'Lavie 500ml', 6, 6000, 300, '2026-01-01 08:00:00'),
(23, 'Aquafina 500ml', 6, 6000, 280, '2026-01-01 08:00:00'),
(24, 'Revive chanh muối 390ml', 6, 12000, 100, '2026-01-01 08:00:00'),
(25, 'Nước khoáng Vĩnh Hảo 500ml', 6, 7000, 0, '2026-01-01 08:00:00');

INSERT INTO `tbl_orders` (`order_id`,`user_id`,`order_date`,`status`,`payment_method`) VALUES
(1, 3, '2026-01-01 08:21:00', 'completed', 'bank'),
(2, 1, '2026-01-20 12:19:00', 'completed', 'cod'),
(3, 10, '2026-01-22 09:51:00', 'shipping', 'bank'),
(4, 13, '2026-01-22 17:23:00', 'completed', 'bank'),
(5, 8, '2026-01-23 09:22:00', 'completed', 'cod'),
(6, 10, '2026-02-12 09:29:00', 'cancelled', 'cod'),
(7, 4, '2026-02-14 08:55:00', 'completed', 'cod'),
(8, 12, '2026-02-19 09:10:00', 'completed', 'bank'),
(9, 7, '2026-02-19 16:33:00', 'completed', 'bank'),
(10, 11, '2026-03-02 14:20:00', 'completed', 'cod'),
(11, 9, '2026-03-03 17:27:00', 'cancelled', 'cod'),
(12, 8, '2026-03-25 11:50:00', 'completed', 'cod'),
(13, 10, '2026-04-02 08:08:00', 'completed', 'bank'),
(14, 10, '2026-04-03 09:46:00', 'pending', 'bank'),
(15, 10, '2026-04-26 15:15:00', 'completed', 'bank'),
(16, 8, '2026-05-12 16:15:00', 'cancelled', 'cod'),
(17, 7, '2026-05-14 18:45:00', 'completed', 'cod'),
(18, 5, '2026-05-18 16:22:00', 'completed', 'cod'),
(19, 7, '2026-06-10 21:12:00', 'completed', 'cod'),
(20, 12, '2026-06-24 19:38:00', 'completed', 'bank'),
(21, 11, '2026-07-01 11:31:00', 'cancelled', 'bank'),
(22, 9, '2026-07-01 20:08:00', 'cancelled', 'cod'),
(23, 13, '2026-07-02 21:56:00', 'pending', 'cod'),
(24, 5, '2026-07-11 08:25:00', 'completed', 'bank'),
(25, 9, '2026-07-25 17:18:00', 'completed', 'bank'),
(26, 8, '2026-08-08 21:07:00', 'cancelled', 'bank'),
(27, 8, '2026-08-13 10:05:00', 'pending', 'cod'),
(28, 3, '2026-08-19 08:03:00', 'completed', 'bank'),
(29, 6, '2026-08-20 11:41:00', 'completed', 'bank'),
(30, 8, '2026-08-21 08:10:00', 'cancelled', 'bank'),
(31, 10, '2026-08-22 19:43:00', 'completed', 'cod'),
(32, 13, '2026-08-25 18:56:00', 'completed', 'bank'),
(33, 5, '2026-09-20 12:05:00', 'completed', 'cod'),
(34, 4, '2026-09-25 15:23:00', 'cancelled', 'cod'),
(35, 7, '2026-10-02 16:05:00', 'pending', 'bank'),
(36, 6, '2026-11-03 13:22:00', 'cancelled', 'cod'),
(37, 7, '2026-11-06 14:09:00', 'pending', 'cod'),
(38, 8, '2026-11-12 11:29:00', 'completed', 'bank'),
(39, 12, '2026-11-14 08:59:00', 'completed', 'cod'),
(40, 3, '2026-11-18 14:44:00', 'completed', 'cod');

INSERT INTO `tbl_order_items` (`item_id`,`order_id`,`product_id`,`qty`,`unit_price`) VALUES
(1, 1, 6, 1, 35000),
(2, 1, 5, 5, 15000),
(3, 2, 8, 6, 15000),
(4, 2, 11, 6, 24000),
(5, 3, 16, 2, 18000),
(6, 3, 5, 2, 15000),
(7, 4, 20, 2, 6500),
(8, 5, 13, 6, 12000),
(9, 5, 3, 4, 10000),
(10, 5, 19, 5, 8000),
(11, 6, 17, 4, 15000),
(12, 6, 11, 6, 24000),
(13, 7, 16, 6, 18000),
(14, 7, 23, 6, 6000),
(15, 7, 14, 3, 9000),
(16, 8, 21, 1, 16000),
(17, 8, 1, 4, 10000),
(18, 8, 9, 5, 19000),
(19, 9, 1, 1, 10000),
(20, 10, 22, 2, 6000),
(21, 10, 3, 4, 10000),
(22, 11, 5, 6, 15000),
(23, 11, 24, 4, 12000),
(24, 11, 16, 1, 18000),
(25, 11, 6, 2, 35000),
(26, 12, 6, 6, 35000),
(27, 12, 14, 1, 9000),
(28, 12, 13, 6, 12000),
(29, 13, 19, 5, 8000),
(30, 13, 8, 1, 15000),
(31, 13, 2, 1, 10000),
(32, 13, 9, 2, 19000),
(33, 14, 3, 1, 10000),
(34, 14, 12, 3, 11000),
(35, 14, 20, 6, 6500),
(36, 15, 14, 5, 9000),
(37, 16, 11, 5, 24000),
(38, 16, 23, 4, 6000),
(39, 16, 16, 1, 18000),
(40, 17, 6, 3, 35000),
(41, 17, 24, 4, 12000),
(42, 18, 7, 4, 12000),
(43, 18, 24, 1, 12000),
(44, 19, 8, 6, 15000),
(45, 19, 22, 3, 6000),
(46, 19, 23, 6, 6000),
(47, 19, 14, 3, 9000),
(48, 20, 17, 4, 15000),
(49, 21, 22, 5, 6000),
(50, 21, 11, 2, 24000),
(51, 21, 16, 2, 18000),
(52, 22, 8, 2, 15000),
(53, 22, 19, 4, 8000),
(54, 23, 23, 4, 6000),
(55, 23, 22, 5, 6000),
(56, 24, 1, 1, 10000),
(57, 24, 17, 5, 15000),
(58, 24, 11, 4, 24000),
(59, 25, 14, 1, 9000),
(60, 25, 7, 5, 12000),
(61, 25, 19, 2, 8000),
(62, 25, 17, 6, 15000),
(63, 26, 20, 2, 6500),
(64, 26, 10, 5, 20000),
(65, 27, 5, 5, 15000),
(66, 27, 14, 4, 9000),
(67, 27, 24, 1, 12000),
(68, 28, 1, 4, 10000),
(69, 28, 12, 6, 11000),
(70, 28, 19, 3, 8000),
(71, 28, 9, 2, 19000),
(72, 29, 1, 4, 10000),
(73, 29, 22, 5, 6000),
(74, 29, 6, 5, 35000),
(75, 30, 2, 4, 10000),
(76, 31, 22, 4, 6000),
(77, 31, 14, 1, 9000),
(78, 31, 9, 4, 19000),
(79, 32, 3, 4, 10000),
(80, 32, 9, 5, 19000),
(81, 33, 13, 3, 12000),
(82, 33, 23, 1, 6000),
(83, 34, 1, 2, 10000),
(84, 34, 11, 2, 24000),
(85, 34, 17, 3, 15000),
(86, 34, 5, 6, 15000),
(87, 35, 23, 5, 6000),
(88, 35, 11, 6, 24000),
(89, 35, 8, 2, 15000),
(90, 36, 11, 2, 24000),
(91, 36, 9, 5, 19000),
(92, 36, 5, 5, 15000),
(93, 36, 20, 4, 6500),
(94, 37, 2, 3, 10000),
(95, 37, 10, 1, 20000),
(96, 38, 5, 6, 15000),
(97, 38, 1, 3, 10000),
(98, 38, 2, 6, 10000),
(99, 38, 10, 3, 20000),
(100, 39, 22, 2, 6000),
(101, 39, 4, 4, 12000),
(102, 39, 24, 3, 12000),
(103, 40, 21, 1, 16000),
(104, 40, 14, 6, 9000),
(105, 40, 20, 6, 6500),
(106, 40, 23, 2, 6000);

INSERT INTO `tbl_comments` (`comment_id`,`user_id`,`product_id`,`rating`,`content`,`created_at`) VALUES
(1, 8, 21, 5, 'Rất ngon, sẽ mua lại!', '2026-02-10 21:05:00'),
(2, 9, 19, 4, 'Ổn, đúng như mô tả.', '2026-02-26 09:21:00'),
(3, 3, 21, 5, 'Uống mát lạnh tuyệt vời.', '2026-03-05 17:33:00'),
(4, 6, 1, 4, 'Ngon, giá hợp lý.', '2026-03-07 09:51:00'),
(5, 2, 8, 4, 'Ổn, đúng như mô tả.', '2026-03-20 15:33:00'),
(6, 13, 2, 3, 'Tạm được, hơi ngọt.', '2026-04-20 08:49:00'),
(7, 13, 2, 3, 'Bình thường.', '2026-05-07 11:55:00'),
(8, 14, 18, 2, 'Vị không hợp với mình.', '2026-05-16 10:33:00'),
(9, 2, 23, 4, 'Ngon, giá hợp lý.', '2026-05-17 15:05:00'),
(10, 1, 8, 4, 'Ổn, đúng như mô tả.', '2026-05-18 14:05:00'),
(11, 14, 12, 2, 'Vị không hợp với mình.', '2026-05-18 17:19:00'),
(12, 12, 11, 4, 'Ngon, giá hợp lý.', '2026-06-19 08:22:00'),
(13, 6, 11, 3, 'Tạm được, hơi ngọt.', '2026-06-24 11:30:00'),
(14, 9, 4, 5, 'Rất ngon, sẽ mua lại!', '2026-06-27 13:52:00'),
(15, 12, 1, 5, 'Rất ngon, sẽ mua lại!', '2026-07-04 20:21:00'),
(16, 13, 23, 5, 'Uống mát lạnh tuyệt vời.', '2026-07-20 15:49:00'),
(17, 10, 6, 4, 'Ổn, đúng như mô tả.', '2026-07-23 14:52:00'),
(18, 10, 22, 4, 'Ngon, giá hợp lý.', '2026-07-26 14:32:00'),
(19, 8, 6, 4, 'Ngon, giá hợp lý.', '2026-07-28 21:45:00'),
(20, 8, 11, 4, 'Ổn, đúng như mô tả.', '2026-08-21 08:53:00'),
(21, 5, 21, 5, 'Uống mát lạnh tuyệt vời.', '2026-08-21 10:08:00'),
(22, 11, 16, 5, 'Rất ngon, sẽ mua lại!', '2026-08-21 21:54:00'),
(23, 1, 23, 1, 'Hàng bị móp lon.', '2026-08-23 15:20:00'),
(24, 7, 6, 4, 'Ổn, đúng như mô tả.', '2026-08-24 22:15:00'),
(25, 13, 4, 4, 'Ngon, giá hợp lý.', '2026-09-08 21:37:00'),
(26, 13, 6, 5, 'Giao hàng nhanh, đóng gói cẩn thận.', '2026-09-10 11:59:00'),
(27, 15, 11, 4, 'Ổn, đúng như mô tả.', '2026-09-20 18:29:00'),
(28, 2, 20, 5, 'Rất ngon, sẽ mua lại!', '2026-09-28 15:10:00'),
(29, 5, 20, 3, 'Bình thường.', '2026-10-02 11:57:00'),
(30, 9, 22, 2, 'Vị không hợp với mình.', '2026-10-11 18:29:00');
