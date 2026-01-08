<?php
// auth/test_login.php - File untuk test login langsung
require_once '../config/database.php';

echo "<!DOCTYPE html>
<html>
<head>
    <title>Test Login</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .form-group { margin: 10px 0; }
        input { padding: 10px; width: 300px; }
        button { padding: 10px 20px; background: #4CAF50; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h2>🧪 Test Login Langsung</h2>";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    echo "<h3>Testing Login for: $username</h3>";
    
    // Query user
    $sql = "SELECT * FROM users WHERE username = '$username' OR email = '$username' LIMIT 1";
    $result = mysqli_query($conn, $sql);
    
    if ($result && mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        echo "<p>User found: {$user['username']}</p>";
        echo "<p>Stored hash: " . substr($user['password'], 0, 30) . "...</p>";
        
        // Test password verification
        if (password_verify($password, $user['password'])) {
            echo "<p class='success'>✅ Password '$password' VERIFIED!</p>";
            
            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['role'] = $user['role'];
            
            echo "<p class='success'>✅ Session SET!</p>";
            echo "<p>Role: {$user['role']}</p>";
            
            // Redirect based on role
            if ($user['role'] == 'admin') {
                echo "<p>Redirecting to admin panel...</p>";
                echo "<script>setTimeout(function() { window.location.href = '../admin/index.php'; }, 2000);</script>";
            } else {
                echo "<p>Redirecting to homepage...</p>";
                echo "<script>setTimeout(function() { window.location.href = '../index.php'; }, 2000);</script>";
            }
            
        } else {
            echo "<p class='error'>❌ Password verification FAILED!</p>";
            
            // Test with common passwords
            echo "<h4>Testing common passwords:</h4>";
            $common_passwords = ['admin123', 'password', '123456', 'manager123', 'owner123'];
            foreach ($common_passwords as $common) {
                if (password_verify($common, $user['password'])) {
                    echo "<p class='success'>✅ Works with: $common</p>";
                    break;
                }
            }
        }
    } else {
        echo "<p class='error'>❌ User not found!</p>";
    }
}

// Test form
echo "<form method='POST'>
        <div class='form-group'>
            <label>Username:</label><br>
            <input type='text' name='username' value='admin'>
        </div>
        <div class='form-group'>
            <label>Password:</label><br>
            <input type='password' name='password' value='admin123'>
        </div>
        <button type='submit'>Test Login</button>
      </form>";

echo "<hr>";
echo "<h3>Test dengan akun lain:</h3>";
echo "<form method='POST' style='display:inline;'>
        <input type='hidden' name='username' value='manager'>
        <input type='hidden' name='password' value='manager123'>
        <button type='submit'>Test: manager/manager123</button>
      </form>";

echo "<form method='POST' style='display:inline; margin-left:10px;'>
        <input type='hidden' name='username' value='owner'>
        <input type='hidden' name='password' value='owner123'>
        <button type='submit'>Test: owner/owner123</button>
      </form>";

echo "<hr>";
echo "<a href='login.php'>Back to Login Page</a> | ";
echo "<a href='../fix_admin.php'>Fix Admin Problems</a>";

echo "</body></html>";
?>