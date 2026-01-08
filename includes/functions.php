<?php
// Fungsi untuk menampilkan pesan
function display_message() {
    if (isset($_SESSION['message'])) {
        $type = $_SESSION['message_type'] ?? 'info';
        $message = $_SESSION['message'];
        
        echo '<div class="alert alert-' . $type . '">' . $message . '</div>';
        
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
    }
}

// Fungsi untuk redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Fungsi untuk format rupiah
function format_rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Fungsi untuk cek login
function check_login() {
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['message'] = 'Silakan login terlebih dahulu';
        $_SESSION['message_type'] = 'warning';
        redirect('../auth/login.php');
    }
}

// Fungsi untuk cek admin
function check_admin() {
    if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
        $_SESSION['message'] = 'Akses ditolak. Halaman untuk admin saja.';
        $_SESSION['message_type'] = 'danger';
        redirect('../index.php');
    }
}

// Fungsi untuk generate kode pesanan
function generate_order_code() {
    return 'ORD' . date('Ymd') . strtoupper(substr(uniqid(), -6));
}
?>