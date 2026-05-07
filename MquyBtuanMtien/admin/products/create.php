<?php
session_start();
include "../../config/connect.php";
require_once "../../config/app.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'] ?? '';
    $brand = $_POST['brand'] ?? '';
    $stock = (int)($_POST['stock'] ?? 0);
    
    // Xử lý upload ảnh
    $image_path = '';
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
        $upload_dir = '../../uploads/'; // Upload to uploads directory
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $file_name = time() . '_' . basename($_FILES['image_file']['name']);
        $target_file = $upload_dir . $file_name;
        // Chỉ cho phép định dạng ảnh
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'png', 'jpeg', 'gif', 'webp'];
        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], $target_file)) {
                $image_path = $file_name; // Lưu chỉ tên file, display sẽ thêm uploads/
                $_SESSION['success_msg'] = "Upload ảnh thành công: " . $file_name;
            } else {
                $_SESSION['error_msg'] = "Có lỗi khi tải ảnh lên.";
            }
        } else {
            $_SESSION['error_msg'] = "Chỉ cho phép tải lên file JPG, JPEG, PNG, GIF, WEBP.";
        }
    } else {
        // Nếu không upload ảnh, có thể lấy từ URL
        $image_path = $_POST['image_url'] ?? '';
        if (!empty($image_path)) {
            $_SESSION['success_msg'] = "Sử dụng ảnh từ URL.";
        }
    }
    
    if (!isset($_SESSION['error_msg'])) {
        $stmt = $conn->prepare("INSERT INTO products (name, price, description, brand, stock, image) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sisisi", $name, $price, $description, $brand, $stock, $image_path);
        if ($stmt->execute()) {
            $_SESSION['success_msg'] = "Thêm sản phẩm thành công!";
            header("Location: index.php");
            exit();
        } else {
            $_SESSION['error_msg'] = "Có lỗi xảy ra: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Page setup
$page_title = $APP_NAME . " - Thêm Sản Phẩm";
$active = 'products';
include "../../partials/header.php";
?>
<div class="container">
    <div class="header-actions">
        <h2 class="section-title">Thêm Sản Phẩm Mới</h2>
        <a href="index.php" class="btn-back">&laquo; Quay lại Danh Sách</a>
    </div>
    <?php 
    if(isset($_SESSION['error_msg'])){
        echo "<div class='error-msg'>" . $_SESSION['error_msg'] . "</div>";
        unset($_SESSION['error_msg']);
    }
    ?>
    <form method="POST" enctype="multipart/form-data">
        <label>Tên Sản Phẩm:</label>
        <input type="text" name="name" required>
        
        <label>Thương Hiệu:</label>
        <input type="text" name="brand" placeholder="Ví dụ: Apple, Samsung, Dell...">
        
        <label>Giá (VNĐ):</label>
        <input type="number" name="price" required>
        
        <label>Số Lượng Tồn Kho:</label>
        <input type="number" name="stock" value="0" min="0">
        
        <label>Upload Hình Ảnh Từ Máy Tính:</label>
        <input type="file" name="image_file" accept="image/*">
        
        <label>Hoặc Nhập Link Hình Ảnh (URL):</label>
        <input type="text" name="image_url" placeholder="Ví dụ: https://link-anh.com/a.jpg">
        
        <label>Mô tả:</label>
        <textarea name="description"></textarea>
        
        <button type="submit" class="btn-primary">Lưu Sản Phẩm</button>
    </form>
</div>
<?php include "../../partials/footer.php"; ?>
