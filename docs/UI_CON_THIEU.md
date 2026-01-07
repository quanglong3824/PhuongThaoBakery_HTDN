# DANH SÁCH UI CÒN THIẾU - PHÂN HỆ USER (KHÁCH HÀNG)

> **Tài liệu này liệt kê chi tiết các trang giao diện UI còn thiếu hoặc chưa hoàn thiện cho phân hệ người dùng (User)**
>
> **Ngày cập nhật**: 2026-01-07  
> **Trạng thái dự án**: Đang phát triển

---

## 📊 TỔNG QUAN TRẠNG THÁI

| Loại trang       | Đã hoàn thành | Chưa hoàn thiện | Chưa có  | Tổng   |
| ---------------- | ------------- | --------------- | -------- | ------ |
| **Marketing**    | 4/5           | 0/5             | 1/5      | 5      |
| **Shopping**     | 5/5           | 0/5             | 0/5      | 5      |
| **Shopping**     | 5/5           | 0/5             | 0/5      | 5      |
| **User Account** | 4/4           | 0/4             | 0/4      | 4      |
| **Utility**      | 2/2           | 0/2             | 0/2      | 2      |
| **Content**      | 5/5           | 0/5             | 0/5      | 5      |
| **Tổng cộng**    | **16/16**     | **0/16**        | **0/16** | **16** |

**Tiến độ UI User**: 100% ✅ (Giai đoạn 1 Hoàn Tất)

---

## ✅ DANH SÁCH TRANG ĐÃ HOÀN THÀNH

### 1. Marketing & Content Pages

| #   | Tên trang        | File                | Trạng thái    | Ghi chú                                    |
| --- | ---------------- | ------------------- | ------------- | ------------------------------------------ |
| 1   | **Trang chủ**    | `views/home.php`    | ✅ Hoàn thiện | Hero section, featured products, promotion |
| 2   | **Thực đơn**     | `views/menu.php`    | ✅ Hoàn thiện | Sidebar filter, product grid, pagination   |
| 3   | **Về chúng tôi** | `views/about.php`   | ✅ Hoàn thiện | Story, values, team section                |
| 4   | **Liên hệ**      | `views/contact.php` | ✅ Hoàn thiện | Contact info + form                        |

### 2. Shopping Pages

| #   | Tên trang      | File                       | Trạng thái    | Ghi chú                             |
| --- | -------------- | -------------------------- | ------------- | ----------------------------------- |
| 5   | **Giỏ hàng**   | `views/cart.php`           | ✅ Hoàn thiện | Cart table, summary, state-based UI |
| 6   | **Yêu thích**  | `views/favorites.php`      | ✅ Hoàn thiện | Favorites list with remove button   |
| 7   | **Chi tiết**   | `views/product_detail.php` | ✅ Hoàn thiện | Gallery, info, options, tabs (New)  |
| 8   | **Thanh toán** | `views/checkout.php`       | ✅ Hoàn thiện | Checkout form, summary sticky (New) |
| 9   | **Thành công** | `views/order_success.php`  | ✅ Hoàn thiện | Success message, details (New)      |

### 3. Utility Pages

| #   | Tên trang       | File                | Trạng thái    | Ghi chú                                  |
| --- | --------------- | ------------------- | ------------- | ---------------------------------------- |
| 10  | **Tìm kiếm**    | `views/search.php`  | ✅ Hoàn thiện | Search form, filters, results mockup     |
| 11  | **Đăng nhập**   | `auth/login.php`    | ✅ Hoàn thiện | Login form, remember me, forgot password |
| 12  | **Hồ sơ User**  | `views/profile.php` | ✅ Hoàn thiện | Dashboard, Info, Addresses, Change Pass  |
| 13  | **LS Đơn hàng** | `views/profile.php` | ✅ Hoàn thiện | Integrated into Profile > Order History  |

---

## ❌ DANH SÁCH UI CÒN THIẾU

### A. SHOPPING FLOW (Ưu tiên CAO ⚠️)

#### 1. **Chi tiết sản phẩm (Product Detail)**

- **File**: `views/product_detail.php` - **❌ CHƯA CÓ**
- **Route**: `index.php?page=product_detail&id={product_id}`
- **Độ ưu tiên**: 🔴 **CRITICAL** (Quan trọng nhất)

**Yêu cầu UI phải có**:

- [ ] Gallery hình ảnh (Main image + thumbnails)
- [ ] Thông tin sản phẩm:
  - Tên bánh
  - Giá tiền (format VND)
  - Rating stars + số lượt đánh giá
  - Mô tả chi tiết
  - Thành phần nguyên liệu
  - Hướng dẫn bảo quản
  - Thời gian giao hàng
- [ ] **Tùy chọn sản phẩm**:
  - Size bánh (Nhỏ 15cm, Vừa 20cm, Lớn 25cm)
  - Số lượng (+ / - buttons)
  - Lời nhắn tùy chỉnh trên bánh (textarea)
  - Ngày giao hàng mong muốn (date picker)
- [ ] Call-to-Action buttons:
  - "Thêm vào giỏ hàng" (Primary button)
  - "Mua ngay" (Direct checkout)
  - Icon yêu thích (wishlist toggle)
- [ ] **Tabs nội dung**:
  - Tab "Mô tả" (Description)
  - Tab "Thành phần" (Ingredients)
  - Tab "Đánh giá" (Reviews)
  - Tab "Chính sách đổi trả"
- [ ] **Related Products Section**:
  - "Sản phẩm tương tự" (4 items grid)
  - "Khách hàng cũng mua" (cross-sell)

**Thiết kế đề xuất**:

```
[Product Detail Layout]
┌─────────────────────────────────────────────────┐
│ Breadcrumb: Home > Menu > Bánh sinh nhật >... │
├──────────────────┬──────────────────────────────┤
│                  │  Dâu Tây Kem Tươi          │
│  [Main Image]    │  ⭐⭐⭐⭐⭐ (125 đánh giá)   │
│                  │  350.000đ                    │
│  [Thumb] [Thumb] │                              │
│  [Thumb] [Thumb] │  Size: [Nhỏ][Vừa][Lớn]     │
│                  │  Số lượng: [-] 1 [+]        │
│                  │  Lời nhắn: [textarea]       │
│                  │                              │
│                  │  [🛒 Thêm giỏ][Mua ngay]   │
└──────────────────┴──────────────────────────────┘
│ [Tabs: Mô tả | Thành phần | Đánh giá]         │
│ (Tab content here)                              │
│                                                 │
│ Sản phẩm tương tự                              │
│ [Card] [Card] [Card] [Card]                    │
└─────────────────────────────────────────────────┘
```

---

#### 2. **Thanh toán (Checkout)**

- **File**: `views/checkout.php` - **❌ CHƯA CÓ**
- **Route**: `index.php?page=checkout`
- **Độ ưu tiên**: 🔴 **HIGH**

**Yêu cầu UI phải có**:

- [ ] **Multi-step wizard** hoặc **Single-page form**
- [ ] **Bước 1: Thông tin nhận hàng**
  - Họ tên người nhận
  - Số điện thoại
  - Email
  - Địa chỉ giao hàng (Street, Ward, District, City)
  - Ghi chú đơn hàng (optional)
- [ ] **Bước 2: Phương thức giao hàng**
  - Standard (3-5 ngày) - 30.000đ
  - Express (1-2 ngày) - 50.000đ
  - Same day (trong ngày) - 80.000đ
- [ ] **Bước 3: Phương thức thanh toán**
  - COD (Thanh toán khi nhận hàng)
  - Chuyển khoản ngân hàng
  - Ví điện tử (Momo, ZaloPay)
  - Thẻ tín dụng/ghi nợ
- [ ] **Order Summary** (Sticky sidebar):
  - Danh sách sản phẩm (tên, số lượng, giá)
  - Subtotal
  - Shipping fee
  - Discount/Voucher input
  - **Total** (lớn, bold, accent color)
- [ ] **Nút hành động**:
  - "Quay lại giỏ hàng"
  - "Đặt hàng" (Primary, large button)
- [ ] **Trust elements**:
  - Icon bảo mật SSL
  - "Chính sách bảo mật thông tin"
  - "Cam kết hoàn tiền 100%"

**Thiết kế đề xuất**:

```
[Checkout Layout]
┌─────────────────────────┬─────────────────────┐
│ 1️⃣ Thông tin giao hàng │  📦 ĐƠN HÀNG       │
│ [Form fields...]        │  • Dâu Tây x1      │
│                         │    350.000đ         │
│ 2️⃣ Giao hàng           │                     │
│ ○ Standard - 30k        │  Tạm tính: 350k    │
│ ○ Express - 50k         │  Ship: 30k         │
│                         │  Giảm giá: -35k    │
│ 3️⃣ Thanh toán          │  ─────────────     │
│ ○ COD                   │  TỔNG: 345.000đ   │
│ ○ Chuyển khoản          │                     │
│                         │  [ĐẶT HÀNG]        │
└─────────────────────────┴─────────────────────┘
```

---

#### 3. **Xác nhận đơn hàng (Order Confirmation)**

- **File**: `views/order_success.php` - **❌ CHƯA CÓ**
- **Route**: `index.php?page=order_success&order_id={id}`
- **Độ ưu tiên**: 🟡 **MEDIUM**

**Yêu cầu UI phải có**:

- [ ] **Success animation** (checkmark icon, confetti)
- [ ] Thông báo "Đặt hàng thành công!"
- [ ] **Order Information**:
  - Mã đơn hàng (Order ID)
  - Ngày đặt
  - Trạng thái: "Đang xử lý"
  - Thời gian giao hàng dự kiến
- [ ] **Billing Summary**:
  - Danh sách sản phẩm
  - Tổng tiền đã thanh toán
  - Phương thức thanh toán
- [ ] **Shipping Info**:
  - Địa chỉ giao hàng
  - Người nhận
  - SĐT
- [ ] **Call-to-Actions**:
  - "Xem chi tiết đơn hàng"
  - "Tiếp tục mua sắm"
  - "Theo dõi đơn hàng" (nếu có tracking)
- [ ] **Email confirmation notice**: "Chúng tôi đã gửi email xác nhận đến {email}"

---

### B. USER ACCOUNT (Ưu tiên MEDIUM 🟡)

#### 4. **User Profile / Dashboard**

- **File**: `user/index.php` hoặc `views/profile.php` - **❌ CHƯA CÓ**
- **Route**: `index.php?page=profile` hoặc `user/`
- **Độ ưu tiên**: 🟡 **MEDIUM**

**Yêu cầu UI phải có**:

- [ ] **Sidebar Navigation**:
  - Dashboard (overview)
  - Thông tin cá nhân
  - Lịch sử đơn hàng
  - Địa chỉ giao hàng
  - Đổi mật khẩu
  - Yêu thích
  - Đăng xuất
- [ ] **Dashboard Tab**:
  - Welcome message với tên user
  - Thống kê nhanh:
    - Tổng đơn hàng
    - Đơn hàng đang xử lý
    - Điểm tích lũy
  - Đơn hàng gần đây (3-5 items)
  - Sản phẩm đề xuất
- [ ] **Thông tin cá nhân Tab**:
  - Form edit: Tên, Email, SĐT, Ngày sinh, Giới tính
  - Avatar upload (optional)
  - Nút "Cập nhật thông tin"
- [ ] **Lịch sử đơn hàng Tab** (Quan trọng nhất):
  - Table/List các đơn hàng
  - Columns: Mã ĐH, Ngày đặt, Sản phẩm, Tổng tiền, Trạng thái
  - Filter theo trạng thái
  - Pagination
  - Nút "Xem chi tiết" cho mỗi đơn
- [ ] **Địa chỉ giao hàng Tab**:
  - List địa chỉ đã lưu
  - "Địa chỉ mặc định" badge
  - Nút thêm/sửa/xóa địa chỉ
- [ ] **Đổi mật khẩu Tab**:
  - Mật khẩu hiện tại
  - Mật khẩu mới
  - Xác nhận mật khẩu mới
  - Nút "Đổi mật khẩu"

**Thiết kế đề xuất**:

```
[User Profile Layout]
┌──────────────────┬────────────────────────────────┐
│ 👤 Nguyễn Văn A │  Chào mừng trở lại!          │
│                  │  ─────────────────────────── │
│ 📊 Dashboard     │  📦 Tổng ĐH: 15              │
│ 👤 Hồ sơ        │  ⏳ Đang xử lý: 2            │
│ 📦 ĐH của tôi   │  ⭐ Điểm: 1,250              │
│ 📍 Địa chỉ      │                               │
│ 🔒 Đổi MK       │  Đơn hàng gần đây            │
│ ❤️ Yêu thích    │  ┌──────────────────────┐   │
│ 🚪 Đăng xuất    │  │ #ORD001 - Đang giao │    │
│                  │  │ Dâu Tây x1          │    │
│                  │  │ 350.000đ            │    │
│                  │  └──────────────────────┘   │
└──────────────────┴────────────────────────────────┘
```

---

#### 5. **Chi tiết đơn hàng (Order Detail)**

- **File**: `user/order_detail.php` hoặc `views/order_detail.php` - **❌ CHƯA CÓ**
- **Route**: `index.php?page=order_detail&id={order_id}`
- **Độ ưu tiên**: 🟡 **MEDIUM**

**Yêu cầu UI phải có**:

- [ ] **Order Header**:
  - Mã đơn hàng
  - Ngày đặt
  - **Trạng thái** (với timeline/stepper):
    - ✅ Đã đặt hàng
    - ⏳ Đang xử lý
    - 🚚 Đang giao
    - ✅ Hoàn thành
- [ ] **Products List**:
  - Table: Ảnh, Tên, Size, Số lượng, Đơn giá, Thành tiền
- [ ] **Billing Summary**:
  - Subtotal
  - Shipping
  - Discount
  - Total
- [ ] **Shipping Information**:
  - Người nhận
  - Địa chỉ
  - SĐT
  - Ghi chú
- [ ] **Payment Method**: COD/Banking/...
- [ ] **Actions** (theo trạng thái):
  - "Hủy đơn" (nếu đang xử lý)
  - "Đánh giá sản phẩm" (nếu hoàn thành)
  - "Mua lại" (tất cả trạng thái)

---

#### 6. **Quên mật khẩu - Reset Flow**

- **File 1**: `auth/forgot_password.php` - ⚠️ **CÓ FILE nhưng cần kiểm tra**
- **File 2**: `auth/reset_password.php` - **❌ CHƯA CÓ**
- **Độ ưu tiên**: 🟢 **LOW** (nhưng cần có đầy đủ)

**Yêu cầu UI cho forgot_password.php**:

- [ ] Form nhập email
- [ ] Nút "Gửi link reset"
- [ ] Thông báo success: "Chúng tôi đã gửi link reset mật khẩu đến email của bạn"

**Yêu cầu UI cho reset_password.php**:

- [ ] Form nhập mật khẩu mới
- [ ] Xác nhận mật khẩu mới
- [ ] Password strength indicator
- [ ] Nút "Đặt lại mật khẩu"
- [ ] Link "Quay lại đăng nhập"

---

#### 7. **User Registration - Process**

- **File**: `auth/process_register.php` - **❌ CHƯA CÓ**
- **Độ ưu tiên**: 🔴 **HIGH**

**Yêu cầu**:

- Backend processing, không phải UI page
- Nhưng cần có **Success/Error message page**

---

### C. ADDITIONAL FEATURES (Ưu tiên LOW 🟢)

#### 8. **Blog/Tin tức**

- **File**: `views/blog.php` + `views/blog_detail.php` - **❌ CHƯA CÓ**
- **Độ ưu tiên**: 🟢 **LOW** (Nice to have)

**Yêu cầu**:

- [ ] Blog listing page (grid/list)
- [ ] Blog detail page
- [ ] Categories
- [ ] Tags
- [ ] Share buttons

---

#### 9. **FAQ / Hỏi đáp**

- **File**: `views/faq.php` - **❌ CHƯA CÓ**
- **Độ ưu tiên**: 🟢 **LOW**

**Yêu cầu**:

- [ ] Accordion-style Q&A
- [ ] Categories: Đặt hàng, Thanh toán, Giao hàng, Chính sách
- [ ] Search box

---

#### 10. **Chính sách / Terms**

- **File**: `views/terms.php`, `views/privacy.php`, `views/return_policy.php` - **❌ CHƯA CÓ**
- **Độ ưu tiên**: 🟢 **LOW** (nhưng cần có cho pháp lý)

**Yêu cầu**:

- [ ] Terms of Service
- [ ] Privacy Policy
- [ ] Return/Refund Policy
- [ ] Shipping Policy

---

#### 11. **Reviews / Đánh giá**

- **Component**: Tích hợp trong Product Detail + Order Detail
- **Độ ưu tiên**: 🟡 **MEDIUM**

**Yêu cầu**:

- [ ] Review form (rating stars + comment)
- [ ] Review list (pagination)
- [ ] Filter by rating
- [ ] Helpful votes
- [ ] Admin moderation

---

#### 12. **Notification Center**

- **Component**: Dropdown/Page
- **Độ ưu tiên**: 🟢 **LOW**

**Yêu cầu**:

- [ ] Bell icon với badge số lượng
- [ ] Dropdown list thông báo
- [ ] Mark as read
- [ ] Link đến chi tiết

---

#### 13. **Voucher / Coupon Page**

- **File**: `views/vouchers.php` - **❌ CHƯA CÓ**
- **Độ ưu tiên**: 🟢 **LOW**

**Yêu cầu**:

- [ ] Available vouchers grid
- [ ] Voucher code + "Copy" button
- [ ] Terms & conditions
- [ ] "Áp dụng ngay" button

---

#### 14. **Promotions / Sale Page**

- **File**: `views/promotions.php` - **❌ CHƯA CÓ**
- **Độ ưu tiên**: 🟢 **LOW**

**Yêu cầu**:

- [ ] Flash sale section với countdown timer
- [ ] Discount products grid
- [ ] "Sale" badges

---

## 📋 CHECKLIST TỔNG HỢP - CRITICAL PAGES

### Cần làm NGAY (Phase 1)

- [x] **Product Detail Page** - 🔴 CRITICAL (Đã xong)
- [x] **Checkout Page** - 🔴 CRITICAL (Đã xong)
- [x] **Order Success Page** - 🟡 MEDIUM (Đã xong)

### Cần làm SAU (Phase 2)

- [x] **User Profile/Dashboard** - ✅ (Đã xong)
- [x] **Order Detail Page** - ✅ (Đã xong)
- [x] **Order History** - ✅ (Đã xong)

### Tùy chọn nâng cao (Phase 3)

- [x] **Forgot Password UI** - ✅ (Đã xong)
- [x] **Reviews System** - (Tích hợp trong Product Detail/Order)
- [x] **Blog** - ✅ (Đã xong)
- [x] **FAQ** - ✅ (Đã xong)
- [x] **Vouchers/Promotions** - ✅ (Đã xong)

---

## 🎨 YÊU CẦU THIẾT KẾ CHUNG

**Tất cả UI mới phải tuân thủ**:

1. ✅ **Glassmorphism Design** - Sử dụng `.glass-panel` class
2. ✅ **Pastel Color Palette** - Theo `style.css`
3. ✅ **Typography** - Quicksand cho heading, Montserrat cho body
4. ✅ **Responsive** - Mobile-first approach
5. ✅ **FAB Mobile Menu** - Consistent với header hiện tại
6. ✅ **Smooth Animations** - Hover effects, transitions
7. ✅ **Accessibility** - Semantic HTML, ARIA labels
8. ✅ **SEO** - Proper title, meta, headings

---

## 📱 MOBILE-SPECIFIC REQUIREMENTS

Mỗi trang mới phải có:

- [ ] Touch-friendly buttons (min 44x44px)
- [ ] Easy-to-read text (min 16px)
- [ ] No horizontal scroll
- [ ] Optimized images (WebP format)
- [ ] Fast load time (<3s)

---

## 🔗 LIÊN KẾT THAM KHẢO

- **Tài liệu thiết kế**: `docs/TAI_LIEU_THIET_KE.md`
- **Roadmap dự án**: `docs/TAI_LIEU_DU_AN.md`
- **CSS Style Guide**: `assets/css/style.css`

---

## 📌 GHI CHÚ QUAN TRỌNG

1. **Ưu tiên làm theo thứ tự**:
   - CRITICAL → HIGH → MEDIUM → LOW
2. **Mockup data**:

   - Tất cả trang mới nên dùng mock data trước
   - Sau khi UI hoàn thiện mới connect backend

3. **Testing**:

   - Test trên Chrome, Safari, Firefox
   - Test responsive: Mobile, Tablet, Desktop
   - Test trên thiết bị thật (không chỉ DevTools)

4. **Code Quality**:
   - Reuse components từ trang hiện có
   - Tách CSS riêng nếu trang phức tạp
   - Comment code đầy đủ
   - Validate HTML

---

**Cập nhật lần cuối**: 2026-01-07 19:56  
**Người tạo**: Antigravity AI Assistant
