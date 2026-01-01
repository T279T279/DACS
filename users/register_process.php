<?php
session_start();
require __DIR__ . '/../db/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /DACS/users/login.php?mode=register");
    exit;
}

$fullname          = trim($_POST['fullname'] ?? '');
$email             = trim($_POST['email'] ?? '');
$password          = $_POST['password'] ?? '';
$password_confirm  = $_POST['password_confirm'] ?? '';

if ($fullname === '' || $email === '' || $password === '' || $password_confirm === '') {
    header("Location: /DACS/users/login.php?mode=register&msg=Vui+lòng+nhập+đầy+đủ+thông+tin");
    exit;
}

if ($password !== $password_confirm) {
    header("Location: /DACS/users/login.php?mode=register&msg=Mật+khẩu+và+Xác+nhận+không+khớp");
    exit;
}

// Kiểm tra email đã tồn tại chưa
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    $check->close();
    header("Location: /DACS/users/login.php?mode=register&msg=Email+đã+được+đăng+ký");
    exit;
}
$check->close();

// Thêm user mới
$hash = password_hash($password, PASSWORD_DEFAULT);

$insert = $conn->prepare("INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)");
$insert->bind_param("sss", $fullname, $email, $hash);

if ($insert->execute()) {
    $insert->close();
    header("Location: /DACS/users/login.php?msg=Đăng+ký+thành+công,+vui+lòng+đăng+nhập");
    exit;
}

$insert->close();
header("Location: /DACS/users/login.php?mode=register&msg=Có+lỗi+xảy+ra,+vui+lòng+thử+lại");
exit;
