<?php
require __DIR__ . '/../db/db.php';

// Lấy ID lớp từ URL (VD: ?id=5 là Lớp Thú)
$cat_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$category = get_category_info($cat_id);
$animals = get_animals_by_category_id($cat_id);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?php echo $category ? htmlspecialchars($category['Categories']) : 'Động vật'; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="/DACS/home/style.css">
</head>
<body>

<?php include '../components/header.php'; ?>

<main class="container section">
    <div style="display:flex; justify-content:space-between; align-items:center; margin: 30px 0;">
        <h1 style="color:#0d6a33; text-transform:uppercase;">
            <?php echo $category ? htmlspecialchars($category['Categories']) : 'DANH SÁCH'; ?>
        </h1>
        
        <?php if ($category): ?>
            <a href="group.php?id=<?php echo $category['TagID']; ?>" style="color:#666; text-decoration:none; font-weight:600;">
                ← Quay lại
            </a>
        <?php endif; ?>
    </div>

    <section class="animal-section">
        <div class="animal-grid">
            <?php if (count($animals) > 0): ?>
                <?php foreach ($animals as $animal): ?>
                    <div class="animal-item">
                        <a href="animal_detail.php?id=<?php echo $animal['id']; ?>">
                            <div class="animal-img">
                                <img src="<?php echo htmlspecialchars($animal['image_url']); ?>" 
                                     alt="<?php echo htmlspecialchars($animal['name_vi']); ?>">
                            </div>
                            <h3><?php echo htmlspecialchars($animal['name_vi']); ?></h3>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align:center; width:100%; color:#666;">Chưa có con vật nào trong mục này.</p>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php if (isset($_SESSION['user_id'])): ?>
    <a href="add_animal.php?category_id=<?php echo $cat_id; ?>" class="fab-btn">Thêm</a>
<?php endif; ?>
<?php include __DIR__ . '/../components/footer.php'; ?>
</body>
</html>