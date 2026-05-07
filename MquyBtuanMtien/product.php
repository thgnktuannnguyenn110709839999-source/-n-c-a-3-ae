<?php
session_start();
include __DIR__ . "/config/connect.php";
require_once __DIR__ . "/config/app.php";

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: " . url_path("index.php"));
    exit();
}

$stmt = $conn->prepare("SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result ? $result->fetch_assoc() : null;
$stmt->close();

if (!$product) {
    header("Location: " . url_path("index.php"));
    exit();
}

$page_title = $APP_NAME . " - " . ($product['name'] ?? 'Sản phẩm');
$active = '';
include __DIR__ . "/partials/header.php";

$img_src = !empty($product['image']) ? 'uploads/' . h($product['image']) : 'uploads/1778118030_images.jpg';
?>

<div class="container" style="max-width: 1100px;">
    <div style="display:grid; grid-template-columns: 1.1fr 0.9fr; gap: 28px; align-items:start;">
        <div style="background:white; border:1px solid #e2e8f0; border-radius:16px; overflow:hidden; box-shadow: var(--shadow-md);">
            <img src="<?php echo $img_src; ?>" alt="<?php echo h($product['name']); ?>" style="width:100%; height:420px; object-fit:cover; background:#f1f5f9;" onerror="this.src='https://via.placeholder.com/800x600?text=No+Image'">
        </div>

        <div style="background:white; border:1px solid #e2e8f0; border-radius:16px; padding:24px; box-shadow: var(--shadow-md);">
            <h2 style="margin-bottom:10px;"><?php echo h($product['name']); ?></h2>
            <div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom: 10px; color:#64748b; font-size: 14px;">
                <?php if(!empty($product['brand'])) { ?><span><strong>Hãng:</strong> <?php echo h($product['brand']); ?></span><?php } ?>
                <?php if(!empty($product['category_name'])) { ?><span><strong>Danh mục:</strong> <?php echo h($product['category_name']); ?></span><?php } ?>
            </div>
            <div class="product-price" style="font-size: 32px; font-weight: 700; color: var(--brand-dark); margin: 16px 0;"><?php echo number_format((int)$product['price']); ?> VNĐ</div>
            <div style="color:#64748b; margin-bottom: 16px;">
                <strong>Tình trạng:</strong>
                <?php echo ((int)$product['stock'] > 0) ? "Còn hàng (" . (int)$product['stock'] . ")" : "Hết hàng"; ?>
            </div>

            <form action="<?php echo h(url_path('cart/add_to_cart.php')); ?>" method="POST" data-ajax="add-to-cart" style="max-width:100%; padding:0; background:transparent; box-shadow:none;">
                <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">
                <div style="display:flex; gap: 10px; align-items:center; margin-bottom: 14px;">
                    <label style="margin:0; font-weight:600;">Số lượng</label>
                    <input type="number" name="quantity" value="1" min="1" max="99" style="width:120px; margin:0;">
                </div>
                <button type="submit" class="btn-add-cart" <?php echo ((int)$product['stock'] <= 0) ? 'disabled style="opacity:.6; cursor:not-allowed;"' : ''; ?>>
                    Thêm vào giỏ
                </button>
            </form>

            <div style="margin-top: 16px;">
                <a class="btn-continue" href="<?php echo h(url_path('index.php')); ?>">&laquo; Quay lại mua sắm</a>
            </div>
        </div>
    </div>

    <div style="margin-top: 28px; background:white; border:1px solid #e2e8f0; border-radius:16px; padding:24px; box-shadow: var(--shadow-sm);">
        <h3 style="margin-bottom: 16px; color: var(--text); font-size: 20px;">Mô tả sản phẩm</h3>
        <div style="color:#334155; line-height: 1.6; white-space: pre-wrap;"><?php echo h($product['description'] ?? 'Chưa có mô tả chi tiết cho sản phẩm này.'); ?></div>
    </div>
</div>

<?php include __DIR__ . "/partials/footer.php"; ?>

