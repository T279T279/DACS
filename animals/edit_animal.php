<?php
session_start();
require __DIR__ . '/../db/db.php';

if (!isset($_SESSION['user_id'])) { header("Location: /DACS/users/login.php"); exit; }

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$animal = get_animal_detail_by_id($id);
if (!$animal) die("Không tìm thấy!");

// Lấy danh sách danh mục cùng nhóm để chọn lại
$categories = get_categories_by_tag($animal['TagID']);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa: <?php echo htmlspecialchars($animal['name_vi']); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/DACS/home/style.css">
    <style>
        body { background: #f3f4f6; }
        .form-container { max-width: 800px; margin: 40px auto; background: white; padding: 40px; border-radius: 12px; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; margin-bottom: 20px; display:block;}
        label {font-weight:600; margin-bottom:5px; display:block;}
        .btn-submit { width: 100%; padding: 15px; background: #ea7a16; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
<?php include '../components/header.php'; ?>
<div class="container">
    <div class="form-container">
        <h2 style="text-align:center; color:#ea7a16;">CHỈNH SỬA THÔNG TIN</h2>
        <form action="process_animal.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" value="<?php echo $animal['id']; ?>">

            <label>Thuộc Danh Mục</label>
            <select name="categor_id" class="form-control">
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['CategorID']; ?>" <?php echo ($cat['CategorID'] == $animal['CategorID']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat['Categories']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Tên Tiếng Việt</label>
            <input type="text" name="name_vi" class="form-control" value="<?php echo htmlspecialchars($animal['name_vi']); ?>" required>

            <label>Tên Khoa Học</label>
            <input type="text" name="scientific_name" class="form-control" value="<?php echo htmlspecialchars($animal['scientific_name']); ?>">

            <label>Hình ảnh</label>
            <input type="file" name="image" class="form-control">
            <?php if ($animal['image_url']): ?><img src="<?php echo htmlspecialchars($animal['image_url']); ?>" style="width:100px; border-radius:8px;"><?php endif; ?>

            <label>Mô tả</label>
            <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($animal['description']); ?></textarea>

            <label>Đặc điểm</label>
            <textarea name="features" class="form-control" rows="3"><?php echo htmlspecialchars($animal['features']); ?></textarea>

            <label>Phân bố</label>
            <textarea name="distribution" class="form-control"><?php echo htmlspecialchars($animal['distribution']); ?></textarea>

            <label>Tình trạng bảo tồn</label>
            <input type="text" name="conservation_status" class="form-control" value="<?php echo htmlspecialchars($animal['conservation_status']); ?>">

            <button type="submit" class="btn-submit">Cập Nhật</button>
        </form>
    </div>
</div>
</body>
</html>