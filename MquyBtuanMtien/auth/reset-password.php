<?php session_start(); include "../config/connect.php"; ?>
<!DOCTYPE html>
<html>
<head>
<title>Khôi Phục Mật Khẩu</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header>
    <div class="logo">
        <a href="../index.php" style="color: white; text-decoration: none; font-size: 24px; font-weight: bold; display:flex; align-items:center;">>
            <img src="../uploads/logo.png" alt="Logo" height="40" style="margin-right: 10px; border-radius: 5px;">
            Shop Của Bạn
        </a>
    </div>
    <nav>
        <a href="../index.php">Trang Chủ</a>
        <a href="../about.php">Giới Thiệu</a>
        <a href="../contact.php">Liên Hệ</a>
        <?php if(isset($_SESSION['user'])){ ?>
            <a href="../admin/dashboard.php">Dashboard</a>
            <a href="../auth/logout.php">Đăng Xuất</a>
        <?php } else { ?>
            <a href="../auth/login.php">Đăng Nhập</a>
        <?php } ?>
    </nav>
</header>
<div class="container">
    <h2>Khôi Phục Mật Khẩu</h2>
    <p>Nhập địa chỉ email của bạn để nhận liên kết khôi phục mật khẩu.</p>
    <form action="" method="POST">
        <label>Email khôi phục</label>
        <input type="email" name="email" placeholder="Nhập địa chỉ email đã đăng ký..." required>
        <button type="submit">Gửi Yêu Cầu</button>
        <div class="links">
            <a href="../auth/login.php">Quay lại Đăng Nhập</a> | 
            <a href="../auth/register.php">Đăng Ký Mới</a>
        </div>
    </form>
</div>
<footer>
    <p>&copy; <?php echo date("Y"); ?> Bản quyền thiết kế thuộc về bạn. All Rights Reserved.</p>
</footer>
</body>
</html>
