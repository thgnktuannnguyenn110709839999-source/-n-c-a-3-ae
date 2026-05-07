<?php
session_start();

require_once __DIR__ . '/../../config/connect.php';
require_once __DIR__ . '/../../config/app.php';

// Only allow from localhost for safety (XAMPP local dev)
$remote = $_SERVER['REMOTE_ADDR'] ?? '';
$is_local = in_array($remote, ['127.0.0.1', '::1'], true) || str_starts_with($remote, '192.168.') || str_starts_with($remote, '10.') || str_starts_with($remote, '172.16.') || str_starts_with($remote, '172.17.') || str_starts_with($remote, '172.18.') || str_starts_with($remote, '172.19.') || str_starts_with($remote, '172.2') || str_starts_with($remote, '172.3');
// In local XAMPP environments, IP may be LAN address; keep a soft check but do not block hard.
if (!$is_local) {
    http_response_code(403);
    header('Content-Type: text/html; charset=utf-8');
    echo "<h2>Forbidden</h2><p>REMOTE_ADDR: <code>" . h($remote) . "</code></p>";
    exit();
}

// Configure admin credentials here
$admin_email = 'thientai2k9@gmail.com';
$admin_username = 'admin';
$admin_name = 'Admin';
$admin_password_plain = 'taicaclon';

// Create admin if not exists
$stmt = $conn->prepare("SELECT id, email, username, role FROM users WHERE username = ? LIMIT 1");
$stmt->bind_param("s", $admin_username);
$stmt->execute();
$res = $stmt->get_result();
$existing = $res ? $res->fetch_assoc() : null;
$stmt->close();

header('Content-Type: text/html; charset=utf-8');

echo "<h2>Tạo tài khoản Admin</h2>";
echo "<p style='color:#64748b;'>REMOTE_ADDR: <code>" . h($remote) . "</code></p>";

if ($existing) {
    // If exists (by email OR username), update it to admin with the configured credentials
    $hash = password_hash($admin_password_plain, PASSWORD_DEFAULT);
    $role = 'admin';
    $id = (int)($existing['id'] ?? 0);

    // Prevent email collision with another account (different id)
    $stmt_email = $conn->prepare("SELECT id FROM users WHERE email = ? AND id <> ? LIMIT 1");
    $stmt_email->bind_param("si", $admin_email, $id);
    $stmt_email->execute();
    $res_email = $stmt_email->get_result();
    $email_taken = $res_email && $res_email->fetch_assoc();
    $stmt_email->close();

    if ($email_taken) {
        echo "<p style='color:#b91c1c;'><b>Lỗi:</b> Email <code>" . h($admin_email) . "</code> đang thuộc về tài khoản khác. Hãy đổi <code>\$admin_email</code> rồi reload.</p>";
        echo "<pre>Account đang trùng: id=" . h($email_taken['id'] ?? '') . "</pre>";
        exit();
    }

    $stmt_up = $conn->prepare("UPDATE users SET name=?, username=?, email=?, password=?, role=? WHERE id=?");
    $stmt_up->bind_param("sssssi", $admin_name, $admin_username, $admin_email, $hash, $role, $id);
    $ok = $stmt_up->execute();
    $err = $stmt_up->error;
    $stmt_up->close();

    if (!$ok) {
        echo "<p style='color:#b91c1c;'><b>Lỗi cập nhật admin</b>: " . h($err) . "</p>";
        exit();
    }

    echo "<p style='color:#065f46;'><b>Đã cập nhật tài khoản admin!</b></p>";
    echo "<pre>Email: " . h($admin_email) . "\nPassword: " . h($admin_password_plain) . "\nRole: admin</pre>";
    echo "<p>Đăng nhập tại: <a href='" . h(url_path('auth/login.php')) . "'>" . h(url_path('auth/login.php')) . "</a></p>";
    echo "<p><b>Lưu ý:</b> Sau khi xong, bạn nên xoá file <code>admin/account/create_admin.php</code>.</p>";
    exit();
}

$hash = password_hash($admin_password_plain, PASSWORD_DEFAULT);
$role = 'admin';

$stmt2 = $conn->prepare("INSERT INTO users (name, username, email, password, role) VALUES (?, ?, ?, ?, ?)");
$stmt2->bind_param("sssss", $admin_name, $admin_username, $admin_email, $hash, $role);
$ok = $stmt2->execute();
$err = $stmt2->error;
$stmt2->close();

if (!$ok) {
    echo "<p style='color:#b91c1c;'><b>Lỗi tạo admin</b>: " . h($err) . "</p>";
    exit();
}

echo "<p style='color:#065f46;'><b>Tạo admin thành công!</b></p>";
echo "<pre>Email: " . h($admin_email) . "\nPassword: " . h($admin_password_plain) . "\nRole: admin</pre>";
echo "<p>Đăng nhập tại: <a href='" . h(url_path('auth/login.php')) . "'>" . h(url_path('auth/login.php')) . "</a></p>";
echo "<p><b>Lưu ý:</b> Sau khi tạo xong, bạn nên xoá file <code>create_admin.php</code> để tránh người khác tạo lại.</p>";

