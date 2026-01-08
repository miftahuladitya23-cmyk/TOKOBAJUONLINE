<?php
require_once 'functions.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    $allowed_pages = ['index.php', 'login.php', 'register.php', 'detail.php'];
    $current_page = basename($_SERVER['PHP_SELF']);
    
    if (!in_array($current_page, $allowed_pages)) {
        $_SESSION['message'] = 'Silakan login terlebih dahulu';
        $_SESSION['message_type'] = 'warning';
        redirect('../auth/login.php');
    }
}
?>