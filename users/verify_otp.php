<?php session_start(); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nhập mã xác thực</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/DACS/home/style.css">
</head>
<body>

    <?php include '../components/header.php'; ?>

    <main class="container">
        <div style="max-width:500px; margin:50px auto; padding:40px; background:#fff; border-radius:12px; box-shadow:0 10px 30px rgba(0,0,0,0.08);">
            <h2 style="text-align:center; color:#0d6a33; margin-top:0;">Xác thực tài khoản</h2>
            <p style="text-align:center; color:#666;">Vui lòng nhập mã 6 số đã được gửi về email.</p>

            <?php if(isset($_GET['msg'])): ?>
                <div style="background:#fff7ed; color:#c2410c; padding:10px; border-radius:6px; margin-bottom:15px; text-align:center; border:1px solid #ffedd5;">
                    <?= htmlspecialchars($_GET['msg']) ?>
                </div>
            <?php endif; ?>

            <form action="otp_process.php" method="POST">
                <div style="margin-bottom:20px;">
                    <input type="text" name="otp_code" required placeholder="------" maxlength="6" autocomplete="off"
                           style="width:100%; padding:15px; border:2px solid #0d6a33; border-radius:8px; font-size:30px; text-align:center; letter-spacing:10px; font-weight:bold; color:#0d6a33;">
                </div>

                <button type="submit" name="verify_otp" class="btn btn-solid" style="width:100%; padding:12px; font-size:16px;">Xác nhận</button>
            </form>
            
            <form action="otp_process.php" method="POST" style="margin-top:20px; text-align:center;">
                <input type="hidden" name="email" value="<?= htmlspecialchars($_SESSION['temp_email_reset'] ?? '') ?>">
                <span style="color:#666; font-size:14px;">Chưa nhận được mã? </span>
                <button type="submit" name="req_otp" 
                        style="background:none; border:none; color:#2563eb; cursor:pointer; font-weight:600; text-decoration:underline; font-size:14px;">
                    Gửi lại mã mới
                </button>
            </form>
        </div>
    </main>

</body>
</html>