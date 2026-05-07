<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/app.php';

$active = $active ?? '';
$page_title = $page_title ?? $APP_NAME;
$is_logged_in = isset($_SESSION['user']);
$is_admin = (($_SESSION['role'] ?? '') === 'admin');

$cart_count = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += (int)($item['quantity'] ?? 0);
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo h($page_title); ?></title>
    <link rel="stylesheet" href="<?php echo h(url_path('assets/css/style.css')); ?>">
</head>
<body>
<header class="site-header">
    <div class="topbar">
        <div class="topbar-inner">
            <div class="brand">
                <a href="<?php echo h(url_path('index.php')); ?>">
                    <img src="<?php echo h(url_path('assets/img/logo.png')); ?>" alt="Logo" width="34" height="34" onerror="this.style.display='none'">
                    <span class="brand-text"><?php echo h(strtoupper($APP_NAME)); ?></span>
                </a>
            </div>

            <div class="branch-select">
                <span class="branch-label">Xem giá, tồn kho tại</span>
                <strong>Hà Nội</strong>
            </div>

            <form class="header-search" action="<?php echo h(url_path('index.php')); ?>" method="GET">
                <input type="text" name="q" placeholder="Tìm kiếm sản phẩm ...">
                <button type="submit" aria-label="Tìm kiếm">🔍</button>
            </form>

            <div class="top-links">
                <?php if ($is_logged_in) { ?>
                    <a href="<?php echo h(url_path('auth/logout.php')); ?>">Đăng xuất</a>
                <?php } else { ?>
                    <a href="<?php echo h(url_path('auth/login.php')); ?>">Đăng nhập</a>
                    <a href="<?php echo h(url_path('auth/register.php')); ?>">Đăng ký</a>
                <?php } ?>
                <a href="<?php echo h(url_path('contact.php')); ?>">Tin tức</a>
                <a href="<?php echo h(url_path('contact.php')); ?>">Events</a>
                <?php if ($is_logged_in && $is_admin) { ?>
                    <a href="<?php echo h(url_path('admin/dashboard.php')); ?>">Dashboard</a>
                <?php } ?>
            </div>
        </div>
    </div>

    <nav class="category-nav">
        <a href="<?php echo h(url_path('index.php')); ?>"<?php echo $active === 'home' ? ' class="active"' : ''; ?>>📱 Điện thoại</a>
        <a href="<?php echo h(url_path('index.php')); ?>">💻 Máy tính bảng</a>
        <a href="<?php echo h(url_path('index.php')); ?>">🖥️ Laptop</a>
        <a href="<?php echo h(url_path('index.php')); ?>">📺 Tivi</a>
        <a href="<?php echo h(url_path('index.php')); ?>">🎧 Phụ kiện</a>
        <a href="<?php echo h(url_path('index.php')); ?>">⌚ Đồng hồ thông minh</a>
        <a href="<?php echo h(url_path('index.php')); ?>">🎵 Tai nghe</a>
        <a href="<?php echo h(url_path('contact.php')); ?>">🛠️ Sửa chữa</a>
        <?php if (!$is_admin) { ?>
            <a href="<?php echo h(url_path('cart/cart.php')); ?>" class="cart-link">
                🛒 Giỏ hàng <?php if ($cart_count > 0) echo "<span class='cart-badge'>" . (int)$cart_count . "</span>"; ?>
            </a>
        <?php } ?>
    </nav>
</header>
