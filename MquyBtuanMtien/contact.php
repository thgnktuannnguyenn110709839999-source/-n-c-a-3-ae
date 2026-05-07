<?php 
session_start();
include "config/connect.php";
require_once "config/app.php";

// Page setup
$page_title = $APP_NAME . " - Liên Hệ";
$active = 'contact';
include "partials/header.php";
?>
<div class="container">
    <h2 class="section-title">Liên Hệ Với Chúng Tôi</h2>
    <p style="text-align: center; color: var(--muted); margin-bottom: 40px;">Vui lòng điền thông tin vào form bên dưới, chúng tôi sẽ phản hồi trong thời gian sớm nhất.</p>
    <form action="" method="POST">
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
        <label>Họ tên</label>
        <input type="text" name="name" placeholder="Nhập họ và tên..." required>
        <label>Email</label>
        <input type="email" name="email" placeholder="Nhập địa chỉ email..." required>
        <label>Chủ đề</label>
        <input type="text" name="subject" placeholder="Nhập chủ đề liên hệ..." required>
        <label>Nội dung</label>
        <textarea name="message" placeholder="Nhập nội dung tin nhắn..." required></textarea>
        <button type="submit" class="btn-primary">Gửi Tin Nhắn</button>
    </form>
</div>
<?php include "partials/footer.php"; ?>