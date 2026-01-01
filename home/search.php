<?php
// home/search.php
require __DIR__ . '/../db/db.php';

$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
$results = [];

if ($keyword !== '') {
    $results = search_animals($keyword);

$page_title = 'Tìm kiếm: ' . htmlspecialchars($keyword);}
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo $page_title; ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="/DACS/animals/style.css"> </head>
<body>

<?php include '../components/header.php'; ?>

<main class="container section">
    
    <h1 style="margin-bottom: 20px;">Kết quả tìm kiếm cho: "<em><?php echo htmlspecialchars($keyword); ?></em>"</h1>

    <?php if ($keyword === ''): ?>
        <p>Vui lòng nhập từ khóa để tìm kiếm.</p>
    <?php elseif (empty($results)): ?>
        <p>Không tìm thấy kết quả nào phù hợp.</p>
    <?php else: ?>
        
        <section class="animal-section">
            <div class="animal-grid">
                <?php foreach ($results as $animal): ?>
                <div class="animal-item">
                    <a href="/DACS/animals/animal_detail.php?id=<?php echo $animal['id']; ?>">
                        <div class="animal-img">
                            <img src="<?php echo htmlspecialchars($animal['image_url']); ?>" 
                                 alt="<?php echo htmlspecialchars($animal['name_vi']); ?>">
                        </div>
                        <h3><?php echo htmlspecialchars($animal['name_vi']); ?></h3>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

    <?php endif; ?>

</main>
<?php include __DIR__ . '/../components/footer.php'; ?>
</body>
</html>