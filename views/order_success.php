<?php
// Mock Order Data (Get from ID)
$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : 'ORD-2026-UNKNOWN';
?>

<link rel="stylesheet" href="assets/css/order_success.css">

<div class="container mt-2 mb-2">
    <div class="glass-panel success-container" style="padding: 50px;">

        <div class="success-icon-wrapper">
            <i class="fas fa-check success-icon"></i>
        </div>

        <h1 class="section-title" style="margin-bottom: 10px;">Đặt Hàng Thành Công!</h1>
        <p style="font-size: 1.1rem; color: #555;">Cảm ơn bạn đã tin tưởng PhuongThaoBakery.</p>

        <div class="order-id">
            Mã đơn hàng: <span>#
                <?php echo $order_id; ?>
            </span>
        </div>

        <p style="max-width: 600px; margin: 0 auto; line-height: 1.6; color: #666;">
            Chúng tôi đã gửi email xác nhận đến <strong>nguyenvanA@email.com</strong>.
            Nhân viên của chúng tôi sẽ sớm liên hệ để xác nhận đơn hàng của bạn trong vòng 15 phút.
        </p>

        <!-- Order Details Grid -->
        <div class="order-info">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px;">
                <div class="info-group">
                    <span class="info-label">Ngày đặt hàng</span>
                    <span class="info-content">
                        <?php echo date('d/m/Y H:i'); ?>
                    </span>
                </div>
                <div class="info-group">
                    <span class="info-label">Phương thức thanh toán</span>
                    <span class="info-content">COD - Thanh toán khi nhận hàng</span>
                </div>
                <div class="info-group">
                    <span class="info-label">Tổng thanh toán</span>
                    <span class="info-content" style="color: var(--accent-color); font-weight: 700;">380.000đ</span>
                </div>
                <div class="info-group">
                    <span class="info-label">Địa chỉ giao hàng</span>
                    <span class="info-content">123 Đường ABC, Quận 1, TP.HCM</span>
                </div>
            </div>
        </div>

        <div class="success-actions">
            <a href="index.php" class="btn-glass btn-home">Về Trang Chủ</a>
            <a href="#" class="btn-track">Theo Dõi Đơn Hàng</a>
        </div>

    </div>
</div>