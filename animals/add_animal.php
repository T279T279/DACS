<?php
session_start();
require __DIR__ . '/../db/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /DACS/users/login.php");
    exit;
}

// Lấy TagID từ URL (1: Có xương sống, 2: Không xương sống)
$tag_id = isset($_GET['tag_id']) ? intval($_GET['tag_id']) : 1;
$tag_info = get_tag_by_id($tag_id);

// Lấy danh sách danh mục thuộc nhóm này để hiển thị
$categories = get_categories_by_tag($tag_id);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Động Vật - <?php echo htmlspecialchars($tag_info['Name']); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/DACS/home/style.css">
    <style>
        body { background: #f3f4f6; }
        .form-container { max-width: 800px; margin: 40px auto; background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
        .form-title { text-align: center; color: #0d6a33; margin-bottom: 30px; text-transform: uppercase; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 8px; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 15px; }
        .btn-submit { width: 100%; padding: 15px; background: #0d6a33; color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; }
        .btn-submit:hover { background: #0b5c2c; }
        
        .new-cat-group { display: none; margin-top: 10px; padding: 15px; background: #eefdf3; border-radius: 8px; border: 1px dashed #0d6a33; }
    </style>
</head>
<body>

<?php include '../components/header.php'; ?>

<div class="container">
    <div class="form-container">
        <h2 class="form-title">THÊM VÀO: <?php echo htmlspecialchars($tag_info['Name']); ?></h2>

        <form action="process_animal.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="tag_id" value="<?php echo $tag_id; ?>">
            <input type="hidden" name="return_url" value="<?php echo htmlspecialchars($_SERVER['HTTP_REFERER'] ?? '/DACS/animals/group.php?id='.$tag_id); ?>">

            <div class="form-group">
                <label>Thuộc Lớp/Bộ (*)</label>
                <select name="categor_id" id="catSelect" class="form-control">
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['CategorID']; ?>"><?php echo htmlspecialchars($cat['Categories']); ?></option>
                    <?php endforeach; ?>
                    <option value="new_option" style="font-weight:bold; color:#0d6a33;">+ Tạo danh mục mới...</option>
                </select>

                <div id="newCatInput" class="new-cat-group">
                    <label>Tên danh mục mới:</label>
                    <input type="text" name="new_category_name" class="form-control" placeholder="Ví dụ: Côn Trùng, Giáp Xác...">
                    <small style="color:#666;">Danh mục này sẽ được tạo tự động.</small>
                </div>
            </div>

            <div class="form-group">
                <label>Tên Tiếng Việt (*)</label>
                <input type="text" name="name_vi" class="form-control" required placeholder="Ví dụ: Hổ Đông Dương">
            </div>

            <div class="form-group">
                <label>Tên Khoa Học</label>
                <input type="text" name="scientific_name" class="form-control" placeholder="Ví dụ: Panthera tigris">
            </div>

            <div class="form-group">
                <label>Hình ảnh (*)</label>
                <input type="file" name="image" class="form-control" accept="image/*" required>
            </div>

            <div class="form-group">
                <label>Mô tả</label>
                <textarea name="description" class="form-control" placeholder="Mô tả chung..."></textarea>
            </div>

            <div class="form-group">
                <label>Đặc điểm</label>
                <textarea name="features" class="form-control" placeholder="Hình dáng, màu sắc..."></textarea>
            </div>

            <div class="form-group">
                <label>Phân bố</label>
                <textarea name="distribution" class="form-control" placeholder="Nơi sinh sống..."></textarea>
            </div>

            <div class="form-group">
                <label>Tình trạng bảo tồn</label>
                <input type="text" name="conservation_status" class="form-control" placeholder="VD: Sắp nguy cấp (VU)">
            </div>

            <button type="submit" class="btn-submit">Lưu Động Vật</button>
            <br><br>
            <a href="javascript:history.back()" style="display:block; text-align:center; color:#666;">← Hủy và quay lại</a>
        </form>
    </div>
</div>

<script>
    const catSelect = document.getElementById('catSelect');
    const newCatInput = document.getElementById('newCatInput');
    catSelect.addEventListener('change', function() {
        if (this.value === 'new_option') {
            newCatInput.style.display = 'block';
        } else {
            newCatInput.style.display = 'none';
        }
    });
</script>

</body>
</html>