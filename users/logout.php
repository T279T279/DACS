<?php
session_start();

// Xóa toàn bộ session
$_SESSION = [];
session_unset();
session_destroy();

// Quay về trang đăng nhập
header("Location: /DACS/users/login.php?msg=Đăng+xuất+thành+công");
exit;
