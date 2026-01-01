<?php
// Kết nối DB
require __DIR__ . '/../db/db.php';

// Lấy dữ liệu blog
$sql = "SELECT * FROM blog_posts ORDER BY id ASC";
$result = $conn->query($sql);

// Session
session_start();
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Blog</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/DACS/home/style.css">
    <link rel="stylesheet" href="/DACS/blog/blog.css">
</head>

<body>

<?php include __DIR__ . '/../components/header.php'; ?>

<!-- BANNER -->
<section class="blog-banner">
    <div class="banner-overlay"></div>
    <div class="banner-content">
        <h1>#Mỗi Ngày Một Niềm Vui</h1>
        <p>Chia Sẻ Những Bài Học, Cảm Nghĩ Của Bạn Về Khoảnh Khắc Mà Bạn Tâm Đắc!</p>
    </div>
</section>

<!-- BLOG LIST -->
<div class="blog-container">

<?php while ($row = $result->fetch_assoc()): ?>

    <?php
        // RÚT GỌN NỘI DUNG (an toàn tiếng Việt)
        $excerpt = mb_substr(strip_tags($row['description']), 0, 180) . '...';
    ?>

    <div class="blog-post">

        <!-- NGÀY TẠO -->
        <div class="post-number">
            <?= date("d/m", strtotime($row['created_at'])) ?>
        </div>

        <!-- NỘI DUNG -->
        <div class="post-content">

            <!-- ẢNH -->
            <img 
                src="<?= htmlspecialchars($row['image_url']) ?>" 
                alt="<?= htmlspecialchars($row['title']) ?>">

            <!-- CHỮ -->
            <div class="post-text">
                <h3><?= htmlspecialchars($row['title']) ?></h3>

                <p><?= htmlspecialchars($excerpt) ?></p>

                <!-- CONTINUE READING -->
                <a 
                    href="/DACS/blog/post.php?id=<?= $row['id'] ?>" 
                    class="read-more">
                    Continue reading →
                </a>
            </div>
        </div>
    </div>

<?php endwhile; ?>

<?php if (isset($_SESSION['user_id'])): ?>
    <a href="/DACS/blog/admin_blog.php" class="admin-link">
        Trang quản trị Blog »
    </a>
<?php endif; ?>

</div>
<?php include __DIR__ . '/../components/footer.php'; ?>
</body>
</html>
