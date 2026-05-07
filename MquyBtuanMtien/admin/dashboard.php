<?php 
session_start();
include "../config/connect.php";
require_once __DIR__ . "/../config/app.php";
require_once __DIR__ . "/../config/auth.php";
require_admin();

// Page setup
$page_title = $APP_NAME . " - Dashboard";
$active = 'dashboard';
include __DIR__ . "/../partials/header.php";
?>
<div class="container">
    <h2 class="section-title">Bảng Điều Khiển Tổng Quan</h2>
    <p style="text-align: center; color: var(--muted); margin-bottom: 40px;">Chào mừng bạn quay lại hệ thống quản lý!</p>
    <?php
    $total_products = 0;
    $res_p = mysqli_query($conn, "SELECT COUNT(*) as c FROM products");
    if($res_p && $row_p = mysqli_fetch_assoc($res_p)) $total_products = $row_p['c'];
    $total_users = 0;
    $res_u = mysqli_query($conn, "SELECT COUNT(*) as c FROM users");
    if($res_u && $row_u = mysqli_fetch_assoc($res_u)) $total_users = $row_u['c'];
    ?>
    <div class="dashboard-cards">
        <div class="card">
            <h3>Tổng Sản Phẩm</h3>
            <p class="number"><?php echo $total_products; ?></p>
        </div>
        <div class="card">
            <h3>Tổng Người Dùng</h3>
            <p class="number"><?php echo $total_users; ?></p>
        </div>
        <div class="card">
            <h3>Tổng Đơn Hàng</h3>
            <p class="number">0</p>
        </div>
    </div>
    <div class="actions" style="text-align: center; margin-top: 40px;">
        <a href="products/index.php" class="btn-primary">Chuyển đến Danh Sách Sản Phẩm</a>
    </div>
</div>
<?php include __DIR__ . "/../partials/footer.php"; ?>