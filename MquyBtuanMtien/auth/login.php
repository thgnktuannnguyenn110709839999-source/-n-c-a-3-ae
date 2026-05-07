<?php 
session_start();
include "../config/connect.php";
require_once "../config/app.php";
$cookie_time = time() + (86400 * 30); // Cookie tồn tại trong 30 ngày
// Xử lý Đăng Nhập
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    // Kiểm tra xem User có tick vào checkbox Ghi nhớ đăng nhập không
    $remember = isset($_POST['remember']);
    // Kiểm tra user từ database
    $isValid = false;
    $user_role = 'customer';
    
    // Hardcoded admin login (backup method)
    if ($email === "admin@gmail.com" && $password === "123") {
        $isValid = true;
        $user_role = 'admin';
    } else {
        // Database login
        $stmt = $conn->prepare("SELECT password, role FROM users WHERE email = ? OR username = ?");
        $stmt->bind_param("ss", $email, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                $isValid = true;
                $user_role = $row['role'] ?? 'customer';
            }
        }
        $stmt->close();
    }
    if ($isValid) {
        $_SESSION['user'] = $email;
        $_SESSION['role'] = $user_role;
        // --- XỬ LÝ COOKIE ---
        if ($remember) {
            // Lưu Cookie để tự động điền trong 30 ngày tới
            setcookie('user_email', $email, $cookie_time, "/");
            setcookie('user_password', $password, $cookie_time, "/");
        } else {
            // Hủy Cookie nếu user không ấn Nhớ Đăng Nhập
            setcookie('user_email', '', time() - 3600, "/");
            setcookie('user_password', '', time() - 3600, "/");
        }
        header('Location: ../index.php');
        exit();
    } else {
        $error = "Email hoặc mật khẩu sai! (Ví dụ: admin@gmail.com / 123)";
    }
}
// Auto-login từ Cookie nếu chưa có Session
if (!isset($_SESSION['user']) && isset($_COOKIE['user_email']) && isset($_COOKIE['user_password'])) {
    $c_email = $_COOKIE['user_email'];
    $c_pass = $_COOKIE['user_password'];
    if ($c_email === "admin@gmail.com" && $c_pass === "123") {
        $_SESSION['user'] = $c_email;
        $_SESSION['role'] = 'admin';
    } else {
        $stmt = $conn->prepare("SELECT password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $c_email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            if (password_verify($c_pass, $row['password'])) {
                $_SESSION['user'] = $c_email;
                $_SESSION['role'] = $row['role'] ?? 'customer';
            }
        }
        $stmt->close();
    }
}
// Nếu đã đăng nhập (hoặc vừa được auto-login) thì đi TRỰC TIẾP vào TRANG CHỦ theo yêu cầu
if (isset($_SESSION['user'])) {
    $email = $_SESSION['user'];
    // --- ĐỒNG BỘ GIỎ HÀNG 1 LẦN DUY NHẤT SAU KHI ĐĂNG NHẬP ---
    if (!isset($_SESSION['cart_synced']) && $email !== "admin@gmail.com") {
        $stmt = $conn->prepare("SELECT cart_data FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $db_cart = !empty($row['cart_data']) ? json_decode($row['cart_data'], true) : [];
            if (!is_array($db_cart)) $db_cart = [];
            $session_cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
            // Gộp giỏ hàng session (guest) vào DB cart (user)
            foreach ($session_cart as $pid => $item) {
                if (isset($db_cart[$pid])) {
                    $db_cart[$pid]['quantity'] += $item['quantity'];
                } else {
                    $db_cart[$pid] = $item;
                }
            }
            $_SESSION['cart'] = $db_cart;
            $_SESSION['cart_synced'] = true; // Đánh dấu đã đồng bộ
            // Lưu lại giỏ hàng đã gộp xuống DB
            $cart_json = json_encode($db_cart, JSON_UNESCAPED_UNICODE);
            $stmt_update = $conn->prepare("UPDATE users SET cart_data = ? WHERE email = ?");
            $stmt_update->bind_param("ss", $cart_json, $email);
            $stmt_update->execute();
            $stmt_update->close();
        }
        $stmt->close();
    }
    header('Location: ../index.php');
    exit();
}
// Bắt lấy Cookie (nếu có) hoặc giá trị vừa submit để điền lại vào form cho user thấy lỗi gõ sai
$display_email = $_POST['email'] ?? ($_COOKIE['user_email'] ?? '');
$display_password = $_POST['password'] ?? ($_COOKIE['user_password'] ?? '');
// Page setup
$page_title = $APP_NAME . " - Đăng Nhập";
$active = 'login';
include "../partials/header.php";
?>
<div class="container">
    <h2 class="section-title">Đăng Nhập Hệ Thống</h2>
    <p style="text-align: center; color: var(--muted); margin-bottom: 40px;">Vui lòng nhập email và mật khẩu để tiếp tục.</p>
    <form action="" method="POST">
        <?php 
        if(isset($_SESSION['success_msg'])){
            echo '<div class="success-alert">'.$_SESSION['success_msg'].'</div>';
            unset($_SESSION['success_msg']);
        }
        if(isset($error)){ 
            echo '<div class="error-msg">'.$error.'</div>'; 
        } 
        ?>
        <label>Email</label>
        <input type="email" name="email" placeholder="Nhập địa chỉ email..." value="<?php echo htmlspecialchars($display_email); ?>" required>
        <label>Mật khẩu</label>
        <div style="position: relative;">
            <input type="password" name="password" id="passwordField" placeholder="Nhập mật khẩu..." value="<?php echo htmlspecialchars($display_password); ?>" required style="padding-right: 40px; width: 100%; box-sizing: border-box;">
            <span id="togglePasswordIcon" style="position: absolute; right: 10px; top: 10px; cursor: pointer; font-size: 16px; user-select: none;" onclick="togglePassword()">👁️</span>
        </div>
        <!-- Nút check Ghi Nhớ Đăng Nhập -->
        <div class="checkbox-wrap">
            <input type="checkbox" name="remember" id="remember" <?php if(isset($_POST['remember']) || isset($_COOKIE['user_email'])) echo 'checked'; ?>>
            <label for="remember" style="margin: 0; font-weight: normal; cursor: pointer;">Ghi nhớ đăng nhập</label>
        </div>
        <button type="submit" class="btn-primary">Đăng Nhập</button>
        <div class="links">
            <a href="../auth/register.php">Chưa có tài khoản? Đăng Ký ngay</a>
            <br><br>
            <a href="../auth/reset-password.php">Quên mật khẩu? Reset ngay</a>
        </div>
    </form>
</div>
<?php include "../partials/footer.php"; ?>
<script>
function togglePassword() {
    var passField = document.getElementById("passwordField");
    var icon = document.getElementById("togglePasswordIcon");
    if (passField.type === "password") {
        passField.type = "text";
        icon.innerText = "🙈"; 
    } else {
        passField.type = "password";
        icon.innerText = "👁️"; 
    }
}
</script>