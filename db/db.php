<?php
$servername = "localhost";
$username   = "root";      
$password   = "";          
$dbname     = "vn_animals"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

if (!function_exists('get_animal_detail_by_id')) {
    function get_animal_detail_by_id($id) {
        global $conn;
        $sql = "SELECT * FROM animals WHERE id = ?";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $data = $result->fetch_assoc(); 
        
        $stmt->close();
        return $data;
    }
}


if (!function_exists('search_animals')) {
    function search_animals($keyword) {
        global $conn;
        $sql = "SELECT * FROM animals 
                WHERE name_vi LIKE ?"; 
        $stmt = $conn->prepare($sql);
        $likeParam = "%" . $keyword . "%";
        $stmt->bind_param("s", $likeParam);   
        $stmt->execute();
        $result = $stmt->get_result();
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        $stmt->close();
        return $data;
    }
}

if (!function_exists('get_tag_by_id')) {
    function get_tag_by_id($tag_id) {
        global $conn;
        $stmt = $conn->prepare("SELECT * FROM tags WHERE TagID = ?");
        $stmt->bind_param("i", $tag_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}

if (!function_exists('get_categories_by_tag')) {
    function get_categories_by_tag($tag_id) {
        global $conn;
        $stmt = $conn->prepare("SELECT * FROM categories WHERE TagID = ?");
        $stmt->bind_param("i", $tag_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}

if (!function_exists('get_category_info')) {
    function get_category_info($cat_id) {
        global $conn;
        $stmt = $conn->prepare("SELECT * FROM categories WHERE CategorID = ?");
        $stmt->bind_param("i", $cat_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}

if (!function_exists('get_animals_by_category_id')) {
    function get_animals_by_category_id($cat_id) {
        global $conn;
        $stmt = $conn->prepare("SELECT * FROM animals WHERE CategorID = ? ORDER BY id DESC");
        $stmt->bind_param("i", $cat_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}

?>