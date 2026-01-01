<?php
session_start();
require __DIR__ . '/../db/db.php';

// Chỉ cho phép người đã đăng nhập bình luận
if (!isset($_SESSION['user_id'])) {
    header("Location: /DACS/users/login.php?msg=Vui+lòng+đăng+nhập+để+bình+luận");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_id = intval($_POST['post_id']);
    $user_id = $_SESSION['user_id'];
    $content = trim($_POST['content']);

    if (!empty($content)) {
        $stmt = $conn->prepare("INSERT INTO blog_comments (post_id, user_id, content) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $post_id, $user_id, $content);
        
        if ($stmt->execute()) {
            // Thành công -> Quay lại bài viết
            header("Location: post.php?id=" . $post_id . "#comments");
            exit;
        }
    }
}

// Nếu lỗi hoặc rỗng thì quay lại
if (isset($_POST['post_id'])) {
    header("Location: post.php?id=" . $_POST['post_id']);
} else {
    header("Location: blog.php");
}
exit;