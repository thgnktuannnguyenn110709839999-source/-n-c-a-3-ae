<?php 
session_start();
include "../config/connect.php";
require_once "../config/app.php";

// Đếm số lượng
$cart_count = 0;
$total_price = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
        $total_price += ($item['price'] * $item['quantity']);
    }
}

// Page setup
$page_title = $APP_NAME . " - Giỏ Hàng";
$active = 'cart';
include "../partials/header.php";
?>
<div class="container">
    <h2 class="section-title">Giỏ Hàng Của Bạn</h2>
    <?php 
    if(isset($_SESSION['success_msg'])){
        echo "<div class='success-alert'>" . $_SESSION['success_msg'] . "</div>";
        unset($_SESSION['success_msg']);
    }
    if(isset($_SESSION['error_msg'])){
        echo "<div class='error-msg'>" . $_SESSION['error_msg'] . "</div>";
        unset($_SESSION['error_msg']);
    }
    ?>
    <?php if($cart_count > 0) { ?>
        <table>
            <thead>
                <tr>
                    <th>Sản Phẩm</th>
                    <th>Giá</th>
                    <th>Số Lượng</th>
                    <th>Thành Tiền</th>
                    <th>Hành Động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($_SESSION['cart'] as $id => $item) { 
                    $subtotal = $item['price'] * $item['quantity'];
                    // Simple direct path from database
                    $img_src = !empty($item['image']) ? htmlspecialchars($item['image']) : 'https://via.placeholder.com/60?text=Img';
                ?>
                <tr>
                    <td class="product-name-cell">
                        <img src="<?php echo $img_src; ?>" class="cart-img" onerror="this.src='https://via.placeholder.com/60?text=Img'">
                        <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                    </td>
                    <td><?php echo number_format($item['price']); ?> VNĐ</td>
                    <td>
                        <?php echo $item['quantity']; ?>
                    </td>
                    <td style="font-weight: bold; color: var(--brand-dark);"><?php echo number_format($subtotal); ?> VNĐ</td>
                    <td>
                        <a href="remove_cart.php?id=<?php echo $id; ?>" class="btn-remove">Xóa</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
        <div class="cart-summary">
            <span class="total-label">Tổng thanh toán:</span>
            <span class="total-amount"><?php echo number_format($total_price); ?> VNĐ</span>
        </div>
        <div class="cart-actions">
            <a href="../index.php" class="btn-continue">&laquo; Tiếp Tục Mua Sắm</a>
            <a href="#" class="btn-checkout" onclick="alert('Tính năng thanh toán đang được phát triển!');">Thanh Toán Ngay</a>
        </div>
    <?php } else { ?>
        <div class="empty-cart" style="text-align: center; padding: 60px 20px;">
            <p style="color: var(--muted); font-size: 18px; margin-bottom: 20px;">Giỏ hàng của bạn đang trống.</p>
            <a href="../index.php" class="btn-continue" style="display:inline-block;">Mua Sắm Ngay</a>
        </div>
    <?php } ?>
</div>
<?php include "../partials/footer.php"; ?>
