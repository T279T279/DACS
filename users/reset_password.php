<?php 
session_start();
// Chặn truy cập nếu chưa xác thực OTP thành công
if (!isset($_SESSION['allow_reset_password'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt lại mật khẩu</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/DACS/home/style.css">
</head>
<body>

    <?php include '../components/header.php'; ?>

    <main class="container">
        <div style="max-width:500px; margin:50px auto; padding:40px; background:#fff; border-radius:12px; box-shadow:0 10px 30px rgba(0,0,0,0.08);">
            <h2 style="text-align:center; color:#0d6a33; margin-top:0;">Đặt mật khẩu mới</h2>
            
            <?php if(isset($_GET['msg'])): ?>
                <div style="background:#fee2e2; color:#991b1b; padding:10px; border-radius:6px; margin-bottom:15px; text-align:center;">
                    <?= htmlspecialchars($_GET['msg']) ?>
                </div>
            <?php endif; ?>

            <form action="otp_process.php" method="POST">
                <div style="margin-bottom:15px;">
                    <label style="display:block; font-weight:600; margin-bottom:8px;">Mật khẩu mới</label>
                    <input type="password" name="password" required 
                           style="width:100%; padding:12px; border:1px solid #ddd; border-radius:8px;">
                </div>
                
                <div style="margin-bottom:25px;">
                    <label style="display:block; font-weight:600; margin-bottom:8px;">Nhập lại mật khẩu</label>
                    <input type="password" name="password_confirm" required 
                           style="width:100%; padding:12px; border:1px solid #ddd; border-radius:8px;">
                </div>
                
                <button type="submit" name="reset_pass" class="btn btn-solid" style="width:100%; padding:12px; font-size:16px;">Lưu mật khẩu & Đăng nhập</button>
            </form>
        </div>
    </main>

</body>
</html>