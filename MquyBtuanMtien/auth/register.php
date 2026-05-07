<?php 
session_start();
include "../config/connect.php";
require_once "../config/app.php";
// Xử lý khi Submit form Đăng Ký
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    // Kiểm tra tính hợp lệ
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "Vui lòng điền toàn bộ thông tin!";
    } elseif ($password !== $confirm_password) {
        $error = "Mật khẩu xác nhận không trùng khớp!";
    } else {
        // --- Lưu vào CSDL ---
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $hashed_password);
        if ($stmt->execute()) {
            // Tạm thời mô phỏng đăng ký thành công bằng cách tạo Session thông báo:
            $_SESSION['success_msg'] = "Đăng ký thành công! Mời bạn đăng nhập.";
            header("Location: login.php");
            exit();
        } else {
            $error = "Email đã tồn tại, vui lòng chọn email khác!";
        }
        if (isset($stmt)) $stmt->close();
    }
}
// Nếu đã đăng nhập thì không vào được form đăng ký nữa
if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit();
}
// Page setup
$page_title = $APP_NAME . " - Đăng Ký";
$active = 'register';
include "../partials/header.php";
?>
<div class="container">
    <h2 class="section-title">Đăng Ký Tài Khoản</h2>
    <p style="text-align: center; color: var(--muted); margin-bottom: 40px;">Vui lòng điền thông tin bên dưới để tạo tài khoản mới.</p>
    <form action="" method="POST">
        <?php if(isset($error)){ echo '<div class="error-msg">'.$error.'</div>'; } ?>
        <label>Họ tên</label>
        <input type="text" name="name" placeholder="Nhập họ và tên..." value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
        <label>Email</label>
        <input type="email" name="email" placeholder="Nhập địa chỉ email..." value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
        <label>Mật khẩu</label>
        <div style="position: relative;">
            <input type="password" name="password" id="regPassword" placeholder="Nhập mật khẩu..." required style="padding-right: 40px; width: 100%; box-sizing: border-box;">
            <span id="toggleRegPassword" style="position: absolute; right: 10px; top: 10px; cursor: pointer; font-size: 16px; user-select: none;" onclick="togglePass('regPassword', 'toggleRegPassword')">👁️</span>
        </div>
        <label>Xác nhận mật khẩu</label>
        <div style="position: relative;">
            <input type="password" name="confirm_password" id="regConfirmPassword" placeholder="Nhập lại mật khẩu..." required style="padding-right: 40px; width: 100%; box-sizing: border-box;">
            <span id="toggleRegConfirm" style="position: absolute; right: 10px; top: 10px; cursor: pointer; font-size: 16px; user-select: none;" onclick="togglePass('regConfirmPassword', 'toggleRegConfirm')">👁️</span>
        </div>
        <button type="submit" class="btn-primary">Đăng Ký</button>
        <div class="links">
            <a href="../auth/login.php">Đã có tài khoản? Đăng Nhập ngay</a> | 
            <a href="../auth/reset-password.php">Reset Mật Khẩu</a>
        </div>
    </form>
</div>
<?php include "../partials/footer.php"; ?>
<script>
function togglePass(inputId, iconId) {
    var passField = document.getElementById(inputId);
    var icon = document.getElementById(iconId);
    if (passField.type === "password") {
        passField.type = "text";
        icon.innerText = "🙈"; 
    } else {
        passField.type = "password";
        icon.innerText = "👁️"; 
    }
}
</script>
