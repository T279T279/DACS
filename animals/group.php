<?php
require __DIR__ . '/../db/db.php';

// Lấy ID nhóm từ URL (VD: ?id=1 là Có xương sống)
$tag_id = isset($_GET['id']) ? intval($_GET['id']) : 1;
$tag = get_tag_by_id($tag_id);
$categories = get_categories_by_tag($tag_id);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?php echo $tag ? htmlspecialchars($tag['Name']) : 'Nhóm động vật'; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="/DACS/home/style.css">
</head>
<body>

<?php include '../components/header.php'; ?>

<main class="container section">
    <h1 style="text-align:center; color:#0d6a33; margin: 40px 0; text-transform:uppercase;">
        <?php echo $tag ? htmlspecialchars($tag['Name']) : 'DANH MỤC'; ?>
    </h1>

    <section class="animal-section">
        <div class="animal-grid">
            <?php if (count($categories) > 0): ?>
                <?php foreach ($categories as $cat): ?>
                    <div class="animal-item">
                        <a href="category.php?id=<?php echo $cat['CategorID']; ?>">
                            <div class="animal-img">
                                <img src="/DACS/uploads/<?php echo htmlspecialchars($cat['img']); ?>" 
                                     alt="<?php echo htmlspecialchars($cat['Categories']); ?>"
                                     style="object-fit: cover;">
                            </div>
                            <h3><?php echo htmlspecialchars($cat['Categories']); ?></h3>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align:center; width:100%;">Đang cập nhật dữ liệu...</p>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php if (isset($_SESSION['user_id'])): ?>
    <a href="add_animal.php?tag_id=<?php echo $tag_id; ?>" class="fab-btn"> Thêm </a>
<?php endif; ?>
<?php include __DIR__ . '/../components/footer.php'; ?>
</body>
</html>