<?php
// Mock Post Data
$post = [
    'id' => 1,
    'title' => 'Cách bảo quản bánh kem tươi lâu nhất',
    'content' => '
        <p>Bánh kem là loại thực phẩm "khó chiều" bởi thành phần kem tươi và cốt bánh bông lan rất dễ bị khô hoặc chua nếu không được bảo quản đúng cách. Dưới đây là những bí quyết giúp bạn giữ trọn vị ngon của bánh trong nhiều ngày.</p>
        
        <h4>1. Bảo quản trong tủ lạnh</h4>
        <p>Đây là nguyên tắc bất di bất dịch. Bánh kem cần được giữ ở nhiệt độ từ 2-5 độ C. Tuy nhiên, tủ lạnh gia đình thường chứa nhiều loại thực phẩm khác nhau, dễ gây ám mùi cho bánh. Vì vậy, bạn nên:</p>
        <ul>
            <li>Để bánh trong hộp kín chuyên dụng.</li>
            <li>Nếu cắt bánh, hãy dùng màng bọc thực phẩm che kín mặt cắt để cốt bánh không bị khô.</li>
            <li>Tránh để gần các thực phẩm có mùi nồng như sầu riêng, mít, hành tỏi.</li>
        </ul>

        <h4>2. Thời gian bảo quản tối đa</h4>
        <p>Dù bảo quản kỹ đến đâu, bạn cũng nên sử dụng bánh trong thời gian khuyến nghị:</p>
        <ul>
            <li>Bánh kem tươi (whipping cream): 1-2 ngày.</li>
            <li>Bánh kem bơ (buttercream): 3-5 ngày.</li>
            <li>Bánh mousse/cheesecake: 2-3 ngày.</li>
        </ul>

        <h4>3. Cách xử lý bánh đã cắt dở</h4>
        <p>Một mẹo nhỏ là dùng lát bánh mì sandwich đậy lên mặt cắt của bánh kem, dùng tăm ghim lại. Bánh mì sẽ đóng vai trò như lớp rào chắn, ngăn không khí tiếp xúc trực tiếp làm khô cốt bánh.</p>
    ',
    'image' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?q=80&w=1000&auto=format&fit=crop',
    'date' => '05/01/2026',
    'author' => 'Admin',
    'category' => 'Mẹo vặt'
];
?>

<div class="container mt-2 mb-2">
    <div style="max-width: 800px; margin: 0 auto;">

        <!-- Breadcrumb -->
        <div style="margin-bottom: 20px; font-size: 0.9rem;">
            <a href="index.php?page=blog" style="color: #888;">Blog</a>
            <i class="fas fa-chevron-right" style="font-size: 0.7rem; margin: 0 10px; color: #ccc;"></i>
            <span style="color: var(--accent-color);">
                <?php echo $post['category']; ?>
            </span>
        </div>

        <article class="glass-panel" style="padding: 40px;">
            <header style="margin-bottom: 30px; text-align: center;">
                <div style="color: var(--accent-color); font-weight: 600; margin-bottom: 10px;">
                    <?php echo $post['category']; ?>
                </div>
                <h1
                    style="font-family: 'Quicksand', sans-serif; font-size: 2.2rem; margin-bottom: 20px; line-height: 1.3;">
                    <?php echo $post['title']; ?>
                </h1>
                <div style="color: #888; font-size: 0.9rem;">
                    <span><i class="far fa-user"></i>
                        <?php echo $post['author']; ?>
                    </span>
                    <span style="margin: 0 15px;">|</span>
                    <span><i class="far fa-calendar"></i>
                        <?php echo $post['date']; ?>
                    </span>
                </div>
            </header>

            <div
                style="margin-bottom: 40px; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <img src="<?php echo $post['image']; ?>" style="width: 100%; display: block;">
            </div>

            <div class="post-content" style="font-size: 1.1rem; line-height: 1.8; color: #4a4a4a;">
                <?php echo $post['content']; ?>
            </div>

            <div
                style="margin-top: 50px; padding-top: 30px; border-top: 1px dashed #ccc; display: flex; justify-content: space-between; align-items: center;">
                <span style="font-weight: 600;">Chia sẻ bài viết:</span>
                <div style="display: flex; gap: 10px;">
                    <button class="btn-glass"
                        style="width: 40px; height: 40px; padding: 0; display: flex; align-items: center; justify-content: center; color: #3b5998;"><i
                            class="fab fa-facebook-f"></i></button>
                    <button class="btn-glass"
                        style="width: 40px; height: 40px; padding: 0; display: flex; align-items: center; justify-content: center; color: #1da1f2;"><i
                            class="fab fa-twitter"></i></button>
                    <button class="btn-glass"
                        style="width: 40px; height: 40px; padding: 0; display: flex; align-items: center; justify-content: center; color: #c32aa3;"><i
                            class="fab fa-instagram"></i></button>
                </div>
            </div>
        </article>

    </div>
</div>

<style>
    .post-content h4 {
        font-family: 'Quicksand', sans-serif;
        font-size: 1.4rem;
        margin-top: 30px;
        margin-bottom: 15px;
        color: var(--text-color);
    }

    .post-content ul {
        margin-bottom: 20px;
        padding-left: 20px;
    }

    .post-content li {
        margin-bottom: 10px;
    }
</style>