<?php session_start(); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên mật khẩu</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/DACS/home/style.css"> 
</head>
<body>

    <?php include '../components/header.php'; ?>

    <main class="container">
        <div style="max-width:500px; margin:50px auto; padding:40px; background:#fff; border-radius:12px; box-shadow:0 10px 30px rgba(0,0,0,0.08);">
            <h2 style="text-align:center; color:#0d6a33; margin-top:0;">Quên mật khẩu</h2>
            <p style="text-align:center; color:#666; margin-bottom:20px;">Nhập email của bạn để nhận mã xác thực.</p>
            
            <?php if(isset($_GET['msg'])): ?>
                <div style="background:#fee2e2; color:#991b1b; padding:10px; border-radius:6px; margin-bottom:15px; text-align:center;">
                    <?= htmlspecialchars($_GET['msg']) ?>
                </div>
            <?php endif; ?>

            <form action="otp_process.php" method="POST">
                <div style="margin-bottom:20px;">
                    <label style="display:block; font-weight:600; margin-bottom:8px;">Email đăng ký</label>
                    <input type="email" name="email" required placeholder="vidu@gmail.com" 
                           style="width:100%; padding:12px; border:1px solid #ddd; border-radius:8px; font-size:15px;">
                </div>
                
                <button type="submit" name="req_otp" class="btn btn-solid" style="width:100%; padding:12px; font-size:16px;">Gửi mã xác thực</button>
            </form>
            
            <p style="text-align:center; margin-top:20px;">
                <a href="login.php" style="color:#0d6a33; font-weight:600;">← Quay lại đăng nhập</a>
            </p>
        </div>
    </main>

</body>
</html>