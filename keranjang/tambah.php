<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id'])) {
    $_SESSION['message'] = 'Silakan login terlebih dahulu';
    $_SESSION['message_type'] = 'warning';
    header("Location: ../auth/login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $product_id = sanitize($_POST['product_id']);
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    
    // Cek stok produk
    $product_query = mysqli_query($conn, "SELECT stok FROM products WHERE id = $product_id");
    $product = mysqli_fetch_assoc($product_query);
    
    if($product['stok'] < $quantity) {
        $_SESSION['message'] = 'Stok tidak mencukupi!';
        $_SESSION['message_type'] = 'danger';
        header("Location: ../produk/detail.php?id=$product_id");
        exit();
    }
    
    // Cek apakah produk sudah ada di keranjang
    $check_query = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = $user_id AND product_id = $product_id");
    
    if(mysqli_num_rows($check_query) > 0) {
        // Update quantity
        $cart_item = mysqli_fetch_assoc($check_query);
        $new_quantity = $cart_item['quantity'] + $quantity;
        
        if($new_quantity > $product['stok']) {
            $_SESSION['message'] = 'Stok tidak mencukupi!';
            $_SESSION['message_type'] = 'danger';
            header("Location: ../produk/detail.php?id=$product_id");
            exit();
        }
        
        mysqli_query($conn, "UPDATE cart SET quantity = $new_quantity WHERE id = {$cart_item['id']}");
    } else {
        // Tambah baru
        mysqli_query($conn, "INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, $quantity)");
    }
    
    $_SESSION['message'] = 'Produk berhasil ditambahkan ke keranjang!';
    $_SESSION['message_type'] = 'success';
}

header("Location: " . ($_SERVER['HTTP_REFERER'] ?? '../index.php'));
exit();
?>