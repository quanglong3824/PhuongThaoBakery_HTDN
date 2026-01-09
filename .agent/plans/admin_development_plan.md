# Kế hoạch phát triển Admin Panel - PhuongThaoBakery

Dựa trên cấu trúc cơ sở dữ liệu và tài liệu thiết kế đã có, dưới đây là lộ trình phát triển chi tiết cho trang quản trị (Admin Panel).

## Giai đoạn 1: Khởi tạo & Xác thực (Authentication)

_Mục tiêu: Đảm bảo chỉ có Admin mới truy cập được vào trang quản trị._

1.  **Cấu trúc thư mục Admin**:

    - Tạo thư mục `admin/` riêng biệt.
    - `admin/index.php`: Dashboard chính.
    - `admin/login.php`: Trang đăng nhập dành riêng cho Admin (hoặc dùng chung `auth/login.php` nhưng điều hướng dựa trên role).
    - `admin/includes/`: Header, Sidebar, Footer riêng.

2.  **Logic Đăng nhập & Phân quyền**:

    - Kiểm tra `role = 'admin'` trong bảng `users`.
    - Tạo Middleware/Check ở đầu mỗi file PHP trong `admin/` để `redirect` về trang chủ nếu không phải Admin.

3.  **Giao diện Dashboard cơ bản**:
    - Thống kê nhanh: Tổng đơn hàng, Doanh thu trong ngày, Số sản phẩm sắp hết hàng.
    - Biểu đồ doanh thu (dùng thư viện Chart.js đơn giản).

## Giai đoạn 2: Quản lý Đơn hàng (Order Management) - **Ưu tiên cao**

_Mục tiêu: Xử lý yêu cầu "Xác nhận đơn hàng" và quy trình vận đơn._

1.  **Danh sách đơn hàng (`admin/orders.php`)**:

    - Hiển thị bảng danh sách đơn hàng mới nhất.
    - Bộ lọc theo trạng thái: `Pending` (Chờ xử lý), `Confirmed`, `Shipping`, `Completed`, `Cancelled`.
    - Màu sắc phân biệt trạng thái rõ ràng.

2.  **Chi tiết đơn hàng (`admin/order_detail.php`)**:

    - Xem thông tin người nhận, địa chỉ, ghi chú.
    - Xem danh sách sản phẩm đặt mua.
    - Tổng tiền và phí ship.

3.  **Chức năng Xử lý đơn (Actions)**:
    - **Nút "Xác nhận đơn"**: Chuyển trạng thái từ `Pending` -> `Confirmed`.
    - **Nút "Giao hàng"**: Chuyển từ `Confirmed` -> `Shipping`.
    - **Nút "Hoàn tất"**: Chuyển từ `Shipping` -> `Completed` (Cộng điểm tích lũy cho user).
    - **Nút "Hủy đơn"**: Hủy đơn và hoàn kho (nếu có quản lý kho).

## Giai đoạn 3: Quản lý Sản phẩm (Product Management)

_Mục tiêu: Thêm, sửa, xóa sản phẩm và biến thể._

1.  **Danh sách sản phẩm (`admin/products.php`)**:

    - Hiện tên, ảnh, giá, danh mục.
    - Phân trang.

2.  **Thêm/Sửa sản phẩm (`admin/product_form.php`)**:
    - Nhập thông tin cơ bản (Tên, Slug, Mô tả).
    - Chọn Danh mục (`categories`).
    - **Quản lý Biến thể (Variants)**: Thêm size và giá riêng cho từng size.
    - **Upload ảnh**: Upload ảnh chính và nhiều ảnh phụ (`product_images`).

## Giai đoạn 4: Quản lý Nội dung & Marketing

1.  **Danh mục (`admin/categories.php`)**: CRUD danh mục bánh.
2.  **Blog/Tin tức (`admin/posts.php`)**: Viết bài chia sẻ mẹo vặt, khuyến mãi.
3.  **Mã giảm giá (`admin/coupons.php`)**: Tạo mã code, số lượng và hạn dùng.

## Giai đoạn 5: Quản lý Người dùng & Tương tác

1.  **Users**: Xem danh sách khách hàng, khóa tài khoản nếu cần.
2.  **Reviews**: Xem và duyệt/ẩn bình luận đánh giá.
3.  **Hộp thư liên hệ**: Xem tin nhắn từ form liên hệ.

---

## Technical Notes (Ghi chú kỹ thuật)

- **Giao diện**: Sử dụng Bootstrap 5 hoặc tự custom CSS theo phong cách Glassmorphism nhẹ nhàng nhưng chuyên nghiệp hơn User page.
- **Icons**: FontAwesome.
- **Security**: Chống SQL Injection (PDO), XSS.
