<?php 
session_start();
include "config/connect.php";
require_once "config/app.php";

// Lấy danh sách sản phẩm
$products_query = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");

// Page setup
$page_title = $APP_NAME . " - Trang Chủ";
$active = 'home';
include "partials/header.php";
?>

<div class="hero">
    <h1>Khám Phá Sản Phẩm Của Chúng Tôi</h1>
    <p>Chất lượng hàng đầu, giá cả phải chăng, giao hàng nhanh chóng.</p>
</div>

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

<div class="container">
    <h2 class="section-title">Sản Phẩm Mới Nhất</h2>

    <div class="product-grid">

        <?php while($row = mysqli_fetch_assoc($products_query)) { 

            // Đường dẫn ảnh
            $img_src = !empty($row['image']) 
                ? 'uploads/' . htmlspecialchars($row['image']) 
                : 'uploads/1778125627_xiaomi17.jpg';

                  // Fix cho Xiaomi 17 Pro Max
            if (stripos($row['name'], 'Xiaomi 17 Pro Max') !== false) {
                $img_src = 'uploads/1778125497_xiaomi 17 pro max.jpg';
            }
             if (stripos($row['name'], 'Iphone 17') !== false) {
                $img_src = 'uploads/iphone 17.jpg';
            }
             if (stripos($row['name'], 'Find x9 Pro') !== false) {
                $img_src = 'uploads/1778125549_x9 pro.jpg';
            }
             if (stripos($row['name'], 'X300 Ultra') !== false) {
                $img_src = 'uploads/1778125354_x300.jpg';
            }
        ?>

        <div class="product-card">

            <a href="product.php?id=<?php echo $row['id']; ?>" 
               style="text-decoration: none; color: inherit; display: block;">

                <img 
                    src="<?= $img_src ?>" 
                    alt="<?php echo htmlspecialchars($row['name']); ?>" 
                    class="product-image"
                    onerror="this.src='uploads/1778118030_images.jpg'"
                >

                <div class="product-info">

                    <h3 class="product-title">
                        <?php echo htmlspecialchars($row['name']); ?>
                    </h3>

                    <div class="product-price">
                        <?php echo number_format($row['price']); ?> VNĐ
                    </div>

                    <div class="product-desc">
                        <?php 
                        echo htmlspecialchars(
                            mb_substr($row['description'] ?? '', 0, 80)
                        ) . '...'; 
                        ?>
                    </div>

                </div>
            </a>

            <form action="cart/add_to_cart.php" 
                  method="POST" 
                  style="margin-top: auto; padding: 0 18px 18px;">

                <input type="hidden" 
                       name="product_id" 
                       value="<?php echo $row['id']; ?>">

                <input type="hidden" 
                       name="quantity" 
                       value="1">

                <button type="submit" class="btn-add-cart">
                    Thêm Vào Giỏ
                </button>

            </form>

        </div>

        <?php } ?>

        <?php if(mysqli_num_rows($products_query) == 0) { ?>
            <p style="grid-column: 1/-1; text-align: center; color: #777;">
                Hiện chưa có sản phẩm nào.
            </p>
        <?php } ?>

    </div>
</div>

<?php include "partials/footer.php"; ?>