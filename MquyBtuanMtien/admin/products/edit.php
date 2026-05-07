<?php
session_start();
include "../../config/connect.php";
require_once "../../config/app.php";

$id = $_GET['id'] ?? 0;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'] ?? '';
    $brand = $_POST['brand'] ?? '';
    $stock = (int)($_POST['stock'] ?? 0);
    
    // Lấy ảnh cũ
    $stmt = $conn->prepare("SELECT image FROM products WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product_old = $result->fetch_assoc();
    $stmt->close();
    $image_path = $product_old['image']; // Mặc định giữ nguyên ảnh cũ
    
    // Xử lý upload ảnh mới
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
        $upload_dir = '../../uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $file_name = time() . '_' . basename($_FILES['image_file']['name']);
        $target_file = $upload_dir . $file_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'png', 'jpeg', 'gif', 'webp'];
        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], $target_file)) {
                $image_path = $file_name; // Lưu chỉ tên file
                // Xóa ảnh cũ nếu có và là file upload
                if (!empty($product_old['image']) && file_exists('../../uploads/' . $product_old['image'])) {
                    unlink('../../uploads/' . $product_old['image']);
                }
            } else {
                $_SESSION['error_msg'] = "Có lỗi khi tải ảnh lên.";
            }
        } else {
            $_SESSION['error_msg'] = "Chỉ cho phép tải lên file JPG, JPEG, PNG, GIF, WEBP.";
        }
    } elseif (!empty($_POST['image_url'])) {
        $image_path = $_POST['image_url'];
    }
    
    if (!isset($_SESSION['error_msg'])) {
        $stmt = $conn->prepare("UPDATE products SET name=?, price=?, description=?, brand=?, stock=?, image=? WHERE id=?");
        $stmt->bind_param("sisisii", $name, $price, $description, $brand, $stock, $image_path, $id);
        if ($stmt->execute()) {
            $_SESSION['success_msg'] = "Cập nhật sản phẩm thành công!";
            header("Location: index.php");
            exit();
        } else {
            $_SESSION['error_msg'] = "Có lỗi xảy ra: " . $stmt->error;
        }
        $stmt->close();
    }
}

$stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

if (!$product) {
    die("Không tìm thấy sản phẩm!");
}

// Page setup
$page_title = $APP_NAME . " - Sửa Sản Phẩm";
$active = 'products';
include "../../partials/header.php";
?>
<div class="container">
    <div class="header-actions">
        <h2 class="section-title">Sửa Sản Phẩm</h2>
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
        <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
        
        <label>Thương Hiệu:</label>
        <input type="text" name="brand" value="<?php echo htmlspecialchars($product['brand'] ?? ''); ?>" placeholder="Ví dụ: Apple, Samsung, Dell...">
        
        <label>Giá (VNĐ):</label>
        <input type="number" name="price" value="<?php echo $product['price']; ?>" required>
        
        <label>Số Lượng Tồn Kho:</label>
        <input type="number" name="stock" value="<?php echo (int)($product['stock'] ?? 0); ?>" min="0">
        
        <label>Ảnh Hiện Tại:</label>
        <br>
        <?php 
        if (!empty($product['image'])) { 
            $img_src = (strpos($product['image'], 'http') === 0) ? $product['image'] : '../../uploads/' . $product['image'];
        ?>
            <img src="<?php echo htmlspecialchars($img_src); ?>" width="150" style="margin-bottom:15px; border:1px solid #ddd; padding:2px; border-radius:8px;" onerror="this.src='https://via.placeholder.com/150?text=Error'">
        <?php } else { echo "<i style='color: var(--muted);'>Chưa có ảnh</i><br><br>"; } ?>
        
        <label>Upload Ảnh Mới Từ Máy Tính (Nếu muốn thay đổi):</label>
        <input type="file" name="image_file" accept="image/*">
        
        <label>Hoặc Đổi Link Hình Ảnh (URL):</label>
        <input type="text" name="image_url" placeholder="Để trống nếu upload file" value="<?php echo (!empty($product['image']) && strpos($product['image'], 'http') === 0) ? htmlspecialchars($product['image']) : ''; ?>">
        
        <label>Mô tả:</label>
        <textarea name="description"><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
        
        <button type="submit" class="btn-primary">Cập Nhật</button>
    </form>
</div>
<?php include "../../partials/footer.php"; ?>
