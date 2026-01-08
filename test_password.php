<?php
// test_password.php
require_once 'config/database.php';

echo "<h2>Testing Password System</h2>";

// Test password hash
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);
echo "Password: $password<br>";
echo "Hash: $hash<br>";
echo "Verify test: " . (password_verify($password, $hash) ? '✅ OK' : '❌ FAIL') . "<br>";

echo "<hr>";

// Check admin in database
$result = mysqli_query($conn, "SELECT * FROM users WHERE username = 'admin'");
if ($row = mysqli_fetch_assoc($result)) {
    echo "Admin found in database:<br>";
    echo "Username: " . $row['username'] . "<br>";
    echo "Stored hash: " . $row['password'] . "<br>";
    echo "Hash length: " . strlen($row['password']) . "<br>";
    
    // Test verification
    if (password_verify('admin123', $row['password'])) {
        echo "✅ Password 'admin123' VERIFIED!";
    } else {
        echo "❌ Password verification FAILED!<br>";
        
        // Fix admin password
        $new_hash = password_hash('admin123', PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE users SET password = '$new_hash' WHERE username = 'admin'");
        echo "Admin password updated! Try login again.";
    }
} else {
    echo "Admin not found in database!";
}

echo "<hr>";
echo "<a href='auth/login.php'>Test Login</a>";
?>