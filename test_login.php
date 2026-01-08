<?php
// test_login.php - File untuk testing login
require_once 'config/database.php';

echo "<!DOCTYPE html>
<html>
<head>
    <title>Test Login System</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .test-box { background: #f8f9fa; padding: 20px; border-radius: 10px; margin: 10px 0; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .btn { padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>🧪 Test Login System</h1>";

// Test 1: Cek koneksi database
echo "<div class='test-box'>
        <h3>Test 1: Koneksi Database</h3>";
if ($conn) {
    echo "<p class='success'>✅ Koneksi database berhasil</p>";
    
    // Test 2: Cek tabel users
    $result = mysqli_query($conn, "SHOW TABLES LIKE 'users'");
    if (mysqli_num_rows($result) > 0) {
        echo "<p class='success'>✅ Tabel 'users' ditemukan</p>";
        
        // Test 3: Cek data admin
        $result = mysqli_query($conn, "SELECT * FROM users WHERE role = 'admin'");
        $admin_count = mysqli_num_rows($result);
        
        if ($admin_count > 0) {
            echo "<p class='success'>✅ Ditemukan $admin_count akun admin</p>";
            
            echo "<h3>📋 Daftar Admin:</h3>
                  <table border='1' cellpadding='10' style='border-collapse: collapse;'>
                  <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Test Password</th>
                  </tr>";
            
            while ($admin = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$admin['id']}</td>
                        <td>{$admin['username']}</td>
                        <td>{$admin['email']}</td>
                        <td>{$admin['role']}</td>
                        <td>";
                
                // Test password yang umum
                $passwords_to_test = [
                    'admin123',
                    'manager123', 
                    'owner123',
                    'password',
                    '123456'
                ];
                
                $password_verified = false;
                foreach ($passwords_to_test as $test_pass) {
                    if (password_verify($test_pass, $admin['password'])) {
                        echo "<span class='success'>✅ {$test_pass}</span>";
                        $password_verified = true;
                        break;
                    }
                }
                
                if (!$password_verified) {
                    echo "<span class='error'>❌ Password tidak cocok dengan test</span>";
                }
                
                echo "</td></tr>";
            }
            
            echo "</table>";
            
        } else {
            echo "<p class='error'>❌ Tidak ada akun admin ditemukan!</p>";
            echo "<form method='POST'>
                    <button type='submit' name='add_admin' class='btn'>Tambah Admin Default</button>
                  </form>";
            
            if (isset($_POST['add_admin'])) {
                $hashed_password = password_hash('admin123', PASSWORD_DEFAULT);
                $sql = "INSERT INTO users (username, email, password, nama_lengkap, role) 
                        VALUES ('admin', 'admin@tokobaju.com', '$hashed_password', 'Administrator', 'admin')";
                
                if (mysqli_query($conn, $sql)) {
                    echo "<p class='success'>✅ Admin berhasil ditambahkan</p>";
                    echo "<meta http-equiv='refresh' content='2'>";
                }
            }
        }
        
    } else {
        echo "<p class='error'>❌ Tabel 'users' tidak ditemukan!</p>";
    }
} else {
    echo "<p class='error'>❌ Koneksi database gagal</p>";
}

echo "</div>";

// Test 4: Test password hash
echo "<div class='test-box'>
        <h3>Test 2: Password Hash Verification</h3>";

$test_password = 'admin123';
$hash = password_hash($test_password, PASSWORD_DEFAULT);

echo "<p>Test Password: <strong>$test_password</strong></p>";
echo "<p>Hash: " . substr($hash, 0, 50) . "...</p>";
echo "<p>Verification: " . (password_verify($test_password, $hash) ? 
    '<span class="success">✅ BERHASIL</span>' : 
    '<span class="error">❌ GAGAL</span>') . "</p>";

echo "</div>";

// Test 5: Session test
echo "<div class='test-box'>
        <h3>Test 3: Session Management</h3>";

echo "<p>Session Status: " . session_status() . "</p>";
echo "<p>Session ID: " . session_id() . "</p>";
echo "<p>Session Data: ";
print_r($_SESSION);
echo "</p>";

echo "</div>";

// Test 6: Test login langsung
echo "<div class='test-box'>
        <h3>Test 4: Test Login Langsung</h3>
        <form method='POST' action='auth/login.php' target='_blank'>
            <div style='margin: 10px 0;'>
                <label>Username:</label>
                <input type='text' name='username' value='admin' required>
            </div>
            <div style='margin: 10px 0;'>
                <label>Password:</label>
                <input type='password' name='password' value='admin123' required>
            </div>
            <button type='submit' class='btn'>Test Login</button>
        </form>
      </div>";

// Link ke halaman utama
echo "<div style='margin-top: 20px;'>
        <a href='db_setup.php' class='btn'>🔧 Setup Database</a>
        <a href='auth/login.php' class='btn'>🔐 Test Login Page</a>
        <a href='index.php' class='btn'>🏠 Ke Beranda</a>
      </div>";

echo "</body></html>";
?>