<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <?php 
  include __DIR__ . '/../db/db.php'; 

  $animal_id = isset($_GET['id']) ? (int)$_GET['id'] : 0; 

  $animal = get_animal_detail_by_id($animal_id);
  
  $page_title = $animal ? $animal['name_vi'] . ' - KAE' : 'Không tìm thấy';
  ?>

  <title><?php echo $page_title; ?></title>

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">

  <style>
    .detail-section {
        display: flex;
        gap: 40px;
        padding-top: 40px;
        flex-wrap: wrap;
    }
    .detail-image {
        flex: 1;
        min-width: 300px;
        max-width: 500px;
    }
    .detail-content {
        flex: 2;
        min-width: 300px;
    }
    .detail-content h1 {
        font-size: 36px;
        color: var(--green);
        margin-top: 0;
    }
    .detail-content h2 {
        font-size: 24px;
        border-bottom: 2px solid #eee;
        padding-bottom: 5px;
        margin-top: 30px;
        color: var(--text);
    }
    .detail-content p {
        line-height: 1.7;
        color: var(--muted);
    }
    .detail-image img {
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

<?php include '../components/header.php';  ?>

<main class="container section">

    <?php if ($animal): ?>
    <div class="detail-section">
        
        <div class="detail-image">
            <img src="<?php echo htmlspecialchars($animal['image_url']); ?>" alt="<?php echo htmlspecialchars($animal['name_vi']); ?>">
            <p style="text-align: center; font-style: italic; margin-top: 10px;">Tên khoa học: <?php echo htmlspecialchars($animal['scientific_name']); ?></p>
        </div>

        <div class="detail-content">
            <h1><?php echo htmlspecialchars($animal['name_vi']); ?></h1>
            
            <h2>Mô tả</h2>
            <p><?php echo nl2br(htmlspecialchars($animal['description'])); ?></p>
            
            <h2>Đặc điểm</h2>
            <p><?php echo nl2br(htmlspecialchars($animal['features'])); ?></p>
            
            <h2>Phân bố</h2>
            <p><?php echo nl2br(htmlspecialchars($animal['distribution'])); ?></p>

            <h2>Tình trạng bảo tồn</h2>
            <p><?php echo nl2br(htmlspecialchars($animal['conservation_status'])); ?></p>
            
        </div>

    </div>
    <?php else: ?>
        <p style="text-align: center; font-size: 18px; padding-top: 50px;">Không tìm thấy thông tin cho động vật này.</p>
    <?php endif; ?>

</main>

<?php if (isset($_SESSION['user_id'])): ?>
    
    <a href="edit_animal.php?id=<?php echo $animal_id; ?>" class="fab-btn edit">
        Sửa
    </a>

<?php endif; ?>

</body>
</html>
<?php include __DIR__ . '/../components/footer.php'; ?>
</body>
</html>