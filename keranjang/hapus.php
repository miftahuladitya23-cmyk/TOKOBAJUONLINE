<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

if(isset($_GET['id'])) {
    $cart_id = sanitize($_GET['id']);
    $user_id = $_SESSION['user_id'];
    
    mysqli_query($conn, "DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id");
    
    $_SESSION['message'] = 'Produk berhasil dihapus dari keranjang!';
    $_SESSION['message_type'] = 'success';
}

header("Location: index.php");
exit();
?>