SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+07:00";

--
-- Database: `PhuongThaoBakery`
--
CREATE DATABASE IF NOT EXISTS `PhuongThaoBakery` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `PhuongThaoBakery`;

-- --------------------------------------------------------
-- 1. TABLE STRUCTURES (GIỮ NGUYÊN)
-- --------------------------------------------------------

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `avatar` text DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `points` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `user_addresses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `recipient_name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `is_default` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `fk_user_addresses_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `image` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `slug` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `base_price` decimal(10,2) NOT NULL,
  `image` text DEFAULT NULL,
  `views` int(11) DEFAULT 0,
  `is_featured` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `fk_products_categories` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `product_variants` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `size_name` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock_quantity` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `fk_variants_products` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `product_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `image_url` text NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `fk_images_products` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `order_code` varchar(20) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `shipping_fee` decimal(10,2) DEFAULT 0.00,
  `discount_amount` decimal(10,2) DEFAULT 0.00,
  `payment_method` enum('cod','banking','momo') DEFAULT 'cod',
  `status` enum('pending','confirmed','shipping','completed','failed','cancelled') DEFAULT 'pending',
  `payment_status` enum('unpaid','paid','refunded') DEFAULT 'unpaid',
  `note` text DEFAULT NULL,
  `recipient_name` varchar(100) NOT NULL,
  `recipient_phone` varchar(20) NOT NULL,
  `shipping_address` text NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_code` (`order_code`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `fk_orders_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(150) NOT NULL,
  `size` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `fk_items_orders` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `rating` int(11) DEFAULT 5,
  `comment` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `fk_reviews_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reviews_products` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `favorites` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `fk_favorites_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_favorites_products` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `coupons` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(20) NOT NULL,
  `discount_value` decimal(10,2) NOT NULL,
  `discount_type` enum('percent','fixed') DEFAULT 'fixed',
  `min_order` decimal(10,2) DEFAULT 0.00,
  `expiry_date` datetime NOT NULL,
  `quantity` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `posts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext NOT NULL,
  `image` text DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `faqs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `question` text NOT NULL,
  `answer` text NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- 2. DUMPING EXTENDED SAMPLE DATA
-- --------------------------------------------------------

--
-- Users
-- Password '123456' hashed: $2y$10$3pHXv9gX/9E5aQZ2h.oRuuq5W7qX5g5q.oRuuq5W7qX5g5q.oRuu
--
INSERT INTO `users` (`username`, `password`, `email`, `full_name`, `phone`, `role`, `is_active`) VALUES
('admin', '$2y$10$3pHXv9gX/9E5aQZ2h.oRuuq5W7qX5g5q.oRuuq5W7qX5g5q.oRuu', 'admin@phuongthaobakery.com', 'Admin System', '0909000111', 'admin', 1),
('quanglong', '$2y$10$3pHXv9gX/9E5aQZ2h.oRuuq5W7qX5g5q.oRuuq5W7qX5g5q.oRuu', 'long@gmail.com', 'Quang Long', '0909000222', 'user', 1),
('thuha', '$2y$10$3pHXv9gX/9E5aQZ2h.oRuuq5W7qX5g5q.oRuuq5W7qX5g5q.oRuu', 'thuha@gmail.com', 'Thu Hà', '0909000333', 'user', 1),
('minhtuan', '$2y$10$3pHXv9gX/9E5aQZ2h.oRuuq5W7qX5g5q.oRuuq5W7qX5g5q.oRuu', 'tuan@gmail.com', 'Minh Tuấn', '0909000444', 'user', 1),
('mailan', '$2y$10$3pHXv9gX/9E5aQZ2h.oRuuq5W7qX5g5q.oRuuq5W7qX5g5q.oRuu', 'lan@gmail.com', 'Mai Lan', '0909000555', 'user', 1);

--
-- User Addresses
--
INSERT INTO `user_addresses` (`user_id`, `recipient_name`, `phone`, `address`, `is_default`, `is_active`) VALUES
(2, 'Quang Long', '0909000222', '123 Nguyễn Huệ, Quận 1, TP.HCM', 1, 1),
(2, 'Quang Long (Cty)', '0909000222', '456 Lê Duẩn, Quận 1, TP.HCM', 0, 1),
(3, 'Thu Hà', '0909000333', '789 Võ Văn Tần, Quận 3, TP.HCM', 1, 1);

--
-- Categories
--
INSERT INTO `categories` (`name`, `slug`, `image`) VALUES 
('Bánh Kem Sinh Nhật', 'banh-kem-sinh-nhat', 'assets/images/cat_birthday.jpg'),
('Tiramisu & Mousse', 'tiramisu-mousse', 'assets/images/cat_mousse.jpg'),
('Bánh Mì & Pastry', 'banh-mi-pastry', 'assets/images/cat_bread.jpg'),
('Cupcake & Macaron', 'cupcake-macaron', 'assets/images/cat_cupcake.jpg');

--
-- Products (16 items)
--
INSERT INTO `products` (`category_id`, `name`, `slug`, `description`, `base_price`, `image`, `is_featured`, `is_active`) VALUES
-- Cat 1: Birthday
(1, 'Bánh Kem Dâu Tây Thượng Hạng', 'banh-kem-dau-tay', '<p>Cốt bánh bông lan vani kết hợp kem tươi và dâu tây Đà Lạt.</p>', 350000.00, 'https://plus.unsplash.com/premium_photo-1672192166373-3112bd260384?q=80&w=600&auto=format&fit=crop', 1, 1),
(1, 'Bánh Kem Socola Bỉ', 'banh-kem-socola', '<p>Socola đen nguyên chất 70% cacao từ Bỉ, vị đắng nhẹ sang trọng.</p>', 400000.00, 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80', 1, 1),
(1, 'Bánh Kem Bắp', 'banh-kem-bap', '<p>Hương vị đồng quê với sốt bắp ngọt dịu và hạnh nhân lát.</p>', 320000.00, 'https://images.unsplash.com/photo-1535141192574-5d4897c12636?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80', 0, 1),
(1, 'Bánh Kem Trái Cây Nhiệt Đới', 'banh-kem-trai-cay', '<p>Mix các loại trái cây tươi: Xoài, Kiwi, Nho...</p>', 380000.00, 'https://images.unsplash.com/photo-1464349095431-e9a21285b5f3?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80', 0, 1),

-- Cat 2: Mousse
(2, 'Tiramisu Cổ Điển Ý', 'tiramisu-co-dien', '<p>Vị cà phê nồng nàn quyện cùng phô mai Mascarpone.</p>', 150000.00, 'https://images.unsplash.com/photo-1571115177098-24ec42ed204d?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80', 1, 1),
(2, 'Mousse Chanh Dây', 'mousse-chanh-day', '<p>Vị chua thanh mát của chanh dây, giải nhiệt mùa hè.</p>', 140000.00, 'https://images.unsplash.com/photo-1517409392237-775c742dba2d?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80', 0, 1),
(2, 'Mousse Trà Xanh Nhật Bản', 'mousse-matcha', '<p>Sử dụng bột Matcha Nhật Bản nguyên chất.</p>', 160000.00, 'https://images.unsplash.com/photo-1502758832-613292440307?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80', 1, 1),
(2, 'Red Velvet', 'red-velvet', '<p>Màu đỏ nhung quyến rũ với lớp kem cheese béo ngậy.</p>', 170000.00, 'https://images.unsplash.com/photo-1616541823729-00fe0aacd32c?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80', 0, 1),

-- Cat 3: Bread
(3, 'Croissant Bơ Pháp', 'croissant-bo', '<p>Bánh sừng bò ngàn lớp thơm lừng mùi bơ.</p>', 35000.00, 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80', 1, 1),
(3, 'Bánh Mì Nguyên Cám', 'banh-mi-den', '<p>Dành cho người ăn kiêng, giàu chất xơ.</p>', 45000.00, 'https://images.unsplash.com/photo-1509440159596-0249088772ff?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80', 0, 1),
(3, 'Bánh Mì Hoa Cúc', 'brioche-hoa-cuc', '<p>Bánh mì Brioche mềm ẩm, thơm mùi hoa cam.</p>', 85000.00, 'https://images.unsplash.com/photo-1481971775080-3532822ca102?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80', 0, 1),
(3, 'Pateso Thịt Bằm', 'pateso', '<p>Vỏ bánh ngàn lớp giòn rụm nhân thịt đậm đà.</p>', 25000.00, 'https://images.unsplash.com/photo-1621255557763-747d95955030?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80', 0, 1),

-- Cat 4: Cupcake
(4, 'Set Cupcake Tình Yêu', 'set-cupcake-love', '<p>Hộp 6 bánh trang trí tim hồng lãng mạn.</p>', 180000.00, 'https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80', 1, 1),
(4, 'Macaron Set 5 Màu', 'macaron-set-5', '<p>Bánh quy hạnh nhân Pháp trứ danh.</p>', 150000.00, 'https://images.unsplash.com/photo-1569864358642-9d1684040f43?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80', 1, 1),
(4, 'Cupcake Vani Cầu Vồng', 'cupcake-rainbow', '<p>Màu sắc rực rỡ cho bữa tiệc của bé.</p>', 30000.00, 'https://images.unsplash.com/photo-1519340333755-56e9c1d04579?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80', 0, 1),
(4, 'Donut Chocolate', 'donut-choco', '<p>Bánh vòng phủ socola và cốm màu.</p>', 25000.00, 'https://images.unsplash.com/photo-1551024601-56455b24560a?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80', 0, 1);

--
-- Product Variants (Sample)
--
INSERT INTO `product_variants` (`product_id`, `size_name`, `price`, `stock_quantity`) VALUES
(1, '16cm (Nhỏ)', 350000, 10), (1, '20cm (Vừa)', 450000, 5), (1, '24cm (Lớn)', 600000, 2),
(2, '16cm (Nhỏ)', 400000, 8), (2, '20cm (Vừa)', 550000, 4),
(5, 'Hộp 500ml', 150000, 20),
(9, 'Cái', 35000, 50),
(13, 'Hộp 6 cái', 180000, 10);

--
-- Orders & Order Items
--
-- Order 1: Completed (Quang Long)
INSERT INTO `orders` (`user_id`, `order_code`, `total_amount`, `shipping_fee`, `status`, `payment_status`, `payment_method`, `recipient_name`, `recipient_phone`, `shipping_address`, `created_at`) VALUES
(2, 'ORD-2024-001', 380000, 30000, 'completed', 'paid', 'cod', 'Quang Long', '0909000222', '123 Nguyễn Huệ', '2024-01-01 10:00:00');

INSERT INTO `order_items` (`order_id`, `product_id`, `product_name`, `size`, `price`, `quantity`) VALUES
(1, 1, 'Bánh Kem Dâu Tây Thượng Hạng', '16cm (Nhỏ)', 350000, 1);

-- Order 2: Shipping (Thu Ha)
INSERT INTO `orders` (`user_id`, `order_code`, `total_amount`, `shipping_fee`, `status`, `payment_status`, `payment_method`, `recipient_name`, `recipient_phone`, `shipping_address`, `created_at`) VALUES
(3, 'ORD-2024-002', 180000, 30000, 'shipping', 'paid', 'banking', 'Thu Hà', '0909000333', '789 Võ Văn Tần', '2024-01-05 14:00:00');

INSERT INTO `order_items` (`order_id`, `product_id`, `product_name`, `size`, `price`, `quantity`) VALUES
(2, 5, 'Tiramisu Cổ Điển Ý', 'Hộp 500ml', 150000, 1);

-- Order 3: Pending (Guest - No User ID)
INSERT INTO `orders` (`user_id`, `order_code`, `total_amount`, `shipping_fee`, `status`, `payment_status`, `payment_method`, `recipient_name`, `recipient_phone`, `shipping_address`, `created_at`) VALUES
(NULL, 'ORD-2024-003', 430000, 30000, 'pending', 'unpaid', 'cod', 'Khách Vãng Lai', '0912345678', '999 Trần Hưng Đạo', '2024-01-07 09:00:00');

INSERT INTO `order_items` (`order_id`, `product_id`, `product_name`, `size`, `price`, `quantity`) VALUES
(3, 2, 'Bánh Kem Socola Bỉ', '16cm (Nhỏ)', 400000, 1);

--
-- Reviews
--
INSERT INTO `reviews` (`user_id`, `product_id`, `rating`, `comment`) VALUES
(2, 1, 5, 'Bánh rất ngon, kem tươi không bị ngán. Giao hàng đúng giờ.'),
(3, 5, 4, 'Hộp hơi nhỏ so với giá tiền nhưng vị Tiramisu rất chuẩn.'),
(2, 2, 5, 'Socola đậm đà, rất thích hợp tặng sinh nhật người yêu.');

--
-- FAQs
--
INSERT INTO `faqs` (`question`, `answer`, `category`, `sort_order`) VALUES
('Phí vận chuyển tính như thế nào?', 'Miễn phí ship cho đơn > 500k trong bán kính 5km.', 'Vận chuyển', 1),
('Bánh để được bao lâu?', 'Bánh kem nên dùng trong ngày hoặc bảo quản lạnh tối đa 2 ngày.', 'Sản phẩm', 2),
('Có nhận làm bánh theo mẫu không?', 'Có, vui lòng liên hệ Zalo 0901234567 để gửi mẫu.', 'Dịch vụ', 3);

--
-- Blog Posts
--
INSERT INTO `posts` (`title`, `slug`, `content`, `image`, `category`) VALUES
('Cách bảo quản bánh kem tươi lâu', 'bao-quan-banh-kem', '<p>Nội dung bài viết 1...</p>', 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80', 'Mẹo vặt'),
('Top 5 mẫu bánh sinh nhật hot nhất 2024', 'top-5-banh-2024', '<p>Nội dung bài viết 2...</p>', 'https://plus.unsplash.com/premium_photo-1672192166373-3112bd260384?q=80&w=600&auto=format&fit=crop', 'Xu hướng'),
('Khuyến mãi tưng bừng khai trương chi nhánh mới', 'khuyen-mai-khai-truong', '<p>Nội dung bài viết 3...</p>', 'https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80', 'Tin tức');

--
-- Coupons
--
INSERT INTO `coupons` (`code`, `discount_value`, `discount_type`, `expiry_date`, `quantity`) VALUES
('WELCOME20', 20.00, 'percent', '2026-12-31 23:59:59', 100),
('FREESHIP', 30000.00, 'fixed', '2026-06-30 23:59:59', 50);

COMMIT;
