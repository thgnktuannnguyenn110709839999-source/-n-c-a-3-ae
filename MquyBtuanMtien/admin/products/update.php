<?php 
session_start();
// Kiểm tra quyền truy cập
/*
if(!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit();
}
*/
// Giả lập lấy thông tin sản phẩm dựa vào ID từ URL (vd: update.php?id=1)
$productId = isset($_GET['id']) ? $_GET['id'] : 1;
// Giả định dữ liệu sản phẩm hiện tại lấy từ cơ sở dữ liệu
$currentProduct = [
    'id' => $productId,
    'name' => 'Sản phẩm mẫu ' . $productId,
    'price' => 500000,
    'description' => 'Đây là mô tả chi tiết của sản phẩm hiện tại được điền sẵn để bạn có thể cập nhật thông tin dễ dàng.'
];
?>
<!DOCTYPE html>
<html>
<head>
<title>Cập Nhật Sản Phẩm</title>
<link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<header>
    <div class="logo">
        <a href="../../index.php" style="color: white; text-decoration: none; font-size: 24px; font-weight: bold;">Logo Của Bạn</a>
    </div>
    <nav>
        <a href="../../index.php">Trang Chủ</a>
        <a href="../../admin/dashboard.php">Dashboard</a>
        <?php if(isset($_SESSION['user'])){ ?>
            <a href="../../auth/logout.php">Đăng Xuất</a>
        <?php } else { ?>
            <a href="../../auth/login.php">Đăng Nhập</a>
        <?php } ?>
    </nav>
</header>
<div class="container">
    <div class="header-actions">
        <h2>Cập Nhật Sản Phẩm (#<?php echo htmlspecialchars($currentProduct['id']); ?>)</h2>
        <a href="../../index.php" class="btn-back">&laquo; Quay lại Danh Sách</a>
    </div>
    <form action="" method="POST">
        <!-- Input ẩn chứa ID để gửi lên submit server -->
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($currentProduct['id']); ?>">
        <label>Tên sản phẩm</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($currentProduct['name']); ?>" required>
        <label>Giá (VNĐ)</label>
        <input type="number" name="price" value="<?php echo htmlspecialchars($currentProduct['price']); ?>" required>
        <label>Mô tả chi tiết</label>
        <textarea name="description"><?php echo htmlspecialchars($currentProduct['description']); ?></textarea>
        <button type="submit">Lưu Cập Nhật</button>
    </form>
</div>
<footer>
    <p>&copy; <?php echo date("Y"); ?> Bản quyền thiết kế thuộc về bạn. All Rights Reserved.</p>
</footer>
</body>
</html>