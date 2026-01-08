<?php
// debug.php
echo "<h1>Debug Database Connection</h1>";

// Cek PHP version
echo "PHP Version: " . phpversion() . "<br>";

// Cek mysqli extension
echo "MySQLi Enabled: " . (extension_loaded('mysqli') ? 'Yes' : 'No') . "<br>";

// Test connection
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'toko_baju';

$conn = @mysqli_connect($host, $user, $pass);

if ($conn) {
    echo "Connected to MySQL server successfully!<br>";
    
    // Select database
    if (mysqli_select_db($conn, $dbname)) {
        echo "Database '$dbname' selected successfully!<br>";
        
        // Check tables
        $tables = ['users', 'products', 'cart', 'orders', 'order_items'];
        foreach ($tables as $table) {
            $result = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
            echo "Table '$table' exists: " . (mysqli_num_rows($result) > 0 ? 'Yes' : 'No') . "<br>";
        }
        
        // Check admin user
        $result = mysqli_query($conn, "SELECT * FROM users WHERE username = 'admin'");
        if ($row = mysqli_fetch_assoc($result)) {
            echo "Admin user found!<br>";
            echo "Admin password hash: " . substr($row['password'], 0, 30) . "...<br>";
            
            // Test password
            $test_password = 'admin123';
            if (password_verify($test_password, $row['password'])) {
                echo "✅ Password 'admin123' VERIFIED!<br>";
            } else {
                echo "❌ Password 'admin123' NOT verified!<br>";
                
                // Let's update admin password
                $new_hash = password_hash('admin123', PASSWORD_DEFAULT);
                mysqli_query($conn, "UPDATE users SET password = '$new_hash' WHERE username = 'admin'");
                echo "Admin password updated! Try login again.<br>";
            }
        } else {
            echo "Admin user not found!<br>";
        }
        
    } else {
        echo "Database '$dbname' not found!<br>";
        
        // Create database
        if (mysqli_query($conn, "CREATE DATABASE $dbname")) {
            echo "Database created! Please run setup again.<br>";
        }
    }
    
    mysqli_close($conn);
} else {
    echo "Failed to connect to MySQL: " . mysqli_connect_error() . "<br>";
}

echo "<hr><h3>Session Status:</h3>";
echo "Session ID: " . session_id() . "<br>";
echo "Session Status: " . session_status() . "<br>";

// Test password hash
echo "<hr><h3>Password Hash Test:</h3>";
$test_pass = 'admin123';
$hash = password_hash($test_pass, PASSWORD_DEFAULT);
echo "Password: $test_pass<br>";
echo "Hash: $hash<br>";
echo "Verify test: " . (password_verify($test_pass, $hash) ? 'OK' : 'FAIL') . "<br>";
?>