<?php
session_start();
require __DIR__ . '/../db/db.php';

// 1. Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: /DACS/users/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$msg = "";
$msg_type = ""; // success hoặc error

// 2. XỬ LÝ CẬP NHẬT FORM
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname']);
    
    // Validate tên
    if (empty($fullname)) {
        $msg = "Tên không được để trống!";
        $msg_type = "error";
    } else {
        // Logic Upload Ảnh
        $avatarSql = ""; // Chuỗi SQL phụ nếu có ảnh
        $params = [$fullname];
        $types = "s";
        
        // Kiểm tra có file upload không
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['avatar']['name'];
            $filetype = $_FILES['avatar']['type'];
            $filesize = $_FILES['avatar']['size'];
            
            // Lấy đuôi file
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            if (!in_array($ext, $allowed)) {
                $msg = "Chỉ chấp nhận file ảnh (JPG, PNG, GIF)";
                $msg_type = "error";
            } elseif ($filesize > 5 * 1024 * 1024) { // 5MB
                $msg = "File ảnh quá lớn (Max 5MB)";
                $msg_type = "error";
            } else {
                // Tạo tên file mới để tránh trùng (vd: avatar_123_time.jpg)
                $newFilename = "avatar_" . $user_id . "_" . time() . "." . $ext;
                $uploadDir = __DIR__ . '/../uploads/';
                
                // Tạo thư mục nếu chưa có
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                if (move_uploaded_file($_FILES['avatar']['tmp_name'], $uploadDir . $newFilename)) {
                    $avatarSql = ", avatar = ?";
                    $params[] = $newFilename; // Thêm tên file vào mảng tham số
                    $types .= "s";
                    
                    // Cập nhật session avatar ngay lập tức
                    $_SESSION['user_avatar'] = $newFilename;
                } else {
                    $msg = "Lỗi khi lưu file ảnh!";
                    $msg_type = "error";
                }
            }
        }

        // Nếu không có lỗi thì Update Database
        if (empty($msg)) {
            $params[] = $user_id; // ID cho WHERE
            $types .= "i";
            
            $sql = "UPDATE users SET fullname = ? $avatarSql WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param($types, ...$params);
            
            if ($stmt->execute()) {
                $_SESSION['fullname'] = $fullname; // Cập nhật session tên
                $msg = "Cập nhật thông tin thành công!";
                $msg_type = "success";
            } else {
                $msg = "Lỗi hệ thống: " . $conn->error;
                $msg_type = "error";
            }
            $stmt->close();
        }
    }
}

// 3. LẤY DỮ LIỆU HIỂN THỊ
$stmt = $conn->prepare("SELECT fullname, email, avatar FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($dbName, $dbEmail, $dbAvatar);
$stmt->fetch();
$stmt->close();

// Xử lý ảnh hiển thị
$displayAvatar = !empty($dbAvatar) 
    ? '/DACS/uploads/' . $dbAvatar 
    : 'https://ui-avatars.com/api/?name=' . urlencode($dbName) . '&background=random&size=200';

?>

<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Thông tin cá nhân</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/DACS/home/style.css">
  <style>
      .profile-card {
          max-width: 600px;
          margin: 50px auto;
          background: #fff;
          padding: 40px;
          border-radius: 16px;
          box-shadow: 0 10px 30px rgba(0,0,0,0.08);
          text-align: center;
      }
      .avatar-wrapper {
          position: relative;
          width: 120px;
          height: 120px;
          margin: 0 auto 20px;
      }
      .profile-avatar {
          width: 100%;
          height: 100%;
          border-radius: 50%;
          object-fit: cover;
          border: 4px solid #0d6a33;
      }
      .file-upload-btn {
          margin-top: 10px;
          font-size: 13px;
          cursor: pointer;
          color: #2563eb;
      }
      .form-group {
          margin-bottom: 20px;
          text-align: left;
      }
      .form-group label {
          display: block;
          margin-bottom: 8px;
          font-weight: 600;
          color: #333;
      }
      .form-group input {
          width: 100%;
          padding: 12px;
          border: 1px solid #ddd;
          border-radius: 8px;
          font-family: inherit;
      }
      .form-group input:disabled {
          background: #f5f5f5;
          color: #888;
      }
      .alert {
          padding: 10px;
          border-radius: 6px;
          margin-bottom: 20px;
          font-weight: 600;
      }
      .alert.success { background: #dcfce7; color: #166534; }
      .alert.error { background: #fee2e2; color: #991b1b; }
  </style>
</head>
<body>

  <?php include __DIR__ . '/../components/header.php'; ?>

  <main class="container">
      <div class="profile-card">
          <h2 style="margin-top:0; color: #0d6a33;">Hồ sơ của bạn</h2>
          
          <?php if ($msg): ?>
              <div class="alert <?= $msg_type ?>"><?= $msg ?></div>
          <?php endif; ?>

          <form method="POST" enctype="multipart/form-data">
              
              <div class="avatar-wrapper">
                  <img src="<?= htmlspecialchars($displayAvatar) ?>" class="profile-avatar" id="avatarPreview">
              </div>
              
              <div class="form-group" style="text-align:center;">
                  <label for="fileInput" class="btn" style="display:inline-block; border:1px solid #ddd; padding:8px 16px;">📸 Chọn ảnh mới</label>
                  <input type="file" name="avatar" id="fileInput" style="display:none;" accept="image/*" onchange="previewImage(this)">
              </div>

              <div class="form-group">
                  <label>Họ và tên</label>
                  <input type="text" name="fullname" value="<?= htmlspecialchars($dbName) ?>" required>
              </div>

              <div class="form-group">
                  <label>Email (Không thể thay đổi)</label>
                  <input type="email" value="<?= htmlspecialchars($dbEmail) ?>" disabled>
              </div>

              <button type="submit" class="btn btn-solid" style="width:100%; padding:12px;">Lưu thay đổi</button>
          </form>
          <form action="otp_process.php" method="POST" style="margin-top:20px; border-top:1px solid #eee; padding-top:20px;">
    <h3 style="font-size:16px;">Bảo mật</h3>
    <p style="font-size:13px; color:#666; margin-bottom:10px;">Để đổi mật khẩu, chúng tôi sẽ gửi mã OTP về email của bạn.</p>
    <button type="submit" name="req_otp" class="btn" style="border:1px solid #0d6a33; color:#0d6a33; background:white;">🔑 Đổi mật khẩu</button>
</form>

          <p style="margin-top: 20px;">
              <a href="/DACS/users/logout.php" style="color: #dc2626; font-weight:600;">Đăng xuất</a>
          </p>
      </div>
  </main>

  <script>
      function previewImage(input) {
          if (input.files && input.files[0]) {
              var reader = new FileReader();
              reader.onload = function (e) {
                  document.getElementById('avatarPreview').src = e.target.result;
              }
              reader.readAsDataURL(input.files[0]);
          }
      }
  </script>
<?php include __DIR__ . '/../components/footer.php'; ?>
</body>
</html>