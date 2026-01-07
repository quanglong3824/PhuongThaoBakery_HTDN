# Thiết Kế Cơ Sở Dữ Liệu - BanhKem_Project (v4 - Commerce Logic Focused)

**Cập nhật quan trọng**:

- Tách bạch rõ ràng **Quy trình xử lý đơn hàng** và **Quy trình thanh toán**.
- Bổ sung các trạng thái chi tiết: `confirmed`, `failed`, `refunded`.

---

## 1. Nhóm Đơn Hàng & Thanh Toán (Trọng tâm)

### `orders`

| Tên cột              | Kiểu dữ liệu                   | Mô tả                                                                                                                                                                                                           |
| :------------------- | :----------------------------- | :-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `id`                 | INT (PK)                       |                                                                                                                                                                                                                 |
| `user_id`            | INT (FK)                       |                                                                                                                                                                                                                 |
| `order_code`         | VARCHAR(20)                    | Unique (VD: ORD123)                                                                                                                                                                                             |
| `total_amount`       | DECIMAL(10,2)                  |                                                                                                                                                                                                                 |
| `shipping_fee`       | DECIMAL(10,2)                  |                                                                                                                                                                                                                 |
| `discount_amount`    | DECIMAL(10,2)                  |                                                                                                                                                                                                                 |
| `payment_method`     | ENUM('cod', 'banking', 'momo') |                                                                                                                                                                                                                 |
| **`status`**         | **ENUM**                       | **Quy trình giao vận:**<br>- `pending`: Chờ xác nhận<br>- `confirmed`: Đã xác nhận (Bếp làm)<br>- `shipping`: Đang giao<br>- `completed`: Giao thành công<br>- `failed`: Giao thất bại<br>- `cancelled`: Đã hủy |
| **`payment_status`** | **ENUM**                       | **Quy trình tiền tệ:**<br>- `unpaid`: Chưa thanh toán<br>- `paid`: Đã thanh toán<br>- `refunded`: Đã hoàn tiền                                                                                                  |
| `note`               | TEXT                           |                                                                                                                                                                                                                 |
| `recipient_name`     | VARCHAR(100)                   |                                                                                                                                                                                                                 |
| `recipient_phone`    | VARCHAR(20)                    |                                                                                                                                                                                                                 |
| `shipping_address`   | TEXT                           |                                                                                                                                                                                                                 |
| `is_active`          | TINYINT(1)                     | 1: Active, 0: Archived                                                                                                                                                                                          |
| `created_at`         | DATETIME                       |                                                                                                                                                                                                                 |

### `order_items`

| Tên cột        | Kiểu dữ liệu  | Mô tả    |
| :------------- | :------------ | :------- |
| `id`           | INT (PK)      |          |
| `order_id`     | INT (FK)      |          |
| `product_id`   | INT (FK)      |          |
| `product_name` | VARCHAR(150)  | Snapshot |
| `size`         | VARCHAR(50)   | Snapshot |
| `price`        | DECIMAL(10,2) | Snapshot |
| `quantity`     | INT           |          |

---

## 2. Nhóm Người Dùng & Địa Chỉ

### `users`

| Tên cột      | Kiểu dữ liệu          | Mô tả |
| :----------- | :-------------------- | :---- |
| `id`         | INT (PK)              |       |
| `username`   | VARCHAR(50)           |       |
| `password`   | VARCHAR(255)          |       |
| `email`      | VARCHAR(100)          |       |
| `full_name`  | VARCHAR(100)          |       |
| `phone`      | VARCHAR(20)           |       |
| `avatar`     | TEXT                  |       |
| `role`       | ENUM('admin', 'user') |       |
| `points`     | INT                   |       |
| `is_active`  | TINYINT(1)            |       |
| `created_at` | DATETIME              |       |

### `user_addresses`

| Tên cột          | Kiểu dữ liệu | Mô tả |
| :--------------- | :----------- | :---- |
| `id`             | INT (PK)     |       |
| `user_id`        | INT (FK)     |       |
| `recipient_name` | VARCHAR(100) |       |
| `phone`          | VARCHAR(20)  |       |
| `address`        | TEXT         |       |
| `is_default`     | BOOLEAN      |       |
| `is_active`      | TINYINT(1)   |       |

---

## 3. Nhóm Sản Phẩm

### `categories`

| Tên cột     | Kiểu dữ liệu | Mô tả |
| :---------- | :----------- | :---- |
| `id`        | INT (PK)     |       |
| `name`      | VARCHAR(100) |       |
| `slug`      | VARCHAR(100) |       |
| `image`     | TEXT         |       |
| `is_active` | TINYINT(1)   |       |

### `products`

| Tên cột       | Kiểu dữ liệu  | Mô tả |
| :------------ | :------------ | :---- |
| `id`          | INT (PK)      |       |
| `category_id` | INT (FK)      |       |
| `name`        | VARCHAR(150)  |       |
| `slug`        | VARCHAR(150)  |       |
| `description` | TEXT          |       |
| `base_price`  | DECIMAL(10,2) |       |
| `image`       | TEXT          |       |
| `views`       | INT           |       |
| `is_featured` | BOOLEAN       |       |
| `is_active`   | TINYINT(1)    |       |
| `created_at`  | DATETIME      |       |

### `product_variants`

| Tên cột          | Kiểu dữ liệu  | Mô tả |
| :--------------- | :------------ | :---- |
| `id`             | INT (PK)      |       |
| `product_id`     | INT (FK)      |       |
| `size_name`      | VARCHAR(50)   |       |
| `price`          | DECIMAL(10,2) |       |
| `stock_quantity` | INT           |       |
| `is_active`      | TINYINT(1)    |       |

### `product_images`

| Tên cột      | Kiểu dữ liệu | Mô tả |
| :----------- | :----------- | :---- |
| `id`         | INT (PK)     |       |
| `product_id` | INT (FK)     |       |
| `image_url`  | TEXT         |       |
| `is_active`  | TINYINT(1)   |       |

---

## 4. Nhóm Tương Tác

### `reviews`

| Tên cột      | Kiểu dữ liệu | Mô tả |
| :----------- | :----------- | :---- |
| `id`         | INT (PK)     |       |
| `user_id`    | INT (FK)     |       |
| `product_id` | INT (FK)     |       |
| `rating`     | INT          |       |
| `comment`    | TEXT         |       |
| `is_active`  | TINYINT(1)   |       |
| `created_at` | DATETIME     |       |

### `coupons`

| Tên cột          | Kiểu dữ liệu  | Mô tả |
| :--------------- | :------------ | :---- |
| `id`             | INT (PK)      |       |
| `code`           | VARCHAR(20)   |       |
| `discount_value` | DECIMAL(10,2) |       |
| `discount_type`  | ENUM          |       |
| `min_order`      | DECIMAL(10,2) |       |
| `expiry_date`    | DATETIME      |       |
| `quantity`       | INT           |       |
| `is_active`      | TINYINT(1)    |       |

### `posts`

| Tên cột      | Kiểu dữ liệu | Mô tả |
| :----------- | :----------- | :---- |
| `id`         | INT (PK)     |       |
| `title`      | VARCHAR(255) |       |
| `content`    | LONGTEXT     |       |
| `image`      | TEXT         |       |
| `category`   | VARCHAR(50)  |       |
| `is_active`  | TINYINT(1)   |       |
| `created_at` | DATETIME     |       |

### `faqs`

| Tên cột      | Kiểu dữ liệu | Mô tả |
| :----------- | :----------- | :---- |
| `id`         | INT (PK)     |       |
| `question`   | TEXT         |       |
| `answer`     | TEXT         |       |
| `category`   | VARCHAR(50)  |       |
| `sort_order` | INT          |       |
| `is_active`  | TINYINT(1)   |       |

### `contacts`

| Tên cột      | Kiểu dữ liệu | Mô tả |
| :----------- | :----------- | :---- |
| `id`         | INT (PK)     |       |
| `name`       | VARCHAR(100) |       |
| `email`      | VARCHAR(100) |       |
| `message`    | TEXT         |       |
| `is_active`  | TINYINT(1)   |       |
| `created_at` | DATETIME     |       |
