<?php
session_start();

if (isset($_SESSION['user_id'])) {
  header("Location: /DACS/home/index.php");
  exit;
}

$msg  = $_GET['msg']  ?? '';
$mode = $_GET['mode'] ?? 'login'; 
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Đăng nhập / Đăng ký</title>

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;900&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="/DACS/home/style.css">
</head>
<body>

  <div class="auth-page">
    <div class="auth-box">

      <h1 class="auth-title">KID'S ANIMAL ENCYCLOPEDIA</h1>

      <?php if ($msg): ?>
        <p class="auth-message">
          <?php echo htmlspecialchars($msg); ?>
        </p>
      <?php endif; ?>

      <div class="auth-tabs">
        <button class="auth-tab-btn is-active" data-target="login">Đăng nhập</button>
        <button class="auth-tab-btn" data-target="register">Đăng ký</button>
      </div>

      <div class="auth-content">

        <form class="auth-form auth-form--login is-active"
              method="post" action="/DACS/users/login_process.php">
          <label>Email
            <input type="email" name="email" required placeholder="Nhập email">
          </label>

          <label>Mật khẩu
            <input type="password" name="password" required placeholder="Nhập mật khẩu">
          </label>
          <div style="text-align:right; margin-bottom:15px;">
    <a href="forgot_password.php" style="color:#0d6a33; font-size:14px;">Quên mật khẩu?</a>
</div>

          <button class="btn btn-solid auth-submit" type="submit">Đăng nhập</button>
        </form>

        <form class="auth-form auth-form--register"
              method="post" action="/DACS/users/register_process.php">
          <label>Họ và tên
            <input type="text" name="fullname" required placeholder="Nhập họ tên">
          </label>

          <label>Email
            <input type="email" name="email" required placeholder="Nhập email">
          </label>

          <label>Mật khẩu
            <input type="password" name="password" required placeholder="Tạo mật khẩu">
          </label>

          <label>Xác nhận mật khẩu
            <input type="password" name="password_confirm" required placeholder="Nhập lại mật khẩu">
          </label>

          <button class="btn btn-solid auth-submit" type="submit">Đăng ký</button>
        </form>

      </div>

      <a href="/DACS/home/index.php" class="auth-back">← Quay về trang chủ</a>
    </div>
  </div>

  <script src="/DACS/users/login.js"></script>

  <script>
    const modeFromServer = "<?php echo htmlspecialchars($mode); ?>";
    if (modeFromServer === "register") {
      window.initialAuthMode = "register";
    }
  </script>
</body>
</html>

