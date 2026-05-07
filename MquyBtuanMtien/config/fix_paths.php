<?php
$files = [
    'index.php' => 0,
    'contact.php' => 0,
    'admin/dashboard.php' => 1,
    'admin/products/create.php' => 2,
    'admin/products/edit.php' => 2,
    'admin/products/index.php' => 2,
    'admin/products/update.php' => 2,
    'admin/products/delete.php' => 2,
    'auth/login.php' => 1,
    'auth/register.php' => 1,
    'auth/reset-password.php' => 1,
    'cart/cart.php' => 1
];

foreach ($files as $file => $depth) {
    if (!file_exists($file)) continue;
    $content = file_get_contents($file);
    
    $prefix = str_repeat('../', $depth);
    
    // Fix connect.php include
    $content = preg_replace('/include\s+["\'](\.\.\/)*connect\.php["\'];/', 'include "' . $prefix . 'connect.php";', $content);
    
    // Fix stylesheet
    $content = preg_replace('/href="(\.\.\/)*assets\/css\/style\.css"/', 'href="' . $prefix . 'assets/css/style.css"', $content);
    
    // Fix logo image
    $content = preg_replace('/src="(\.\.\/)*(uploads|assets\/img)\/logo\.png"/', 'src="' . $prefix . 'assets/img/logo.png"', $content);
    
    // Loại bỏ ký tự > thừa do lỗi của script fix_paths trước đó
    $content = str_replace(';">>', ';">', $content);
    
    // Fix header logo link to index.php
    $content = preg_replace('/<a href="(\.\.\/)*index\.php"([^>]*>)\s*<img src=".*?(uploads|assets\/img)\/logo\.png"/s', '<a href="' . $prefix . 'index.php"$2
            <img src="' . $prefix . 'assets/img/logo.png"', $content);

    // Fix add to cart action
    if ($depth == 0) {
        $content = str_replace('action="add_to_cart.php"', 'action="cart/add_to_cart.php"', $content);
    } elseif ($depth == 1 && strpos($file, 'cart/') !== 0) {
        $content = str_replace('action="add_to_cart.php"', 'action="../cart/add_to_cart.php"', $content);
    }

    // Fix href links
    $content = preg_replace('/href="(\.\.\/)*index\.php"/', 'href="' . $prefix . 'index.php"', $content);
    $content = preg_replace('/href="(\.\.\/)*dashboard\.php"/', 'href="' . $prefix . 'admin/dashboard.php"', $content);
    $content = preg_replace('/href="(\.\.\/)*logout\.php"/', 'href="' . $prefix . 'auth/logout.php"', $content);
    $content = preg_replace('/href="(\.\.\/)*login\.php"/', 'href="' . $prefix . 'auth/login.php"', $content);
    $content = preg_replace('/href="(\.\.\/)*register\.php"/', 'href="' . $prefix . 'auth/register.php"', $content);
    $content = preg_replace('/href="(\.\.\/)*reset-password\.php"/', 'href="' . $prefix . 'auth/reset-password.php"', $content);
    $content = preg_replace('/href="(\.\.\/)*cart\.php"/', 'href="' . $prefix . 'cart/cart.php"', $content);
    $content = preg_replace('/href="(\.\.\/)*about\.php"/', 'href="' . $prefix . 'about.php"', $content);
    $content = preg_replace('/href="(\.\.\/)*contact\.php"/', 'href="' . $prefix . 'contact.php"', $content);
    
    file_put_contents($file, $content);
}

echo "All paths updated successfully.";
