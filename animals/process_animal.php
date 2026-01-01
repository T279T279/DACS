<?php
session_start();
require __DIR__ . '/../db/db.php';

if (!isset($_SESSION['user_id'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        header("Location: /DACS/users/login.php?msg=Vui+lòng+đăng+nhập");
        exit;
    }
    die("Bạn không có quyền thực hiện hành động này.");
}

function uploadImage($file) {
    if (isset($file) && $file['error'] === 0) {
        $target_dir = __DIR__ . "/../uploads/";
        
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $fileType = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (!in_array($fileType, $allowedTypes)) {
            return null; 
        }

        $newFileName = time() . "_" . rand(1000, 9999) . "." . $fileType;
        $target_file = $target_dir . $newFileName;
        
        if (move_uploaded_file($file["tmp_name"], $target_file)) {
            return "/DACS/uploads/" . $newFileName;
        }
    }
    return null; 
}
if (isset($_POST['action']) && $_POST['action'] == 'add') {
    $name_vi = trim($_POST['name_vi']);
    $scientific_name = trim($_POST['scientific_name']);
    $tag_id = intval($_POST['tag_id']); 
    
    $description = $_POST['description'];
    $features = $_POST['features'];
    $distribution = $_POST['distribution'];
    $conservation = $_POST['conservation_status'];
    $return_url = $_POST['return_url'] ?? '/DACS/home/index.php';
    $image_url = uploadImage($_FILES['image']);
    
    if (!$image_url) {
        $image_url = "https://via.placeholder.com/300?text=No+Image"; 
        $cat_image_name = "default.png"; // Tên file mặc định cho danh mục
    } else {
        $cat_image_name = basename($image_url);
    }

    $categorID = 0;
    
    if (isset($_POST['categor_id']) && $_POST['categor_id'] == 'new_option' && !empty($_POST['new_category_name'])) {
        $new_cat_name = trim($_POST['new_category_name']);
        
        $stmt_cat = $conn->prepare("INSERT INTO categories (Categories, TagID, img) VALUES (?, ?, ?)");
        $stmt_cat->bind_param("sis", $new_cat_name, $tag_id, $cat_image_name);
        
        if ($stmt_cat->execute()) {
            $categorID = $conn->insert_id; 
        } else {
            die("Lỗi tạo danh mục mới: " . $conn->error);
        }
        $stmt_cat->close();
        
    } else {
        $categorID = intval($_POST['categor_id']);
    }

    $sql = "INSERT INTO animals (name_vi, scientific_name, CategorID, TagID, description, features, distribution, conservation_status, image_url) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssiisssss", $name_vi, $scientific_name, $categorID, $tag_id, $description, $features, $distribution, $conservation, $image_url);
    
    if ($stmt->execute()) {
        header("Location: " . $return_url);
        exit;
    } else {
        echo "Lỗi hệ thống: " . $conn->error;
    }
}

if (isset($_POST['action']) && $_POST['action'] == 'edit') {
    $id = intval($_POST['id']);
    $categorID = intval($_POST['categor_id']); // Cập nhật danh mục
        
    $name_vi = trim($_POST['name_vi']);
    $scientific_name = trim($_POST['scientific_name']);
    $description = $_POST['description'];
    $features = $_POST['features'];
    $distribution = $_POST['distribution'];
    $conservation = $_POST['conservation_status'];
    
    $new_image = uploadImage($_FILES['image']);
    
    if ($new_image) {
        $sql = "UPDATE animals SET name_vi=?, scientific_name=?, CategorID=?, description=?, features=?, distribution=?, conservation_status=?, image_url=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssisssssi", $name_vi, $scientific_name, $categorID, $description, $features, $distribution, $conservation, $new_image, $id);
    } else {
        $sql = "UPDATE animals SET name_vi=?, scientific_name=?, CategorID=?, description=?, features=?, distribution=?, conservation_status=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssissssi", $name_vi, $scientific_name, $categorID, $description, $features, $distribution, $conservation, $id);
    }

    if ($stmt->execute()) {
        header("Location: animal_detail.php?id=" . $id);
        exit;
    } else {
        echo "Lỗi cập nhật: " . $conn->error;
    }
}

if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id = intval($_GET['id']);
    
    
    $sql = "DELETE FROM animals WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: /DACS/home/index.php?msg=Đã+xóa+thành+công");
        exit;
    } else {
        echo "Lỗi xóa: " . $conn->error;
    }
}
?>