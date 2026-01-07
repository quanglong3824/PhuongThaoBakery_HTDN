<?php
$categories = [];
if (isset($conn)) {
    try {
        $stmt_cat = $conn->prepare("SELECT * FROM categories WHERE is_active = 1");
        $stmt_cat->execute();
        $categories = $stmt_cat->fetchAll();
    } catch (PDOException $e) {
        $categories = [];
    }
}

// Fetch Products
$products = [];
if (isset($conn)) {
    try {
        $stmt_prod = $conn->prepare("SELECT * FROM products WHERE is_active = 1");
        $stmt_prod->execute();
        $products = $stmt_prod->fetchAll();
    } catch (PDOException $e) {
        $products = [];
    }
}
?>

<div class="container mt-2 mb-2">
    <!-- Page Header & Suggestions (Carousel-like) -->
    <div class="text-center mb-2">
        <h1 class="section-title">Thực Đơn Của Chúng Tôi</h1>
        <p class="mb-1">Khám phá thế giới ngọt ngào với hơn 10+ loại bánh được làm mới mỗi ngày.</p>

        <!-- Suggestions Tags -->
        <div style="display: flex; justify-content: center; gap: 10px; flex-wrap: wrap; margin-bottom: 30px;">
            <span style="font-size: 0.9rem; color: #666; display: flex; align-items: center;"><i
                    class="fas fa-lightbulb" style="color: var(--accent-color); margin-right: 5px;"></i> Gợi ý hôm
                nay:</span>
            <a href="#" class="btn-glass" style="padding: 5px 15px; font-size: 0.85rem; border-radius: 15px;">Ít
                ngọt</a>
            <a href="#" class="btn-glass"
                style="padding: 5px 15px; font-size: 0.85rem; border-radius: 15px;">Healthy</a>
            <a href="#" class="btn-glass" style="padding: 5px 15px; font-size: 0.85rem; border-radius: 15px;">Best
                Seller</a>
            <a href="#" class="btn-glass" style="padding: 5px 15px; font-size: 0.85rem; border-radius: 15px;">Mùa dâu
                tây</a>
        </div>
    </div>

    <div style="display: flex; flex-wrap: wrap; gap: 30px;">
        <!-- Sidebar Filters -->
        <aside style="flex: 1; min-width: 250px;">
            <div class="glass-panel" style="padding: 25px; position: sticky; top: 100px;">
                <!-- Search -->
                <div style="margin-bottom: 30px;">
                    <h3 style="margin-bottom: 15px; font-size: 1.2rem;">Tìm kiếm</h3>
                    <div style="position: relative;">
                        <input type="text" placeholder="Tìm tên bánh..."
                            style="width: 100%; padding: 10px 10px 10px 40px; border-radius: 10px; border: 1px solid rgba(255,255,255,0.6); background: rgba(255,255,255,0.5); outline: none;">
                        <i class="fas fa-search"
                            style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #888; font-size: 0.9rem;"></i>
                    </div>
                </div>

                <!-- Categories -->
                <div style="margin-bottom: 30px;">
                    <h3 style="margin-bottom: 15px; font-size: 1.2rem;">Danh Mục</h3>
                    <ul style="display: flex; flex-direction: column; gap: 10px;">
                        <!-- All Categories Link -->
                        <li>
                            <a href="index.php?page=menu"
                                style="display: flex; justify-content: space-between; align-items: center; padding: 8px 12px; border-radius: 8px; transition: all 0.2s; background: <?php echo !isset($_GET['category']) ? 'rgba(255,255,255,0.6)' : 'transparent'; ?>">
                                <span>Tất cả bánh</span>
                            </a>
                        </li>

                        <!-- DB Categories -->
                        <?php foreach ($categories as $cat): ?>
                            <li>
                                <a href="index.php?page=menu&category=<?php echo $cat['slug']; ?>"
                                    style="display: flex; justify-content: space-between; align-items: center; padding: 8px 12px; border-radius: 8px; transition: all 0.2s; background: <?php echo (isset($_GET['category']) && $_GET['category'] == $cat['slug']) ? 'rgba(255,255,255,0.6)' : 'transparent'; ?>">
                                    <span>
                                        <?php echo $cat['name']; ?>
                                    </span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Price Filter -->
                <div style="margin-bottom: 30px;">
                    <h3 style="margin-bottom: 15px; font-size: 1.2rem;">Khoảng Giá</h3>
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="checkbox" style="margin-right: 10px;"> Dưới 100.000đ
                        </label>
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="checkbox" style="margin-right: 10px;"> 100.000đ - 300.000đ
                        </label>
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="checkbox" style="margin-right: 10px;"> 300.000đ - 500.000đ
                        </label>
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="checkbox" style="margin-right: 10px;"> Trên 500.000đ
                        </label>
                    </div>
                </div>

                <button class="btn-glass btn-primary" style="width: 100%; border: none;">Áp dụng bộ lọc</button>
            </div>
        </aside>

        <!-- Main Content -->
        <div style="flex: 3; min-width: 300px;">
            <!-- Sort & Results Count -->
            <div class="glass-panel"
                style="padding: 15px 25px; margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; border-radius: 15px;">
                <span>Hiển thị <strong>8</strong> trong <strong>56</strong> sản phẩm</span>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span>Sắp xếp:</span>
                    <select
                        style="padding: 8px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.6); background: rgba(255,255,255,0.5); outline: none;">
                        <option>Mới nhất</option>
                        <option>Giá: Thấp đến Cao</option>
                        <option>Giá: Cao đến Thấp</option>
                        <option>Đánh giá cao</option>
                    </select>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="product-grid" style="grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));">
                <?php foreach ($products as $product): ?>
                    <div class="glass-panel product-card"
                        onclick="window.location.href='index.php?page=product_detail&id=<?php echo $product['id']; ?>'"
                        style="cursor: pointer;">
                        <img src="<?php echo $product['image']; ?>" class="product-img">
                        <h3 class="product-name" style="font-size: 1.1rem;">
                            <?php echo $product['name']; ?>
                        </h3>

                        <div style="color: #FFD700; font-size: 0.9rem; margin-bottom: 5px;">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>

                        <p class="product-price">
                            <?php echo number_format($product['base_price'], 0, ',', '.'); ?>đ
                        </p>

                        <div class="product-actions" style="margin-top: 15px;">
                            <a href="index.php?page=product_detail&id=<?php echo $product['id']; ?>" class="btn-glass"
                                style="padding: 8px 15px; width: 100%; font-size: 0.9rem; border-radius: 50px; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                                Thêm vào giỏ <i class="fas fa-plus" style="font-size: 0.8rem; margin-left: 5px;"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <div style="display: flex; justify-content: center; gap: 10px; margin-top: 40px;">
                <a href="#" class="btn-glass"
                    style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; padding: 0;"><i
                        class="fas fa-chevron-left"></i></a>
                <a href="#" class="btn-glass btn-primary"
                    style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; padding: 0; border: none;">1</a>
                <a href="#" class="btn-glass"
                    style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; padding: 0;">2</a>
                <a href="#" class="btn-glass"
                    style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; padding: 0;">3</a>
                <a href="#" class="btn-glass"
                    style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; padding: 0;"><i
                        class="fas fa-chevron-right"></i></a>
            </div>
        </div>
    </div>
</div>