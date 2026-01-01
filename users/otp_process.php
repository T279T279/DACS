<?php
session_start();
require __DIR__ . '/../db/db.php';

// Nạp PHPMailer (Chỉnh lại đường dẫn nếu bạn để thư mục khác)
require __DIR__ . '/../PHPMailer/Exception.php';
require __DIR__ . '/../PHPMailer/PHPMailer.php';
require __DIR__ . '/../PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// HÀM GỬI MAIL
function sendEmailOTP($toEmail, $otp) {
    $mail = new PHPMailer(true);
    try {
        // Cấu hình SMTP (Ví dụ dùng Gmail)
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'nguyendinhminhtuan279@gmail.com'; 
        $mail->Password   = 'zrsyzbherxgqemkp';      
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom('email_cua_ban@gmail.com', 'KAE Support');
        $mail->addAddress($toEmail);

        $mail->isHTML(true);
        $mail->Subject = 'Mã xác thực đổi mật khẩu - KAE';
        $mail->Body    = "<h3>Mã OTP của bạn là: <b style='color:red; font-size:20px;'>$otp</b></h3>
                          <p>Mã này có hiệu lực trong vòng 3 phút.</p>";

        $mail->send();
        return true;
    } catch (Exception $e) {
        // Nếu không gửi được mail thì ghi log hoặc báo lỗi
        // error_log($mail->ErrorInfo);
        return false;
    }
}

// 1. YÊU CẦU OTP (Từ Quên mật khẩu HOẶC Đổi mật khẩu)
if (isset($_POST['req_otp'])) {
    $email = '';

    // Nếu đã đăng nhập (Đổi mật khẩu từ Profile)
    if (isset($_SESSION['user_id'])) {
        $email = $_SESSION['user_email'];
    } 
    // Nếu chưa đăng nhập (Quên mật khẩu)
    elseif (isset($_POST['email'])) {
        $email = trim($_POST['email']);
    }

    // Kiểm tra email có tồn tại không
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        // TẠO OTP
        $otp = rand(100000, 999999);
        $expiry = date("Y-m-d H:i:s", strtotime("+3 minutes")); // Hết hạn sau 3 phút
        
        // Cập nhật vào DB (Reset số lần sai về 0)
        $upd = $conn->prepare("UPDATE users SET otp_code=?, otp_expiry=?, otp_attempts=0 WHERE email=?");
        $upd->bind_param("sss", $otp, $expiry, $email);
        $upd->execute();

        // Gửi Email
        // LƯU Ý: Nếu chưa cấu hình mail, bạn có thể comment dòng dưới và echo $otp ra để test
        sendEmailOTP($email, $otp); 
        
        // Lưu email đang xử lý vào session tạm
        $_SESSION['temp_email_reset'] = $email;

        header("Location: verify_otp.php?msg=Mã+OTP+đã+được+gửi+về+email");
        exit;
    } else {
        header("Location: forgot_password.php?msg=Email+không+tồn+tại+trong+hệ+thống");
        exit;
    }
}

// 2. XÁC THỰC OTP
if (isset($_POST['verify_otp'])) {
    $input_otp = $_POST['otp_code'];
    $email = $_SESSION['temp_email_reset'] ?? '';

    if (!$email) {
        header("Location: /DACS/home/index.php");
        exit;
    }

    // Lấy thông tin OTP từ DB
    $stmt = $conn->prepare("SELECT id, otp_code, otp_expiry, otp_attempts FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        // KIỂM TRA SỐ LẦN SAI
        if ($user['otp_attempts'] >= 5) {
            // Xóa OTP để khóa phiên này
            $conn->query("UPDATE users SET otp_code=NULL WHERE email='$email'");
            echo "<script>alert('Bạn đã nhập sai quá 5 lần. Vui lòng thử lại sau.'); window.location.href='/DACS/home/index.php';</script>";
            exit;
        }

        // KIỂM TRA THỜI GIAN
        $now = date("Y-m-d H:i:s");
        if ($now > $user['otp_expiry']) {
            header("Location: verify_otp.php?msg=Mã+OTP+đã+hết+hạn.+Vui+lòng+lấy+mã+lại");
            exit;
        }

        // KIỂM TRA MÃ
        if ($input_otp === $user['otp_code']) {
            // THÀNH CÔNG -> Chuyển sang trang đặt mật khẩu
            $_SESSION['allow_reset_password'] = true; // Cấp quyền đổi pass
            header("Location: reset_password.php");
            exit;
        } else {
            // SAI MÃ -> Tăng số lần sai
            $new_attempts = $user['otp_attempts'] + 1;
            $conn->query("UPDATE users SET otp_attempts=$new_attempts WHERE email='$email'");
            
            $remaining = 5 - $new_attempts;
            header("Location: verify_otp.php?msg=Mã+sai!+Còn+$remaining+lần+thử");
            exit;
        }
    }
}

// 3. ĐẶT LẠI MẬT KHẨU MỚI
if (isset($_POST['reset_pass'])) {
    if (!isset($_SESSION['allow_reset_password']) || !isset($_SESSION['temp_email_reset'])) {
        die("Truy cập không hợp lệ");
    }

    $email = $_SESSION['temp_email_reset'];
    $new_pass = $_POST['password'];
    $confirm_pass = $_POST['password_confirm'];

    if ($new_pass !== $confirm_pass) {
        header("Location: reset_password.php?msg=Mật+khẩu+không+khớp");
        exit;
    }

    $hash = password_hash($new_pass, PASSWORD_DEFAULT);
    
    // Cập nhật pass và xóa OTP
    $stmt = $conn->prepare("UPDATE users SET password=?, otp_code=NULL, otp_expiry=NULL, otp_attempts=0 WHERE email=?");
    $stmt->bind_param("ss", $hash, $email);
    
    if ($stmt->execute()) {
        // Xóa session tạm
        unset($_SESSION['allow_reset_password']);
        unset($_SESSION['temp_email_reset']);
        
        echo "<script>alert('Đổi mật khẩu thành công! Vui lòng đăng nhập lại.'); window.location.href='login.php';</script>";
        exit;
    }
}
?>