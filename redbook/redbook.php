<?php
session_start();
require __DIR__ . '/../db/db.php';  // Kết nối DB từ thư mục gốc
?>

<?php include '../components/header.php'; ?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sách đỏ động vật Việt Nam</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/DACS/home/style.css">

  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: "Inter", sans-serif;
      background: #f3f4fb;
      margin: 0;
    }

    .page {
      min-height: 100vh;
      display: flex;
      justify-content: center;
      padding: 60px 16px;
    }

    .container {
      width: 100%;
      max-width: 1120px;
      margin: 0 auto;
      text-align: center;
    }

    /* PHẦN HERO */
    .hero {
      margin-bottom: 40px;
    }

    .badge {
      display: inline-block;
      padding: 4px 14px;
      background: #ede9fe;
      color: #4f46e5;
      border-radius: 999px;
      font-size: 12px;
      font-weight: 600;
      letter-spacing: 0.08em;
      margin-bottom: 14px;
      text-transform: uppercase;
    }

    .hero-title {
      font-size: 32px;
      font-weight: 700;
      margin-bottom: 16px;
    }

    .intro {
      max-width: 720px;
      margin: 0 auto;
      font-size: 14px;
      color: #4b5563;
      line-height: 1.7;
    }

    /* GRID CARDS */
    .cards {
      margin-top: 56px;
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 32px;
    }

    .card {
      position: relative;
      background: #fff;
      padding: 40px 32px 32px;
      border-radius: 18px;
      box-shadow: 0 24px 50px rgba(15, 23, 42, 0.08);
      text-align: center;
    }

    .card-icon {
      position: absolute;
      top: -24px;
      left: 50%;
      transform: translateX(-50%);
      width: 48px;
      height: 48px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #4f46e5, #7c3aed);
      color: #fff;
      border-radius: 16px;
      box-shadow: 0 16px 30px rgba(79, 70, 229, 0.4);
      font-weight: 700;
      font-size: 22px;
    }

    .card-title {
      font-size: 16px;
      font-weight: 600;
      margin-bottom: 12px;
      color: #111827;
    }

    .card-text {
      font-size: 14px;
      color: #6b7280;
      line-height: 1.6;
    }

    /* RESPONSIVE */
    @media (max-width: 992px) {
      .cards {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 640px) {
      .cards {
        grid-template-columns: 1fr;
      }

      .hero-title {
        font-size: 24px;
      }
    }

    .admin-link {
      margin-bottom: 16px;
      text-align: right;
      font-size: 14px;
    }
    .admin-link a {
      text-decoration: none;
      color: #2563eb;
    }
  </style>
</head>

<body>
    <div class="container" style="padding-top: 30px;">
        <p class="section-tag">RED BOOK</p>
        <h2 class="section-title">Sách đỏ động vật Việt Nam</h2>
        <p class="section-desc">
            Danh mục sách đỏ động vật Việt Nam bao gồm các loài động vật có trong Sách đỏ Việt Nam dưới các mức độ đe dọa khác nhau như T (Threatened / Nguy cấp), E(Endangered / Rất nguy cấp),
            V(Vulnerable / Sẽ nguy cấp), R(Rare / Hiếm). Trong số đó là các loài động vật chỉ tìm thấy duy nhất trên lãnh thổ Việt Nam, không tìm thấy ở nơi khác trên thế giới.
        </p>

        <div style="text-align:right; margin-bottom:20px; font-size:15px;">
            <a href="admin_cards.php">Trang quản trị cards »</a>
        </div>

        <!-- CARDS -->
        <section class="cards">
        <?php
            $result = $conn->query("SELECT * FROM cards ORDER BY id ASC");

            if ($result && $result->num_rows > 0):
                while ($card = $result->fetch_assoc()):
        ?>
            <div class="card">
                <div class="card-icon"><?= htmlspecialchars($card['icon']) ?></div>
                <h3 class="card-title"><?= htmlspecialchars($card['title']) ?></h3>
                <p class="card-text"><?= nl2br(htmlspecialchars($card['description'])) ?></p>
            </div>
        <?php
                endwhile;
            else:
                echo "<p>Chưa có card nào trong cơ sở dữ liệu.</p>";
            endif;
        ?>
        </section>
    </div>
    <?php include __DIR__ . '/../components/footer.php'; ?>
</body>
</html>
