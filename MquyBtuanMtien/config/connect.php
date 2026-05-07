<?php
$conn = mysqli_connect(
    "127.0.0.1",
    "root",
    "",
    "taicaclon",
    3307
);

if (!$conn) {
    die("Kết nối database thất bại: " . mysqli_connect_error());
}

// Tạo bảng users nếu chưa có
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    cart_data TEXT NULL,
    role ENUM('admin','customer') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $sql_users);

// Tạo bảng products nếu chưa có
$sql_products = "CREATE TABLE IF NOT EXISTS products (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category_id INT(11) NULL,
    brand VARCHAR(100) NULL,
    price INT(11) NOT NULL,
    stock INT(11) NOT NULL DEFAULT 0,
    description TEXT NULL,
    image VARCHAR(255) NULL,
    status ENUM('hidden','visible') NOT NULL DEFAULT 'visible',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $sql_products);

// Tạo bảng categories nếu chưa có
$sql_categories = "CREATE TABLE IF NOT EXISTS categories (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $sql_categories);

// Seed categories cơ bản (đồ công nghệ)
$seed_categories = ['Laptop', 'PC - Linh kiện', 'Màn hình', 'Bàn phím - Chuột', 'Tai nghe - Loa', 'Thiết bị mạng', 'Phụ kiện'];
foreach ($seed_categories as $cat_name) {
    $stmt_seed = mysqli_prepare($conn, "INSERT IGNORE INTO categories (name) VALUES (?)");
    if ($stmt_seed) {
        mysqli_stmt_bind_param($stmt_seed, "s", $cat_name);
        mysqli_stmt_execute($stmt_seed);
        mysqli_stmt_close($stmt_seed);
    }
}

// Cập nhật cấu trúc bảng users (thêm cột name nếu thiếu)
$res_users = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE 'name'");
if ($res_users && mysqli_num_rows($res_users) == 0) {
    mysqli_query($conn, "ALTER TABLE users ADD COLUMN name VARCHAR(100) NOT NULL AFTER id");
}

// Cập nhật cấu trúc bảng users (thêm cột username nếu thiếu)
$res_username = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE 'username'");
if ($res_username && mysqli_num_rows($res_username) == 0) {
    mysqli_query($conn, "ALTER TABLE users ADD COLUMN username VARCHAR(50) NOT NULL AFTER name");
}

// Cập nhật cấu trúc bảng users (thêm cột cart_data nếu thiếu)
$res_cart = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE 'cart_data'");
if ($res_cart && mysqli_num_rows($res_cart) == 0) {
    mysqli_query($conn, "ALTER TABLE users ADD COLUMN cart_data TEXT NULL AFTER password");
}

// Cập nhật cấu trúc bảng users (thêm cột role nếu thiếu)
$res_role = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE 'role'");
if ($res_role && mysqli_num_rows($res_role) == 0) {
    mysqli_query($conn, "ALTER TABLE users ADD COLUMN role ENUM('admin','customer') NOT NULL DEFAULT 'customer' AFTER cart_data");
}

// Đảm bảo unique index cho username/email (nếu thiếu)
$idx_username = mysqli_query($conn, "SHOW INDEX FROM users WHERE Key_name = 'username'");
if ($idx_username && mysqli_num_rows($idx_username) == 0) {
    mysqli_query($conn, "ALTER TABLE users ADD UNIQUE KEY username (username)");
}
$idx_email = mysqli_query($conn, "SHOW INDEX FROM users WHERE Key_name = 'email'");
if ($idx_email && mysqli_num_rows($idx_email) == 0) {
    mysqli_query($conn, "ALTER TABLE users ADD UNIQUE KEY email (email)");
}

// Seed admin account (created once if missing)
$admin_email = 'admin@techstore.local';
$res_admin = mysqli_query($conn, "SELECT id FROM users WHERE email = '" . mysqli_real_escape_string($conn, $admin_email) . "' LIMIT 1");
if ($res_admin && mysqli_num_rows($res_admin) === 0) {
    $admin_name = 'Admin';
    $admin_username = 'admin';
    $admin_password_hash = password_hash('Admin@123', PASSWORD_DEFAULT);
    $admin_role = 'admin';
    $stmt_admin = mysqli_prepare($conn, "INSERT INTO users (name, username, email, password, role) VALUES (?, ?, ?, ?, ?)");
    if ($stmt_admin) {
        mysqli_stmt_bind_param($stmt_admin, "sssss", $admin_name, $admin_username, $admin_email, $admin_password_hash, $admin_role);
        mysqli_stmt_execute($stmt_admin);
        mysqli_stmt_close($stmt_admin);
    }
}


// Cập nhật cấu trúc bảng products (thêm cột description, image nếu thiếu)
$res_cat = mysqli_query($conn, "SHOW COLUMNS FROM products LIKE 'category_id'");
if ($res_cat && mysqli_num_rows($res_cat) == 0) {
    mysqli_query($conn, "ALTER TABLE products ADD COLUMN category_id INT(11) NULL AFTER name");
}

$res_brand = mysqli_query($conn, "SHOW COLUMNS FROM products LIKE 'brand'");
if ($res_brand && mysqli_num_rows($res_brand) == 0) {
    mysqli_query($conn, "ALTER TABLE products ADD COLUMN brand VARCHAR(100) NULL AFTER category_id");
}

$res_desc = mysqli_query($conn, "SHOW COLUMNS FROM products LIKE 'description'");
if ($res_desc && mysqli_num_rows($res_desc) == 0) {
    mysqli_query($conn, "ALTER TABLE products ADD COLUMN description TEXT NULL AFTER price");
}

$res_img = mysqli_query($conn, "SHOW COLUMNS FROM products LIKE 'image'");
if ($res_img && mysqli_num_rows($res_img) == 0) {
    mysqli_query($conn, "ALTER TABLE products ADD COLUMN image VARCHAR(255) NULL AFTER description");
}

$res_stock = mysqli_query($conn, "SHOW COLUMNS FROM products LIKE 'stock'");
if ($res_stock && mysqli_num_rows($res_stock) == 0) {
    mysqli_query($conn, "ALTER TABLE products ADD COLUMN stock INT(11) NOT NULL DEFAULT 0 AFTER price");
}

$res_status = mysqli_query($conn, "SHOW COLUMNS FROM products LIKE 'status'");
if ($res_status && mysqli_num_rows($res_status) == 0) {
    mysqli_query($conn, "ALTER TABLE products ADD COLUMN status ENUM('hidden','visible') NOT NULL DEFAULT 'visible' AFTER image");
}
?>