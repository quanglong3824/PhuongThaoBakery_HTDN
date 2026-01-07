<?php
// Mock Favorites Data
$favorites = [
    [
        'id' => 1,
        'name' => 'Bánh Kem Dâu Tây',
        'price' => 350000,
        'image' => 'assets/images/cake1.jpg', // Placeholder
        'rating' => 5
    ],
    [
        'id' => 3,
        'name' => 'Donut Cầu Vồng',
        'price' => 25000,
        'image' => 'assets/images/cake3.jpg', // Placeholder
        'rating' => 4.5
    ]
];
?>

<div class="container mt-2 mb-2">
    <h1 class="section-title">Sản Phẩm Yêu Thích</h1>

    <?php if (empty($favorites)): ?>
        <div class="text-center" style="padding: 50px;">
            <p>Bạn chưa có sản phẩm yêu thích nào.</p>
            <a href="index.php?page=menu" class="btn-glass" style="margin-top: 10px;">Khám phá ngay</a>
        </div>
    <?php else: ?>
        <div class="product-grid">
            <?php foreach ($favorites as $product): ?>
                <div class="product-card glass-panel" style="padding: 0; overflow: hidden;">
                    <div class="product-image" style="height: 200px; background: #eee; position: relative;">
                        <span
                            style="position: absolute; top: 10px; right: 10px; background: white; border-radius: 50%; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; color: var(--accent-color); cursor: pointer; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                            <i class="fas fa-heart"></i>
                        </span>
                        <!-- Mock Image -->
                        <div
                            style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #ccc;">
                            <i class="fas fa-image fa-3x"></i>
                        </div>
                    </div>
                    <div class="product-info" style="padding: 15px;">
                        <div style="color: #FFD700; font-size: 0.8rem; margin-bottom: 5px;">
                            <?php for ($i = 0; $i < floor($product['rating']); $i++)
                                echo '<i class="fas fa-star"></i>'; ?>
                        </div>
                        <h3 style="font-size: 1.1rem; margin-bottom: 5px;">
                            <?php echo $product['name']; ?>
                        </h3>
                        <p style="color: var(--accent-color); font-weight: 700; margin-bottom: 15px;">
                            <?php echo number_format($product['price'], 0, ',', '.'); ?>đ
                        </p>
                        <a href="index.php?page=product_detail&id=<?php echo $product['id']; ?>" class="btn-glass"
                            style="width: 100%; text-align: center; display: block;">Xem chi tiết</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>