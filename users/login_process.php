<?php
session_start();
require __DIR__ . '/../db/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /DACS/users/login.php");
    exit;
}

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    header("Location: /DACS/users/login.php?msg=Vui+lòng+nhập+email+và+mật+khẩu");
    exit;
}

$stmt = $conn->prepare("SELECT id, fullname, password, avatar FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 1) {
    $stmt->bind_result($id, $fullname, $hash, $avatar);
    $stmt->fetch();

    if (password_verify($password, $hash)) {
        // Lưu session
        $_SESSION['user_id']    = $id;
        $_SESSION['fullname']   = $fullname;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_avatar'] = $avatar;

        $stmt->close();

        header("Location: /DACS/home/index.php?msg=Đăng+nhập+thành+công");
        exit;
    }
}

$stmt->close();
header("Location: /DACS/users/login.php?msg=Email+hoặc+mật+khẩu+không+đúng");
exit;
