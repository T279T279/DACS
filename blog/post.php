<?php
require __DIR__ . '/../db/db.php';
session_start();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// 1. LẤY BÀI VIẾT + THÔNG TIN TÁC GIẢ
$sql = "
    SELECT blog_posts.*, users.fullname, users.avatar
    FROM blog_posts
    JOIN users ON blog_posts.user_id = users.id
    WHERE blog_posts.id = ?
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

if (!$post) {
    die('Bài viết không tồn tại');
}

// 2. LẤY DANH SÁCH BÌNH LUẬN + THÔNG TIN NGƯỜI BÌNH LUẬN
$sql_comments = "
    SELECT c.*, u.fullname, u.avatar 
    FROM blog_comments c 
    JOIN users u ON c.user_id = u.id 
    WHERE c.post_id = ? 
    ORDER BY c.created_at DESC
";
$stmt_c = $conn->prepare($sql_comments);
$stmt_c->bind_param("i", $id);
$stmt_c->execute();
$comments = $stmt_c->get_result();

/* ===== HÀM HIỂN THỊ AVATAR ===== */
function getAvatar($filename, $name) {
    if (!empty($filename) && file_exists(__DIR__ . '/../uploads/' . $filename)) {
        return "/DACS/uploads/" . htmlspecialchars($filename);
    }
    // Avatar mặc định tạo từ tên
    return "https://ui-avatars.com/api/?name=" . urlencode($name) . "&background=random";
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($post['title']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/DACS/home/style.css">
    <link rel="stylesheet" href="/DACS/blog/blog.css">
    <style>
        /* CSS RIÊNG CHO PHẦN COMMENT */
        .comment-section { max-width: 760px; margin: 60px auto; padding: 0 20px; }
        .comment-title { font-size: 20px; font-weight: 700; color: #0d6a33; margin-bottom: 20px; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        
        .comment-item { display: flex; gap: 15px; margin-bottom: 25px; }
        .comment-avatar { width: 45px; height: 45px; border-radius: 50%; object-fit: cover; border: 1px solid #eee; }
        .comment-body { background: #f9f9f9; padding: 15px; border-radius: 12px; flex: 1; }
        .comment-author { font-weight: 700; color: #333; font-size: 14px; margin-bottom: 4px; }
        .comment-date { font-size: 12px; color: #888; font-weight: 400; margin-left: 5px; }
        .comment-text { font-size: 15px; color: #444; line-height: 1.5; white-space: pre-wrap; }

        .comment-form textarea { width: 100%; padding: 15px; border: 1px solid #ddd; border-radius: 8px; font-family: inherit; resize: vertical; min-height: 100px; margin-bottom: 10px; }
        .comment-form textarea:focus { outline: none; border-color: #0d6a33; }
        .btn-comment { background: #0d6a33; color: white; border: none; padding: 10px 25px; border-radius: 6px; font-weight: 600; cursor: pointer; }
        .login-prompt { background: #eefdf3; padding: 15px; border-radius: 8px; text-align: center; color: #0d6a33; }
        .login-prompt a { font-weight: bold; text-decoration: underline; }
    </style>
</head>

<body>

<?php include __DIR__ . '/../components/header.php'; ?>

<div class="post-wrapper">
    <div class="post-header">
        <img src="<?= getAvatar($post['avatar'], $post['fullname']) ?>" class="author-avatar-img" style="width:50px; height:50px; border-radius:50%;" alt="Avatar">
        <div class="author-info">
            <div class="author-name"><?= htmlspecialchars($post['fullname']) ?></div>
            <div class="post-meta"><?= date("d/m/Y", strtotime($post['created_at'])) ?></div>
        </div>
    </div>

    <h1 class="post-title"><?= htmlspecialchars($post['title']) ?></h1>
    <div class="post-image-container">
        <img src="<?= htmlspecialchars($post['image_url']) ?>" alt="Post Image">
    </div>
    <div class="post-body">
        <?= nl2br(htmlspecialchars($post['description'])) ?>
    </div>
</div>

<div class="comment-section" id="comments">
    <h3 class="comment-title">Bình luận (<?= $comments->num_rows ?>)</h3>

    <?php if (isset($_SESSION['user_id'])): ?>
        <form action="comment_process.php" method="POST" class="comment-form">
            <input type="hidden" name="post_id" value="<?= $id ?>">
            <textarea name="content" placeholder="Viết suy nghĩ của bạn..." required></textarea>
            <button type="submit" class="btn-comment">Gửi bình luận</button>
        </form>
    <?php else: ?>
        <div class="login-prompt">
            Bạn cần <a href="/DACS/users/login.php">Đăng nhập</a> để tham gia thảo luận.
        </div>
    <?php endif; ?>

    <br><br>

    <?php if ($comments->num_rows > 0): ?>
        <?php while ($cmt = $comments->fetch_assoc()): ?>
            <div class="comment-item">
                <img src="<?= getAvatar($cmt['avatar'], $cmt['fullname']) ?>" class="comment-avatar" alt="User">
                <div class="comment-body">
                    <div class="comment-author">
                        <?= htmlspecialchars($cmt['fullname']) ?>
                        <span class="comment-date"><?= date("H:i - d/m/Y", strtotime($cmt['created_at'])) ?></span>
                    </div>
                    <div class="comment-text"><?= htmlspecialchars($cmt['content']) ?></div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="text-align:center; color:#777;">Chưa có bình luận nào. Hãy là người đầu tiên!</p>
    <?php endif; ?>

</div>

<?php include __DIR__ . '/../components/footer.php'; ?>

</body>
</html>