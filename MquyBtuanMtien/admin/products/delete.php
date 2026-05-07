<?php
session_start();
include "../../config/connect.php";
require_once "../../config/app.php";

$id = $_GET['id'] ?? 0;

// Lấy thông tin sản phẩm để xóa ảnh nếu có
$stmt = $conn->prepare("SELECT image FROM products WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

if ($product) {
    // Xóa ảnh file nếu tồn tại
    if (!empty($product['image']) && file_exists('../../uploads/' . $product['image'])) {
        unlink('../../uploads/' . $product['image']);
    }
    
    // Xóa sản phẩm khỏi database
    $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    
    $_SESSION['success_msg'] = "Đã xóa sản phẩm thành công!";
} else {
    $_SESSION['error_msg'] = "Không tìm thấy sản phẩm!";
}

header("Location: index.php");
exit();
?>
