<?php
session_start();
include "../config/connect.php";

$id = $_GET['id'] ?? 0;

if (isset($_SESSION['cart'][$id])) {
    unset($_SESSION['cart'][$id]);
    
    // --- Lưu vào CSDL nếu đã đăng nhập ---
    if (isset($_SESSION['user']) && $_SESSION['user'] !== "admin@gmail.com") {
        $cart_json = json_encode($_SESSION['cart'], JSON_UNESCAPED_UNICODE);
        $email = $_SESSION['user'];
        $stmt_update = $conn->prepare("UPDATE users SET cart_data = ? WHERE email = ?");
        $stmt_update->bind_param("ss", $cart_json, $email);
        $stmt_update->execute();
        $stmt_update->close();
    }
}

header("Location: cart.php");
exit();
?>
