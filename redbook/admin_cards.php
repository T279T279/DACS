<?php
session_start();
require __DIR__ . '/../db/db.php';  // Kết nối DB chung

// ================= CHẶN NGƯỜI CHƯA ĐĂNG NHẬP =================
if (!isset($_SESSION['user_id'])) {
    header("Location: /DACS/users/login.php?msg=Vui+lòng+đăng+nhập+để+truy+cập+trang+quản+trị");
    exit;
}

// ================= XỬ LÝ THÊM CARD =================
if (isset($_POST['add'])) {
    $icon = $_POST['icon'];
    $title = $_POST['title'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO cards (icon, title, description) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $icon, $title, $description);
    $stmt->execute();
    $stmt->close();

    header("Location: admin_cards.php?msg=added");
    exit;
}

// ================= XỬ LÝ SỬA CARD =================
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $icon = $_POST['icon'];
    $title = $_POST['title'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("UPDATE cards SET icon=?, title=?, description=? WHERE id=?");
    $stmt->bind_param("sssi", $icon, $title, $description, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: admin_cards.php?msg=updated");
    exit;
}

// ================= XỬ LÝ XOÁ CARD =================
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $stmt = $conn->prepare("DELETE FROM cards WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: admin_cards.php?msg=deleted");
    exit;
}

// Lấy danh sách cards
$result = $conn->query("SELECT * FROM cards ORDER BY id ASC");
?>


<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản trị Cards</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: "Inter", sans-serif;
            background: #f3f4fb;
            margin: 0;
            padding: 20px;
        }
        h1 { margin-bottom: 10px; }
        a { text-decoration: none; color: #2563eb; }
        a.button {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 6px;
            background: #2563eb;
            color: #fff;
            font-size: 13px;
        }
        a.button.danger { background: #dc2626; }
        .wrapper {
            max-width: 1100px;
            margin: 0 auto;
            background: #fff;
            padding: 20px 24px 30px;
            border-radius: 12px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.12);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            font-size: 14px;
        }
        table thead { background: #eef2ff; }
        table th, table td {
            padding: 8px 10px;
            border: 1px solid #e5e7eb;
            text-align: left;
            vertical-align: top;
        }
        table th { font-weight: 600; }
        .icon-cell {
            font-weight: 700;
            text-align: center;
            width: 50px;
        }

        .form-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        form {
            display: grid;
            grid-template-columns: 1fr;
            gap: 10px;
            max-width: 600px;
        }

        label {
            font-size: 14px;
            font-weight: 500;
        }

        input[type="text"], textarea, select {
            width: 100%;
            padding: 8px 10px;
            border-radius: 6px;
            border: 1px solid #d1d5db;
            font-size: 14px;
            font-family: inherit;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .row-inline {
            display: flex;
            gap: 10px;
        }
        .row-inline > div { flex: 1; }
        .icon-input { max-width: 120px; }

        button[type="submit"] {
            margin-top: 6px;
            padding: 8px 16px;
            border-radius: 8px;
            border: none;
            background: #4f46e5;
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .top-nav {
            margin-bottom: 16px;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <?php include '../components/header.php'; ?>

    <div class="container" style="padding-top: 40px;">
        <h2>Trang quản trị Cards</h2>

        <p><a href="redbook.php">« Quay lại Sách đỏ</a></p>

        <!-- FORM THÊM CARD -->
        <h3>Thêm Card mới</h3>
        <form method="POST" style="margin-bottom:30px;">
            <label>Icon:</label><br>
            <input type="text" name="icon" required><br>

            <label>Tiêu đề:</label><br>
            <input type="text" name="title" required><br>

            <label>Mô tả:</label><br>
            <textarea name="description" required></textarea><br>

            <button type="submit" name="add">Thêm Card</button>
        </form>

        <hr>

        <!-- DANH SÁCH CARDS -->
        <h3>Danh sách Cards</h3>

        <?php if ($result->num_rows > 0): ?>
            <table border="1" cellpadding="8" style="border-collapse:collapse; width:100%;">
                <tr>
                    <th>ID</th>
                    <th>Icon</th>
                    <th>Tiêu đề</th>
                    <th>Mô tả</th>
                    <th>Hành động</th>
                </tr>

                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['icon']) ?></td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= nl2br(htmlspecialchars($row['description'])) ?></td>

                    <td>
                        <!-- FORM SỬA -->
                        <form method="POST" style="display:inline-block;">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <input type="text" name="icon" value="<?= htmlspecialchars($row['icon']) ?>" required>
                            <input type="text" name="title" value="<?= htmlspecialchars($row['title']) ?>" required>
                            <textarea name="description" required><?= htmlspecialchars($row['description']) ?></textarea>

                            <button type="submit" name="edit">Sửa</button>
                        </form>

                        <!-- NÚT XOÁ -->
                        <a href="admin_cards.php?delete=<?= $row['id'] ?>"
                           onclick="return confirm('Xóa card này?')">
                           Xóa
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>

        <?php else: ?>
            <p>Chưa có card nào.</p>
        <?php endif; ?>

    </div>
</body>
</html>
