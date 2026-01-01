<?php
session_start();
require __DIR__ . '/../db/db.php';

/* ================= CHẶN NGƯỜI CHƯA LOGIN ================= */
if (!isset($_SESSION['user_id'])) {
    header("Location: /DACS/users/login.php?msg=Vui+lòng+đăng+nhập+để+truy+cập+quản+trị");
    exit;
}

$user_id = $_SESSION['user_id']; // ⭐ USER ĐANG TẠO BÀI

/* ================= THÊM BÀI ================= */
if (isset($_POST['add'])) {
    $day   = $_POST['day_number'];
    $image = $_POST['image_url'];
    $title = $_POST['title'];
    $desc  = $_POST['description'];

    $sql = "
        INSERT INTO blog_posts 
        (day_number, image_url, title, description, user_id)
        VALUES (?, ?, ?, ?, ?)
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $day, $image, $title, $desc, $user_id);
    $stmt->execute();
    $stmt->close();

    header("Location: admin_blog.php?msg=added");
    exit;
}

/* ================= SỬA BÀI ================= */
if (isset($_POST['edit'])) {
    $id    = $_POST['id'];
    $day   = $_POST['day_number'];
    $image = $_POST['image_url'];
    $title = $_POST['title'];
    $desc  = $_POST['description'];

    $sql = "
        UPDATE blog_posts 
        SET day_number=?, image_url=?, title=?, description=? 
        WHERE id=?
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssi", $day, $image, $title, $desc, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: admin_blog.php?msg=updated");
    exit;
}

/* ================= XOÁ BÀI ================= */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $sql = "DELETE FROM blog_posts WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: admin_blog.php?msg=deleted");
    exit;
}

/* ================= LẤY DANH SÁCH ================= */
$posts = $conn->query("SELECT * FROM blog_posts ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản trị Blog</title>

    <style>
        body { font-family: Inter, sans-serif; background: #f5f5f5; margin: 0; padding: 20px; }
        .wrapper {
            background: white;
            padding: 24px;
            max-width: 1000px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 8px 10px; border: 1px solid #ddd; }

        input, textarea { width: 100%; padding: 8px; border-radius: 6px; border: 1px solid #ccc; }
        button { padding: 8px 16px; background: #2563eb; color: white; border: none; border-radius: 6px; cursor: pointer; }
        button:hover { background: #1d4ed8; }
        .del { color: red; font-weight: bold; }
    </style>
</head>

<body>

<div class="wrapper">
    <h2>Quản trị Blog</h2>
    <p><a href="/DACS/blog/blog.php">« Quay lại Blog</a></p>

    <h3>Thêm bài viết mới</h3>

    <!-- FORM THÊM -->
    <form method="POST">
        <label>Số ngày (vd: 01/05):</label>
        <input type="text" name="day_number" required>

        <label>Link ảnh:</label>
        <input type="text" name="image_url" required>

        <label>Tiêu đề:</label>
        <input type="text" name="title" required>

        <label>Mô tả:</label>
        <textarea name="description" required></textarea>

        <button type="submit" name="add">Thêm bài</button>
    </form>

    <hr>

    <h3>Danh sách bài viết</h3>

    <table>
        <tr>
            <th>ID</th>
            <th>Ngày</th>
            <th>Ảnh</th>
            <th>Tiêu đề</th>
            <th>Mô tả</th>
            <th>Hành động</th>
        </tr>

        <?php while ($row = $posts->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['day_number']) ?></td>
            <td><img src="<?= htmlspecialchars($row['image_url']) ?>" width="80"></td>
            <td><?= htmlspecialchars($row['title']) ?></td>
            <td><?= htmlspecialchars($row['description']) ?></td>
            <td>
                <form method="POST">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <input type="text" name="day_number" value="<?= $row['day_number'] ?>">
                    <input type="text" name="image_url" value="<?= $row['image_url'] ?>">
                    <input type="text" name="title" value="<?= $row['title'] ?>">
                    <textarea name="description"><?= $row['description'] ?></textarea>
                    <button type="submit" name="edit">Cập nhật</button>
                </form>

                <a class="del" href="admin_blog.php?delete=<?= $row['id'] ?>" onclick="return confirm('Xóa bài này?')">
                    Xóa
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>

