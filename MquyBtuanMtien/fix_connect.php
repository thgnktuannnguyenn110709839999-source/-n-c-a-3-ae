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
    'cart/cart.php' => 1,
    'cart/add_to_cart.php' => 1,
    'cart/remove_cart.php' => 1
];

foreach ($files as $file => $depth) {
    if (!file_exists($file)) continue;
    $content = file_get_contents($file);
    
    $prefix = str_repeat('../', $depth);
    $correct_include = 'include "' . $prefix . 'config/connect.php";';
    
    // Replace any variant of include "...connect.php" or require "...connect.php"
    $content = preg_replace('/(include|require)\s*\(?["\']([^"\']*?)connect\.php["\']\)?\s*;/i', $correct_include, $content);
    
    file_put_contents($file, $content);
}

echo "Fixed connect.php paths.";
