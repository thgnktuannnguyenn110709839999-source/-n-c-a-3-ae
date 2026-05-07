<?php
session_start();
include "../config/connect.php";

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id'])) {
    $product_id = (int)$_POST['product_id'];
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

    // Kiểm tra sản phẩm có tồn tại không
    $stmt = $conn->prepare("SELECT id, name, price, image FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($product = $result->fetch_assoc()) {
        // Khởi tạo giỏ hàng nếu chưa có
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Nếu sản phẩm đã có trong giỏ, tăng số lượng
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] += $quantity;
        } else {
            // Nếu chưa có, thêm mới
            $_SESSION['cart'][$product_id] = [
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'quantity' => $quantity
            ];
        }
        
        // --- Lưu vào CSDL nếu đã đăng nhập ---
        if (isset($_SESSION['user']) && $_SESSION['user'] !== "admin@gmail.com") {
            $cart_json = json_encode($_SESSION['cart'], JSON_UNESCAPED_UNICODE);
            $email = $_SESSION['user'];
            $stmt_update = $conn->prepare("UPDATE users SET cart_data = ? WHERE email = ?");
            $stmt_update->bind_param("ss", $cart_json, $email);
            $stmt_update->execute();
            $stmt_update->close();
        }
        
        $_SESSION['success_msg'] = "Đã thêm " . $product['name'] . " vào giỏ hàng!";
    }
    $stmt->close();
}

header("Location: " . $_SERVER['HTTP_REFERER']);
exit();
?>
