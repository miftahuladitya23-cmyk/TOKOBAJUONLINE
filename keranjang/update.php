<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['quantity'])) {
    $user_id = $_SESSION['user_id'];
    
    foreach($_POST['quantity'] as $cart_id => $quantity) {
        $cart_id = (int)$cart_id;
        $quantity = (int)$quantity;
        
        if($quantity < 1) {
            // Hapus item jika quantity 0
            mysqli_query($conn, "DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id");
        } else {
            // Cek stok
            $check_query = mysqli_query($conn, 
                "SELECT p.stok FROM cart c 
                 JOIN products p ON c.product_id = p.id 
                 WHERE c.id = $cart_id AND c.user_id = $user_id");
            
            if($check = mysqli_fetch_assoc($check_query)) {
                if($quantity <= $check['stok']) {
                    mysqli_query($conn, "UPDATE cart SET quantity = $quantity WHERE id = $cart_id AND user_id = $user_id");
                }
            }
        }
    }
    
    $_SESSION['message'] = 'Keranjang berhasil diperbarui!';
    $_SESSION['message_type'] = 'success';
}

header("Location: index.php");
exit();
?>