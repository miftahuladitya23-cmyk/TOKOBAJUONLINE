<?php
// fix_admin.php - File untuk memperbaiki masalah admin
require_once 'config/database.php';

echo "<!DOCTYPE html>
<html>
<head>
    <title>Fix Admin Login</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .test-box { background: #f0f0f0; padding: 15px; margin: 10px 0; border-radius: 5px; }
        table { border-collapse: collapse; width: 100%; margin: 10px 0; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #4CAF50; color: white; }
    </style>
</head>
<body>
    <h1>🔧 Fix Admin Login Problem</h1>";

// Test 1: Cek koneksi
echo "<div class='test-box'><h3>Test 1: Database Connection</h3>";
if ($conn) {
    echo "<p class='success'>✅ Database connected</p>";
} else {
    echo "<p class='error'>❌ Database connection failed</p>";
}
echo "</div>";

// Test 2: Cek tabel users
echo "<div class='test-box'><h3>Test 2: Check Users Table</h3>";
$result = mysqli_query($conn, "SHOW TABLES LIKE 'users'");
if (mysqli_num_rows($result) > 0) {
    echo "<p class='success'>✅ Table 'users' exists</p>";
    
    // Tampilkan semua admin
    $admins = mysqli_query($conn, "SELECT * FROM users WHERE role = 'admin'");
    echo "<h4>Admin Accounts in Database:</h4>";
    echo "<table>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Password Hash</th>
                <th>Role</th>
                <th>Action</th>
            </tr>";
    
    while($admin = mysqli_fetch_assoc($admins)) {
        echo "<tr>
                <td>{$admin['id']}</td>
                <td>{$admin['username']}</td>
                <td style='font-size: 12px;'>" . substr($admin['password'], 0, 30) . "...</td>
                <td>{$admin['role']}</td>
                <td>
                    <form method='POST' style='display:inline;'>
                        <input type='hidden' name='user_id' value='{$admin['id']}'>
                        <button type='submit' name='test_password' value='admin123'>Test: admin123</button>
                        <button type='submit' name='test_password' value='password'>Test: password</button>
                    </form>
                </td>
              </tr>";
        
        // Test password jika diklik
        if (isset($_POST['test_password']) && $_POST['user_id'] == $admin['id']) {
            $test_pass = $_POST['test_password'];
            $result = password_verify($test_pass, $admin['password']);
            echo "<tr><td colspan='5'>";
            if ($result) {
                echo "<p class='success'>✅ Password '$test_pass' VERIFIED for {$admin['username']}</p>";
            } else {
                echo "<p class='error'>❌ Password '$test_pass' NOT verified for {$admin['username']}</p>";
            }
            echo "</td></tr>";
        }
    }
    echo "</table>";
} else {
    echo "<p class='error'>❌ Table 'users' not found!</p>";
}
echo "</div>";

// Test 3: Fix admin passwords
echo "<div class='test-box'><h3>Test 3: Fix Admin Passwords</h3>";

// Array admin yang seharusnya ada
$expected_admins = [
    ['username' => 'admin', 'password' => 'admin123', 'email' => 'admin@tokobaju.com', 'name' => 'Super Admin'],
    ['username' => 'manager', 'password' => 'manager123', 'email' => 'manager@tokobaju.com', 'name' => 'Store Manager'],
    ['username' => 'owner', 'password' => 'owner123', 'email' => 'owner@tokobaju.com', 'name' => 'Business Owner']
];

echo "<form method='POST'>
        <p>Klik tombol untuk memperbaiki password admin:</p>
        <button type='submit' name='fix_admin' class='btn'>Fix All Admin Passwords</button>
      </form>";

if (isset($_POST['fix_admin'])) {
    foreach ($expected_admins as $admin) {
        // Hapus user lama jika ada
        mysqli_query($conn, "DELETE FROM users WHERE username = '{$admin['username']}'");
        
        // Hash password dengan benar
        $hashed_password = password_hash($admin['password'], PASSWORD_DEFAULT);
        
        // Insert admin baru
        $sql = "INSERT INTO users (username, email, password, nama_lengkap, role) 
                VALUES (
                    '{$admin['username']}',
                    '{$admin['email']}',
                    '$hashed_password',
                    '{$admin['name']}',
                    'admin'
                )";
        
        if (mysqli_query($conn, $sql)) {
            echo "<p class='success'>✅ Admin '{$admin['username']}' berhasil di-fix</p>";
            echo "<p>Password: <strong>{$admin['password']}</strong></p>";
        } else {
            echo "<p class='error'>❌ Gagal fix admin '{$admin['username']}': " . mysqli_error($conn) . "</p>";
        }
    }
    
    echo "<meta http-equiv='refresh' content='2'>";
}

echo "</div>";

// Test 4: Test login langsung
echo "<div class='test-box'><h3>Test 4: Direct Login Test</h3>";

echo "<form method='POST' action='auth/test_login.php'>
        <input type='hidden' name='username' value='admin'>
        <input type='hidden' name='password' value='admin123'>
        <button type='submit'>Test Login dengan admin/admin123</button>
      </form>";

echo "</div>";

// Link ke halaman lain
echo "<div style='margin-top: 20px;'>
        <a href='auth/login.php' style='padding: 10px 20px; background: #4CAF50; color: white; text-decoration: none;'>🔐 Test Login Page</a>
        <a href='test_login.php' style='padding: 10px 20px; background: #2196F3; color: white; text-decoration: none; margin-left: 10px;'>🧪 Advanced Test</a>
        <a href='index.php' style='padding: 10px 20px; background: #FF9800; color: white; text-decoration: none; margin-left: 10px;'>🏠 Home</a>
      </div>";

echo "</body></html>";
?>