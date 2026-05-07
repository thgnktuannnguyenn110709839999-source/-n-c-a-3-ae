<?php 
session_start();
include "../../config/connect.php";
require_once "../../config/app.php";

// Page setup
$page_title = $APP_NAME . " - Danh Sách Sản Phẩm";
$active = 'products';
include "../../partials/header.php";

$result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>
<div class="container">
    <div class="header-actions">
        <h2 class="section-title">Danh Sách Sản Phẩm</h2>
        <a href="create.php" class="btn-primary">+ Thêm Sản Phẩm</a>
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
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Hình Ảnh</th>
                <th>Tên Sản Phẩm</th>
                <th>Giá</th>
                <th>Tồn Kho</th>
                <th>Hành Động</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td>
                    <?php 
                    // Simple direct path from database with admin context
                    $img_src = !empty($row['image']) ? htmlspecialchars($row['image']) : 'https://via.placeholder.com/60?text=No+Img';
                    if (!empty($row['image']) && strpos($row['image'], 'http') !== 0) {
                        $img_src = '../uploads/' . htmlspecialchars($row['image']);
                    }
                    ?>
                    <img src="<?php echo htmlspecialchars($img_src); ?>" width="60" height="60" style="object-fit:cover; border-radius:8px;" onerror="this.src='https://via.placeholder.com/60?text=No+Img'">
                </td>
                <td>
                    <strong><?php echo htmlspecialchars($row['name']); ?></strong>
                    <?php if(!empty($row['brand'])) { ?>
                        <br><small style="color: var(--muted);">Brand: <?php echo htmlspecialchars($row['brand']); ?></small>
                    <?php } ?>
                </td>
                <td style="font-weight: 600; color: var(--brand-dark);"><?php echo number_format($row['price']); ?> VNĐ</td>
                <td>
                    <?php echo (int)$row['stock']; ?> 
                    <?php if($row['stock'] > 0) { ?>
                        <span style="color: green;">✓</span>
                    <?php } else { ?>
                        <span style="color: red;">✗</span>
                    <?php } ?>
                </td>
                <td>
                    <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn-edit">Sửa</a>
                    <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">Xóa</a>
                </td>
            </tr>
            <?php } ?>
            <?php if(mysqli_num_rows($result) == 0) { ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 40px; color: var(--muted);">
                        Chưa có sản phẩm nào. <a href="create.php" class="btn-primary" style="margin-left: 10px;">Thêm sản phẩm đầu tiên</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<?php include "../../partials/footer.php"; ?>