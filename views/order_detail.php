<?php
// Mock Order ID
$order_id = isset($_GET['id']) ? $_GET['id'] : 'ORD-2026-001';

// Mock Order Data (Testing 'confirmed' & 'unpaid' scenario)
$order = [
    'id' => $order_id,
    'date' => '07/01/2026 14:30',
    'status' => 'confirmed', // pending, confirmed, shipping, completed, failed, cancelled
    'payment_method' => 'Chuyển khoản ngân hàng',
    'payment_status' => 'unpaid', // unpaid, paid, refunded
    'shipping_method' => 'Giao hàng tiêu chuẩn',
    'customer' => [
        'name' => 'Nguyễn Văn A',
        'phone' => '0901234567',
        'address' => '123 Đường Nguyễn Huệ, Phường Bến Nghé, Quận 1, TP.HCM',
        'note' => 'Giao giờ hành chính'
    ],
    'items' => [
        [
            'name' => 'Dâu Tây Kem Tươi',
            'image' => 'https://plus.unsplash.com/premium_photo-1672192166373-3112bd260384?q=80&w=200&auto=format&fit=crop',
            'size' => 'Vừa (20cm)',
            'price' => 350000,
            'quantity' => 1
        ]
    ],
    'subtotal' => 350000,
    'shipping_fee' => 30000,
    'discount' => 0,
    'total' => 380000
];

// Calculation for timeline
$progress_width = '0%';
if ($order['status'] == 'pending')
    $progress_width = '10%';
if ($order['status'] == 'confirmed')
    $progress_width = '35%';
if ($order['status'] == 'shipping')
    $progress_width = '65%';
if ($order['status'] == 'completed')
    $progress_width = '100%';
?>

<link rel="stylesheet" href="assets/css/order_detail.css">

<div class="container mt-2 mb-2">
    <!-- Breadcrumb -->
    <div style="margin-bottom: 20px; font-size: 0.9rem;">
        <a href="index.php?page=profile" style="color: #888;">Tài khoản</a>
        <i class="fas fa-chevron-right" style="font-size: 0.7rem; margin: 0 10px; color: #ccc;"></i>
        <span style="color: var(--accent-color);">Chi tiết đơn hàng</span>
    </div>

    <div class="glass-panel" style="padding: 40px;">

        <!-- Header -->
        <div class="order-header-card">
            <div>
                <h1 class="order-id-large">Đơn hàng #<?php echo $order['id']; ?></h1>
                    <p class="order-meta">Ngày đặt: <?php echo $order['date']; ?></p>
            </div>
            <div style="text-align: right;">
                <!-- Payment Status Badge -->
                <?php
                $pay_color = ($order['payment_status'] == 'paid') ? '#22C55E' : (($order['payment_status'] == 'refunded') ? '#6B7280' : '#F59E0B');
                $pay_label = ($order['payment_status'] == 'paid') ? 'Đã thanh toán' : (($order['payment_status'] == 'refunded') ? 'Đã hoàn tiền' : 'Chưa thanh toán');
                ?>
                <span
                    style="display: inline-block; padding: 5px 15px; border-radius: 20px; background: <?php echo $pay_color; ?>20; color: <?php echo $pay_color; ?>; font-weight: 700; font-size: 0.9rem;">
                    <?php echo $pay_label; ?>
                </span>
            </div>
        </div>

        <!-- Timeline -->
        <div class="order-timeline">
            <div class="timeline-track"></div>
            <div class="timeline-progress"
                style="width: <?php echo ($order['status'] == 'cancelled' || $order['status'] == 'failed') ? '0%' : $progress_width; ?>;">
            </div>

            <!-- Step 1: Placed -->
            <div
                class="timeline-step <?php echo (!in_array($order['status'], ['cancelled', 'failed'])) ? 'completed' : ''; ?>">
                <div class="step-icon"><i class="fas fa-clipboard-check"></i></div>
                <div class="step-label">Đã đặt</div>
                <div class="step-time">07/01 14:30</div>
            </div>

            <!-- Step 2: Confirmed -->
            <div
                class="timeline-step <?php echo ($order['status'] == 'confirmed' || $order['status'] == 'shipping' || $order['status'] == 'completed') ? 'completed' : (($order['status'] == 'pending') ? '' : ''); ?>">
                <div class="step-icon"><i class="fas fa-user-check"></i></div> <!-- Changed Icon -->
                <div class="step-label">Đã xác nhận</div>
                <div class="step-time">
                    <?php echo ($order['status'] == 'pending') ? '---' : '07/01 14:45'; ?>
                </div>
            </div>

            <!-- Step 3: Shipping -->
            <div
                class="timeline-step <?php echo ($order['status'] == 'shipping' || $order['status'] == 'completed') ? 'active' : (($order['status'] == 'completed') ? 'completed' : ''); ?>">
                <div class="step-icon"><i class="fas fa-shipping-fast"></i></div>
                <div class="step-label">Đang giao</div>
                <div class="step-time">
                    <?php echo ($order['status'] == 'shipping' || $order['status'] == 'completed') ? '07/01 15:00' : '---'; ?>
                </div>
            </div>

            <!-- Step 4: Completed -->
            <div class="timeline-step <?php echo ($order['status'] == 'completed') ? 'completed' : ''; ?>">
                <div class="step-icon"><i class="fas fa-star"></i></div>
                <div class="step-label">Hoàn thành</div>
            </div>
        </div>

        <?php if ($order['status'] == 'cancelled'): ?>
            <div class="glass-panel"
                style="background: #FEE2E2; color: #EF4444; text-align: center; margin-bottom: 30px; font-weight: 600;">
                <i class="fas fa-times-circle"></i> Đơn hàng đã bị hủy
            </div>
        <?php endif; ?>

        <!-- Info Grid -->
        <div class="order-info-grid">
            <div class="glass-panel info-box" style="background: rgba(255,255,255,0.5); border: none;">
                <h3><i class="fas fa-map-marker-alt"></i> Địa chỉ nhận hàng</h3>
                <div class="info-content">
                    <p><strong><?php echo $order['customer']['name']; ?></strong></p>
                            <p><?php echo $order['customer']['phone']; ?></p>
                            <p style="color: #666;"><?php echo $order['customer']['address']; ?></p>
                                <?php if ($order['customer']['note']): ?>
                                <p style="margin-top: 10px; font-style: italic; color: #888;">
                                    "<?php echo $order['customer']['note']; ?>"</p>
                            <?php endif; ?>
                </div>
            </div>

            <div class="glass-panel info-box" style="background: rgba(255,255,255,0.5); border: none;">
                <h3><i class="fas fa-credit-card"></i> Thanh toán & Vận chuyển</h3> <!-- Updated Icon -->
                <div class="info-content">
                    <p><span style="color: #888;">Hình thức:</span> <?php echo $order['shipping_method']; ?></p>
                    <p><span style="color: #888;">Phương thức TT:</span> <?php echo $order['payment_method']; ?></p>
                        <!-- Display Payment Status again here for clarity -->
                    <p>
                        <span style="color: #888;">Trạng thái TT:</span>
                        <span style="color: <?php echo $pay_color; ?>; font-weight: 600;">
                            <?php echo $pay_label; ?>
                        </span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Products List -->
        <h3 style="margin-bottom: 20px; font-size: 1.2rem;">Sản phẩm</h3>
        <table class="order-items-table">
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th style="text-align: center;">Giá</th>
                    <th style="text-align: center;">Số lượng</th>
                    <th style="text-align: right;">Tạm tính</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($order['items'] as $item): ?>
                    <tr>
                        <td>
                            <div class="item-info">
                                <img src="<?php echo $item['image']; ?>" class="item-img" alt="Product">
                                <div>
                                    <h4 style="margin-bottom: 5px; font-size: 1rem;">
                                        <?php echo $item['name']; ?>
                                    </h4>
                                    <span class="item-meta">Size:
                                        <?php echo $item['size']; ?>
                                    </span>
                                </div>
                            </div>
                        </td>
                        <td style="text-align: center;">
                            <?php echo number_format($item['price'], 0, ',', '.'); ?>đ
                        </td>
                        <td style="text-align: center;">x
                            <?php echo $item['quantity']; ?>
                        </td>
                        <td style="text-align: right; font-weight: 600;">
                            <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?>đ
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Footer Summary -->
        <div class="order-footer">
            <div class="order-actions">
                <?php if ($order['status'] == 'pending'): ?>
                    <button class="btn-cancel">Hủy đơn hàng</button>
                <?php endif; ?>

                <?php if ($order['status'] == 'completed'): ?>
                    <button class="btn-glass btn-primary" style="padding: 10px 20px;">Đánh giá</button>
                    <button class="btn-glass" style="padding: 10px 20px;">Mua lại</button>
                <?php endif; ?>

                <a href="index.php?page=profile" class="btn-glass" style="padding: 10px 20px;">
                    <i class="fas fa-arrow-left"></i> Quay lại
                </a>
            </div>

            <div class="order-totals">
                <div class="total-row">
                    <span>Tạm tính</span>
                    <span>
                        <?php echo number_format($order['subtotal'], 0, ',', '.'); ?>đ
                    </span>
                </div>
                <div class="total-row">
                    <span>Phí vận chuyển</span>
                    <span>
                        <?php echo number_format($order['shipping_fee'], 0, ',', '.'); ?>đ
                    </span>
                </div>
                <div class="total-row">
                    <span>Giảm giá (Points)</span>
                    <span style="color: #22C55E;">-
                        <?php echo number_format($order['discount'], 0, ',', '.'); ?>đ
                    </span>
                </div>
                <div class="total-row final">
                    <span>Tổng cộng</span>
                    <span>
                        <?php echo number_format($order['total'], 0, ',', '.'); ?>đ
                    </span>
                </div>
            </div>
        </div>

    </div>
</div>