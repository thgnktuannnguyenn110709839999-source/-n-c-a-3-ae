<?php
require_once __DIR__ . '/app.php';

function require_login() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['user'])) {
        header("Location: " . url_path("auth/login.php"));
        exit();
    }
}

function require_admin() {
    require_login();
    if (($_SESSION['role'] ?? '') !== 'admin') {
        http_response_code(403);
        echo "<div style='max-width:900px;margin:40px auto;font-family:system-ui;padding:20px;border:1px solid #e2e8f0;border-radius:12px;'>
                <h2>Không có quyền truy cập</h2>
                <p>Tài khoản của bạn không có quyền quản trị.</p>
                <p><a href='" . h(url_path("index.php")) . "'>Về trang chủ</a></p>
              </div>";
        exit();
    }
}

