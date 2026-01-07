<?php
// Mock Cart Data
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [
        [
            'id' => 1,
            'name' => 'Dâu Tây Kem Tươi',
            'price' => 350000,
            'image' => 'https://plus.unsplash.com/premium_photo-1672192166373-3112bd260384?q=80&w=600&auto=format&fit=crop',
            'quantity' => 1
        ],
        [
            'id' => 2,
            'name' => 'Socola Hạnh Nhân',
            'price' => 420000,
            'image' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?q=80&w=600&auto=format&fit=crop',
            'quantity' => 2
        ]
    ];
}

$cart_items = $_SESSION['cart'];
$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$shipping = 30000;
$total = $subtotal + $shipping;

// Mock Login State for UI testing (Change to true/false to test)
// In reality, check if(isset($_SESSION['user']))
$is_logged_in = isset($_SESSION['user']);
?>

<div class="container mt-2 mb-2">
    <div class="text-center mb-2">
        <h1 class="section-title">Giỏ Hàng Của Bạn</h1>
    </div>

    <!-- State: Not Logged In Warning -->
    <?php if (!$is_logged_in): ?>
        <div class="glass-panel"
            style="padding: 15px; margin-bottom: 20px; background: rgba(255, 209, 220, 0.4); border-color: #ffb7c5; display: flex; justify-content: space-between; align-items: center;">
            <span><i class="fas fa-info-circle"></i> Bạn chưa đăng nhập. Hãy đăng nhập để lưu giỏ hàng và tích điểm thành
                viên.</span>
            <a href="auth/login.php" class="btn-glass"
                style="padding: 5px 15px; font-size: 0.9rem; background: rgba(255,255,255,0.6);">Đăng nhập ngay</a>
        </div>
    <?php else: ?>
        <!-- State: Logged In Welcome -->
        <div class="glass-panel"
            style="padding: 15px; margin-bottom: 20px; background: rgba(177, 156, 217, 0.2); border-color: var(--accent-color); display: flex; align-items: center;">
            <span><i class="fas fa-user-check"></i> Chào mừng trở lại! Bạn có <strong>350</strong> điểm tích lũy có thể sử
                dụng (Giảm 35.000đ).</span>
        </div>
    <?php endif; ?>

    <?php if (empty($cart_items)): ?>
        <div class="glass-panel text-center" style="padding: 50px;">
            <i class="fas fa-shopping-basket" style="font-size: 4rem; color: #ddd; margin-bottom: 20px;"></i>
            <h3>Giỏ hàng của bạn đang trống</h3>
            <p>Hãy dạo một vòng thực đơn và chọn món bánh yêu thích nhé!</p>
            <a href="index.php?page=menu" class="btn-glass btn-primary mt-1">Xem Thực Đơn</a>
        </div>
    <?php else: ?>
        <div style="display: flex; flex-wrap: wrap; gap: 30px;">
            <!-- Cart Items List -->
            <div style="flex: 2; min-width: 300px;">
                <div class="glass-panel" style="padding: 20px;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 1px solid rgba(0,0,0,0.1);">
                                <th style="text-align: left; padding-bottom: 15px;">Sản phẩm</th>
                                <th style="text-align: center; padding-bottom: 15px;">Số lượng</th>
                                <th style="text-align: right; padding-bottom: 15px;">Tạm tính</th>
                                <th style="width: 50px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_items as $item): ?>
                                <tr style="border-bottom: 1px solid rgba(0,0,0,0.05);">
                                    <td style="padding: 20px 0; display: flex; align-items: center; gap: 15px;">
                                        <img src="<?php echo $item['image']; ?>"
                                            style="width: 80px; height: 80px; border-radius: 10px; object-fit: cover;">
                                        <div>
                                            <h4 style="margin-bottom: 5px;">
                                                <?php echo $item['name']; ?>
                                            </h4>
                                            <span style="color: #888;">
                                                <?php echo number_format($item['price'], 0, ',', '.'); ?>đ
                                            </span>
                                        </div>
                                    </td>
                                    <td style="padding: 20px 0; text-align: center;">
                                        <div
                                            style="display: inline-flex; align-items: center; background: rgba(255,255,255,0.5); border-radius: 20px; padding: 5px;">
                                            <button
                                                style="width: 30px; height: 30px; border: none; background: transparent; cursor: pointer;">-</button>
                                            <input type="number" value="<?php echo $item['quantity']; ?>"
                                                style="width: 40px; text-align: center; border: none; background: transparent; outline: none; font-weight: 600;">
                                            <button
                                                style="width: 30px; height: 30px; border: none; background: transparent; cursor: pointer;">+</button>
                                        </div>
                                    </td>
                                    <td style="padding: 20px 0; text-align: right; font-weight: 600;">
                                        <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?>đ
                                    </td>
                                    <td style="padding: 20px 0; text-align: right;">
                                        <button style="background: none; border: none; color: #ff6b6b; cursor: pointer;"><i
                                                class="fas fa-trash-alt"></i></button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <div style="margin-top: 20px; text-align: left;">
                        <a href="index.php?page=menu" style="color: var(--accent-color); font-weight: 600;"><i
                                class="fas fa-arrow-left"></i> Tiếp tục mua sắm</a>
                    </div>
                </div>
            </div>

            <!-- Cart Summary - Changes based on state -->
            <div style="flex: 1; min-width: 250px;">
                <div class="glass-panel" style="padding: 25px;">
                    <h3 style="margin-bottom: 20px; border-bottom: 1px solid rgba(0,0,0,0.1); padding-bottom: 10px;">Cộng
                        Giỏ Hàng</h3>

                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                        <span style="color: #666;">Tạm tính:</span>
                        <strong>
                            <?php echo number_format($subtotal, 0, ',', '.'); ?>đ
                        </strong>
                    </div>

                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                        <span style="color: #666;">Phí vận chuyển:</span>
                        <strong>
                            <?php echo number_format($shipping, 0, ',', '.'); ?>đ
                        </strong>
                    </div>

                    <!-- Logged In Only: Discount Points -->
                    <?php if ($is_logged_in): ?>
                        <div
                            style="display: flex; justify-content: space-between; margin-bottom: 15px; color: var(--accent-color);">
                            <span><input type="checkbox" id="use_points"> <label for="use_points">Sử dụng điểm (350
                                    điểm)</label></span>
                            <strong>-35.000đ</strong>
                        </div>
                    <?php endif; ?>

                    <div style="border-top: 2px dashed rgba(0,0,0,0.1); margin: 20px 0;"></div>

                    <div style="display: flex; justify-content: space-between; margin-bottom: 30px; font-size: 1.2rem;">
                        <strong>Tổng cộng:</strong>
                        <strong style="color: var(--accent-color);">
                            <?php echo number_format($total, 0, ',', '.'); ?>đ
                        </strong>
                    </div>

                    <?php if ($is_logged_in): ?>
                        <a href="index.php?page=checkout" class="btn-glass btn-primary"
                            style="width: 100%; text-align: center; border: none;">Tiến Hành Thanh Toán</a>
                    <?php else: ?>
                        <a href="auth/login.php" class="btn-glass"
                            style="width: 100%; text-align: center; background: #666; color: white; border: none; margin-bottom: 10px;">Đăng
                            Nhập Để Thanh Toán</a>
                        <p style="text-align: center; font-size: 0.85rem; margin-top: 10px;">Hoặc <a
                                href="index.php?page=checkout&guest=true"
                                style="text-decoration: underline; color: var(--accent-color);">Mua hàng không cần tài khoản</a>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>