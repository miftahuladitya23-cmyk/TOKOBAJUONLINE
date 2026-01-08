<?php
// config/database.php - Koneksi database yang benar

// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Konfigurasi database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'toko_baju');

// Buat koneksi
try {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Cek koneksi
    if (!$conn) {
        // Jika database belum ada, buat otomatis
        $conn_temp = mysqli_connect(DB_HOST, DB_USER, DB_PASS);
        if ($conn_temp) {
            mysqli_query($conn_temp, "CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
            mysqli_select_db($conn_temp, DB_NAME);
            
            // Buat tabel users jika belum ada
            $sql = "CREATE TABLE IF NOT EXISTS users (
                id INT PRIMARY KEY AUTO_INCREMENT,
                username VARCHAR(50) UNIQUE NOT NULL,
                email VARCHAR(100) UNIQUE NOT NULL,
                password VARCHAR(255) NOT NULL,
                nama_lengkap VARCHAR(100) NOT NULL,
                alamat TEXT,
                no_hp VARCHAR(20),
                role ENUM('admin', 'pelanggan') DEFAULT 'pelanggan',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )";
            mysqli_query($conn_temp, $sql);
            
            // Tambah admin default
            $check_admin = mysqli_query($conn_temp, "SELECT * FROM users WHERE username = 'admin'");
            if (mysqli_num_rows($check_admin) == 0) {
                $hashed_password = password_hash('admin123', PASSWORD_DEFAULT);
                mysqli_query($conn_temp, "INSERT INTO users (username, email, password, nama_lengkap, role) 
                    VALUES ('admin', 'admin@tokobaju.com', '$hashed_password', 'Administrator', 'admin')");
            }
            
            mysqli_close($conn_temp);
            
            // Coba koneksi lagi
            $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            
            if (!$conn) {
                throw new Exception("Gagal membuat koneksi database setelah setup otomatis");
            }
        } else {
            throw new Exception("Tidak dapat terhubung ke MySQL server");
        }
    }
    
    // Set charset
    mysqli_set_charset($conn, "utf8mb4");
    
} catch (Exception $e) {
    die("Error database: " . $e->getMessage());
}

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Fungsi helper
function sanitize($data) {
    global $conn;
    return mysqli_real_escape_string($conn, trim(htmlspecialchars($data)));
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

function is_admin() {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
}

function require_login() {
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['error'] = "Silakan login terlebih dahulu";
        redirect("auth/login.php");
    }
}

function require_admin() {
    require_login();
    if (!is_admin()) {
        $_SESSION['error'] = "Akses ditolak. Hanya untuk admin.";
        redirect("index.php");
    }
}
?>