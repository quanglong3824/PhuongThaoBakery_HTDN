# TÀI LIỆU DỰ ÁN WEBSITE BÁN BÁNH KEM (CAKE SHOP)

## 1. GIỚI THIỆU

Dự án **PhuongThaoBakery** là một ứng dụng web thương mại điện tử điển hình, được thiết kế để phục vụ việc kinh doanh bánh kem trực tuyến. Đây là tài liệu hướng dẫn và đặc tả chức năng dành cho sinh viên thực hành lập trình Web (PHP/MySQL), từ các bước xây dựng cơ bản đến các tính năng nâng cao.

## 2. MỤC TIÊU HỌC TẬP

- Hiểu mô hình Php thuần cơ bản hoặc cấu trúc tổ chức file khoa học.
- Thành thạo các thao tác CRUD (Create, Read, Update, Delete) với Database.
- Xử lý Session/Cookie trong Authentication và Giỏ hàng.
- Nâng cao tư duy về UX/UI và bảo mật web.

---

## 3. CÔNG NGHỆ SỬ DỤNG

- **Ngôn ngữ Backend**: PHP (Thuần hoặc mô hình MVC tự xây dựng).
- **Cơ sở dữ liệu**: MySQL / MariaDB.
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla). Có thể sử dụng Bootstrap/TailwindCSS để hỗ trợ giao diện.
- **Server**: Apache/Nginx (XAMPP/WAMP/Docker).

---

## 4. PHÂN TÍCH CHỨC NĂNG (FEATURE SPECS)

Dự án được chia thành 3 cấp độ thực hiện: **Cơ bản**, **Trung bình**, và **Nâng cao**.

### 4.1. CẤP ĐỘ 1: CƠ BẢN (BASIC)

_Mục tiêu: Đưa website chạy được, hiển thị thông tin và người dùng có thể tương tác cơ bản._

#### A. Phân hệ Người dùng (Public/Client)

1.  **Trang chủ (Home Page)**

    - Hiển thị Banner quảng cáo.
    - Hiển thị danh sách bánh kem nổi bật (Featured) & Mới nhất (New Arrivals).
    - Hiển thị danh sách bánh kem theo Danh mục (Categories).
    - Hiển thị danh sách bánh kem theo Giá (Price).
    - Hiển thị danh sách bánh kem theo Ngày tạo (Newest).
    - Header: Logo, Menu điều hướng, Nút Đăng nhập/Đăng ký.
    - Footer: Thông tin liên hệ, Mạng xã hội.

2.  **Danh sách sản phẩm (Product List)**

    - Hiển thị lưới sản phẩm với Hình ảnh, Tên, Giá, Mô tả, Thành phần, Hình ảnh lớn.
    - Phân trang (Pagination) nếu số lượng sản phẩm lớn.

3.  **Chi tiết sản phẩm (Product Detail)**

    - Thông tin chi tiết: Tên, Giá, Mô tả, Thành phần, Hình ảnh lớn, Hình ảnh nhỏ.
    - Sản phẩm liên quan (Related Products).
    - Nút Thêm vào giỏ hàng.

4.  **Xác thực (Authentication)**
    - **Đăng ký (Register)**: Form nhập thông tin (Username, Email, Password). Validate dữ liệu cơ bản.
    - **Đăng nhập (Login)**: Kiểm tra thông tin, lưu trạng thái đăng nhập vào.
    - **Đăng xuất (Logout)**: Xóa Session, chuyển hướng về trang chủ.
    - **Quản lý Tài khoản (Profile)**: Cập nhật thông tin cá nhân, thay đổi mật khẩu.
    - **Lịch sử đơn hàng (Order History)**: Xem lại các đơn đã đặt, trạng thái đơn hàng.
5.  **Liên hệ (Contact)**: Form liên hệ, gửi thông tin đến email admin.
    - Hiển thị thông tin liên hệ, Mạng xã hội.
    - Form liên hệ: Họ tên, Email, SĐT, Nội dung.
    - Gửi thông tin đến email admin.

---

### 4.2. CẤP ĐỘ 2: TRUNG BÌNH (INTERMEDIATE)

_Mục tiêu: Hoàn thiện quy trình mua hàng và quản trị nội dung._

#### A. Phân hệ Mua hàng (Shopping)

1.  **Giỏ hàng (Shopping Cart)**

    - Thêm sản phẩm vào giỏ (xử lý Session giỏ hàng).
    - Trang giỏ hàng: Hiển thị list sản phẩm, số lượng, đơn giá, thành tiền.
    - Chức năng: Tăng/giảm số lượng, Xóa sản phẩm khỏi giỏ.
    - Tính Tổng tiền đơn hàng.

2.  **Thanh toán (Checkout)**
    - Form điền thông tin người nhận (Tên, SĐT, Địa chỉ, Ghi chú).
    - Xác nhận đơn hàng và lưu vào Database (`orders` và `order_items`).
    - Hiển thị thông báo "Đặt hàng thành công".

#### B. Phân hệ Quản trị (Admin Panel)

1.  **Đăng nhập Admin**: Trang đăng nhập riêng biệt hoặc phân quyền User/Admin.
2.  **Dashboard**: Xem tổng quan (số lượng sản phẩm, đơn hàng mới).
3.  **Quản lý Danh mục (Categories)**: Thêm, Sửa, Xóa danh mục bánh.
4.  **Quản lý Sản phẩm (Products)**:
    - CRUD sản phẩm.
    - Upload hình ảnh sản phẩm (lưu vào thư mục `assets/uploads/` và lưu đường dẫn vào DB).

---

### 4.3. CẤP ĐỘ 3: NÂNG CAO (ADVANCED)

_Mục tiêu: Tối ưu trải nghiệm, bảo mật và tính năng quản lý chuyên sâu._

#### A. Tính năng Nâng cao cho User

1.  **Tìm kiếm & Lọc (Search & Filter)**
    - Tìm kiếm theo tên bánh (Keyword search).
    - Lọc theo khoảng giá (Price Range), theo Danh mục.
2.  **Tài khoản người dùng (User Profile)**
    - Cập nhật thông tin cá nhân.
    - **Lịch sử đơn hàng**: Xem lại các đơn đã đặt, trạng thái đơn hàng.
3.  **AJAX Cart**:
    - Thêm vào giỏ hàng không load lại trang.
    - Cập nhật số lượng giỏ hàng tức thời.

#### B. Tính năng Nâng cao cho Admin

1.  **Quản lý Đơn hàng (Order Management)**
    - Xem chi tiết đơn hàng (Khách hàng, sản phẩm mua).
    - **Cập nhật trạng thái đơn**: _Chờ xử lý -> Đang giao -> Hoàn thành / Hủy_.
2.  **Thống kê & Báo cáo (Analytics)**
    - Biểu đồ doanh thu theo tháng/năm (Sử dụng Chart.js/Google Charts).
    - Top sản phẩm bán chạy.
3.  **Quản lý Người dùng**: Xem danh sách, khóa/mở khóa tài khoản.

#### C. Bảo mật (Security)

1.  **Chống SQL Injection**: Bắt buộc sử dụng **PDO** và **Prepared Statements** cho mọi truy vấn.
2.  **Chống XSS**: Escape dữ liệu đầu ra (e.g., `htmlspecialchars`).
3.  **Password Hashing**: Sử dụng `password_hash()` và `password_verify()` thay vì MD5/SHA1.
4.  **CSRF Protection**: Token bảo vệ form submit.

---

## 5. THIẾT KẾ CƠ SỞ DỮ LIỆU (DATABASE SCHEMA)

_Gợi ý cấu trúc bảng chính:_

1.  **users**: `id`, `username`, `email`, `password`, `full_name`, `role` (admin/user), `created_at`.
2.  **categories**: `id`, `name`, `description`.
3.  **products**: `id`, `category_id`, `name`, `price`, `description`, `image`, `created_at`.
4.  **orders**: `id`, `user_id`, `total_money`, `status` (0: Pending, 1: Shipping, 2: Done, 3: Cancel), `address`, `phone`, `note`, `created_at`.
5.  **order_details**: `id`, `order_id`, `product_id`, `price`, `quantity`.

---

## 6. HƯỚNG DẪN TỔ CHỨC FILE (STRUCTURE)

Tránh viết tất cả trong 1 file. Hãy tổ chức theo thư mục (như hiện tại):

```
BanhKem_Project/
├── config/
│   └── db.php          # Kết nối CSDL Class/Function
├── includes/
│   ├── header.php      # Menu, CSS links
│   └── footer.php      # Copyright, JS scripts
├── assets/             # CSS/JS/Images
├── admin/              # Khu vực Admin
├── auth/               # Login/Register
├── index.php           # Routing (Điều hướng)
└── docs/               # Tài liệu này
```

---

_Chúc các bạn hoàn thành tốt dự án!_
