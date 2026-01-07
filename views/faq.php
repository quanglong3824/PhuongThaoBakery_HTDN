<?php
// Mock Data for FAQ
$faqs = [
    'delivery' => [
        'title' => 'Giao Hàng & Vận Chuyển',
        'items' => [
            ['q' => 'Phí giao hàng được tính như thế nào?', 'a' => 'Phí giao hàng phụ thuộc vào khoảng cách từ cửa hàng đến địa chỉ của bạn. Miễn phí giao hàng cho đơn từ 500k trong bán kính 5km.'],
            ['q' => 'Thời gian giao hàng bao lâu?', 'a' => 'Thông thường chúng tôi giao trong vòng 60-90 phút đối với bánh có sẵn. Bánh đặt thiết kế riêng cần đặt trước tối thiểu 24h.'],
            ['q' => 'Tôi có thể hẹn giờ giao hàng không?', 'a' => 'Có, bạn hoàn toàn có thể chọn ngày và giờ giao hàng mong muốn khi đặt hàng.']
        ]
    ],
    'product' => [
        'title' => 'Sản Phẩm & Bảo Quản',
        'items' => [
            ['q' => 'Bánh bảo quản được bao lâu?', 'a' => 'Bánh kem tươi ngon nhất khi dùng trong ngày. Nếu bảo quản tủ mát (2-4 độ C), bánh có thể để được 2-3 ngày.'],
            ['q' => 'Bánh có ngọt quá không?', 'a' => 'Chúng tôi theo đuổi phong cách "ngọt thanh", giảm 30% lượng đường so với công thức truyền thống để tốt hơn cho sức khỏe.'],
            ['q' => 'Cửa hàng có bánh cho người ăn kiêng/tiểu đường không?', 'a' => 'Có, chúng tôi có dòng bánh Healthy sử dụng đường ăn kiêng và bột nguyên cám. Vui lòng xem danh mục "Healthy" trên menu.']
        ]
    ],
    'payment' => [
        'title' => 'Thanh Toán & Đổi Trả',
        'items' => [
            ['q' => 'Tôi có thể thanh toán bằng cách nào?', 'a' => 'Chúng tôi chấp nhận tiền mặt (COD), chuyển khoản ngân hàng, ví MoMo và ZaloPay.'],
            ['q' => 'Chính sách đổi trả như thế nào?', 'a' => 'Nếu bánh bị biến dạng hoặc hư hỏng trong quá trình vận chuyển do lỗi của shipper, chúng tôi sẽ đổi bánh mới hoặc hoàn tiền 100% cho bạn.']
        ]
    ]
];
?>

<div class="container mt-2 mb-2">
    <div class="text-center mb-2">
        <h1 class="section-title">Câu Hỏi Thường Gặp</h1>
        <p>Giải đáp những thắc mắc phổ biến nhất của khách hàng</p>
    </div>

    <!-- Search Box -->
    <div style="max-width: 600px; margin: 0 auto 50px;">
        <div class="glass-panel" style="padding: 10px 20px; display: flex; align-items: center; border-radius: 50px;">
            <i class="fas fa-search" style="color: #888; margin-right: 15px;"></i>
            <input type="text" placeholder="Bạn cần tìm thông tin gì?"
                style="border: none; background: transparent; width: 100%; outline: none; font-size: 1rem; padding: 10px 0;">
        </div>
    </div>

    <div style="max-width: 800px; margin: 0 auto;">

        <?php foreach ($faqs as $category): ?>
            <div class="glass-panel" style="margin-bottom: 30px; padding: 30px;">
                <h2
                    style="color: var(--accent-color); margin-bottom: 20px; font-size: 1.5rem; border-bottom: 2px solid rgba(0,0,0,0.05); padding-bottom: 10px;">
                    <?php echo $category['title']; ?>
                </h2>

                <div style="display: flex; flex-direction: column; gap: 15px;">
                    <?php foreach ($category['items'] as $item): ?>
                        <details
                            style="background: rgba(255,255,255,0.5); border-radius: 15px; padding: 15px; cursor: pointer; transition: all 0.3s;">
                            <summary
                                style="font-weight: 600; list-style: none; display: flex; align-items: center; justify-content: space-between;">
                                <?php echo $item['q']; ?>
                                <i class="fas fa-chevron-down" style="font-size: 0.8rem; color: #888;"></i>
                            </summary>
                            <p
                                style="margin-top: 15px; color: #555; line-height: 1.6; border-top: 1px solid rgba(0,0,0,0.05); padding-top: 10px;">
                                <?php echo $item['a']; ?>
                            </p>
                        </details>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="text-center mt-2">
            <p>Vẫn chưa tìm thấy câu trả lời?</p>
            <a href="index.php?page=contact" class="btn-glass btn-primary" style="margin-top: 10px;">Liên hệ ngay</a>
        </div>

    </div>
</div>

<style>
    details[open] {
        background: white !important;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    details[open] summary i {
        transform: rotate(180deg);
    }
</style>