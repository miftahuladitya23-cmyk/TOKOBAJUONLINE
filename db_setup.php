<?php
// db_setup.php - Setup database lengkap
echo "<!DOCTYPE html>
<html>
<head>
    <title>Setup Database Toko Baju</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Arial', sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        h1 { 
            color: #333; 
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid #eee;
        }
        .step {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 5px solid #3498db;
        }
        .success { color: #27ae60; font-weight: bold; }
        .error { color: #e74c3c; font-weight: bold; }
        .warning { color: #f39c12; font-weight: bold; }
        .info { color: #3498db; font-weight: bold; }
        .admin-box {
            background: #e3f2fd;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #2c3e50;
            color: white;
        }
        tr:hover {
            background: #f5f5f5;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 16px;
            margin: 5px;
        }
        .btn:hover {
            background: #2980b9;
        }
        .btn-success {
            background: #27ae60;
        }
        .btn-success:hover {
            background: #219653;
        }
        .btn-danger {
            background: #e74c3c;
        }
        .btn-danger:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>
    <div class='container'>";

// Konfigurasi database
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'toko_baju';

echo "<h1>🔧 SETUP DATABASE TOKO BAJU</h1>";

// ============================================
// STEP 1: KONEKSI KE MYSQL
// ============================================
echo "<div class='step'>";
echo "<h3>Step 1: Koneksi ke MySQL Server</h3>";

$conn = @mysqli_connect($host, $user, $pass);

if (!$conn) {
    die("<p class='error'>❌ Gagal koneksi ke MySQL: " . mysqli_connect_error() . "</p>");
}

echo "<p class='success'>✅ Terhubung ke MySQL Server</p>";
echo "</div>";

// ============================================
// STEP 2: BUAT DATABASE
// ============================================
echo "<div class='step'>";
echo "<h3>Step 2: Membuat Database</h3>";

// Cek jika database sudah ada
$check_db = mysqli_select_db($conn, $dbname);
if ($check_db) {
    echo "<p class='warning'>⚠ Database '$dbname' sudah ada</p>";
    
    // Tanya user apakah ingin reset
    echo "<form method='POST'>
            <p>Database sudah ada. Apa yang ingin Anda lakukan?</p>
            <button type='submit' name='action' value='reset' class='btn btn-danger'>Reset Database (Hapus semua data)</button>
            <button type='submit' name='action' value='keep' class='btn'>Lanjutkan dengan data yang ada</button>
          </form>";
    
    if (isset($_POST['action']) && $_POST['action'] == 'reset') {
        // Hapus database dan buat baru
        if (mysqli_query($conn, "DROP DATABASE $dbname")) {
            echo "<p class='success'>✅ Database lama dihapus</p>";
        }
        
        if (mysqli_query($conn, "CREATE DATABASE $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci")) {
            echo "<p class='success'>✅ Database '$dbname' berhasil dibuat</p>";
        } else {
            echo "<p class='error'>❌ Gagal membuat database: " . mysqli_error($conn) . "</p>";
        }
    } elseif (isset($_POST['action']) && $_POST['action'] == 'keep') {
        echo "<p class='success'>✅ Melanjutkan dengan database yang ada</p>";
    }
} else {
    // Buat database baru
    if (mysqli_query($conn, "CREATE DATABASE $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci")) {
        echo "<p class='success'>✅ Database '$dbname' berhasil dibuat</p>";
    } else {
        echo "<p class='error'>❌ Gagal membuat database: " . mysqli_error($conn) . "</p>";
    }
}

echo "</div>";

// Pilih database
mysqli_select_db($conn, $dbname);

// ============================================
// STEP 3: BUAT TABEL-TABEL
// ============================================
echo "<div class='step'>";
echo "<h3>Step 3: Membuat Tabel Database</h3>";

// 1. Tabel users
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $sql)) {
    echo "<p class='success'>✅ Tabel 'users' berhasil dibuat</p>";
} else {
    echo "<p class='error'>❌ Error tabel users: " . mysqli_error($conn) . "</p>";
}

// 2. Tabel products
$sql = "CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(200) NOT NULL,
    deskripsi TEXT,
    harga DECIMAL(10,2) NOT NULL,
    kategori VARCHAR(50),
    gambar VARCHAR(255) DEFAULT 'default.jpg',
    stok INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $sql)) {
    echo "<p class='success'>✅ Tabel 'products' berhasil dibuat</p>";
} else {
    echo "<p class='error'>❌ Error tabel products: " . mysqli_error($conn) . "</p>";
}

// 3. Tabel cart
$sql = "CREATE TABLE IF NOT EXISTS cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $sql)) {
    echo "<p class='success'>✅ Tabel 'cart' berhasil dibuat</p>";
} else {
    echo "<p class='error'>❌ Error tabel cart: " . mysqli_error($conn) . "</p>";
}

// 4. Tabel orders
$sql = "CREATE TABLE IF NOT EXISTS orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_code VARCHAR(20) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    total_harga DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'diproses', 'dikirim', 'selesai', 'dibatalkan') DEFAULT 'pending',
    metode_pembayaran VARCHAR(50),
    alamat_pengiriman TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $sql)) {
    echo "<p class='success'>✅ Tabel 'orders' berhasil dibuat</p>";
} else {
    echo "<p class='error'>❌ Error tabel orders: " . mysqli_error($conn) . "</p>";
}

// 5. Tabel order_items
$sql = "CREATE TABLE IF NOT EXISTS order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    harga DECIMAL(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $sql)) {
    echo "<p class='success'>✅ Tabel 'order_items' berhasil dibuat</p>";
} else {
    echo "<p class='error'>❌ Error tabel order_items: " . mysqli_error($conn) . "</p>";
}

echo "</div>";

// ============================================
// STEP 4: TAMBAH DATA ADMIN
// ============================================
echo "<div class='step'>";
echo "<h3>Step 4: Menambahkan Akun Admin</h3>";

// Hapus admin lama jika ada
mysqli_query($conn, "DELETE FROM users WHERE username IN ('admin', 'manager', 'owner')");

// Array admin accounts
$admins = [
    [
        'username' => 'admin',
        'email' => 'admin@tokobaju.com',
        'password' => 'admin123',
        'nama_lengkap' => 'Super Administrator',
        'role' => 'admin'
    ],
    [
        'username' => 'manager',
        'email' => 'manager@tokobaju.com', 
        'password' => 'manager123',
        'nama_lengkap' => 'Store Manager',
        'role' => 'admin'
    ],
    [
        'username' => 'owner',
        'email' => 'owner@tokobaju.com',
        'password' => 'owner123',
        'nama_lengkap' => 'Business Owner',
        'role' => 'admin'
    ]
];

foreach ($admins as $admin) {
    // Hash password dengan password_hash()
    $hashed_password = password_hash($admin['password'], PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO users (username, email, password, nama_lengkap, role) 
            VALUES (
                '{$admin['username']}',
                '{$admin['email']}',
                '$hashed_password',
                '{$admin['nama_lengkap']}',
                '{$admin['role']}'
            )";
    
    if (mysqli_query($conn, $sql)) {
        echo "<p class='success'>✅ Admin '{$admin['username']}' berhasil ditambahkan</p>";
    } else {
        echo "<p class='error'>❌ Gagal menambahkan admin '{$admin['username']}': " . mysqli_error($conn) . "</p>";
    }
}

echo "</div>";

// ============================================
// STEP 5: TAMBAH DATA PRODUK
// ============================================
echo "<div class='step'>";
echo "<h3>Step 5: Menambahkan Data Produk</h3>";

// Hapus produk lama jika ada
mysqli_query($conn, "DELETE FROM products");

// Data produk
$products = [
    [
        'nama' => 'Kaos Polos Premium Putih',
        'deskripsi' => 'Kaos katun combed 30s premium, bahan halus dan nyaman untuk sehari-hari.',
        'harga' => 75000,
        'kategori' => 'Kaos',
        'gambar' => 'kaos_putih.jpg',
        'stok' => 50
    ],
    [
        'nama' => 'Kemeja Flanel Kotak Merah',
        'deskripsi' => 'Kemeja flanel dengan bahan tebal dan hangat, motif kotak-kotak klasik.',
        'harga' => 150000,
        'kategori' => 'Kemeja',
        'gambar' => 'kemeja_flanel.jpg',
        'stok' => 30
    ],
    [
        'nama' => 'Celana Jeans Slim Fit Hitam',
        'deskripsi' => 'Celana jeans slim fit dengan bahan denim premium, warna hitam yang elegan.',
        'harga' => 250000,
        'kategori' => 'Celana',
        'gambar' => 'jeans_hitam.jpg',
        'stok' => 25
    ],
    [
        'nama' => 'Hoodie Sweater Hitam Premium',
        'deskripsi' => 'Hoodie sweater dengan bahan fleece tebal berkualitas, nyaman dipakai musim dingin.',
        'harga' => 200000,
        'kategori' => 'Jaket',
        'gambar' => 'hoodie_hitam.jpg',
        'stok' => 40
    ],
    [
        'nama' => 'Kemeja Formal Putih Oxford',
        'deskripsi' => 'Kemeja formal untuk kerja atau acara resmi, bahan katun oxford dengan kerah klasik.',
        'harga' => 180000,
        'kategori' => 'Kemeja',
        'gambar' => 'kemeja_formal.jpg',
        'stok' => 35
    ]
];

foreach ($products as $product) {
    $sql = "INSERT INTO products (nama, deskripsi, harga, kategori, gambar, stok) 
            VALUES (
                '{$product['nama']}',
                '{$product['deskripsi']}',
                {$product['harga']},
                '{$product['kategori']}',
                '{$product['gambar']}',
                {$product['stok']}
            )";
    
    if (mysqli_query($conn, $sql)) {
        echo "<p class='success'>✅ Produk '{$product['nama']}' berhasil ditambahkan</p>";
    } else {
        echo "<p class='error'>❌ Gagal menambahkan produk: " . mysqli_error($conn) . "</p>";
    }
}

echo "</div>";

// ============================================
// STEP 6: BUAT FOLDER IMAGES
// ============================================
echo "<div class='step'>";
echo "<h3>Step 6: Membuat Folder Images</h3>";

$images_dir = __DIR__ . '/images';
if (!is_dir($images_dir)) {
    if (mkdir($images_dir, 0777, true)) {
        echo "<p class='success'>✅ Folder 'images' berhasil dibuat</p>";
        
        // Buat default.jpg
        $default_image = $images_dir . '/default.jpg';
        $im = imagecreatetruecolor(400, 400);
        $bg_color = imagecolorallocate($im, 240, 240, 240);
        $text_color = imagecolorallocate($im, 150, 150, 150);
        imagefilledrectangle($im, 0, 0, 400, 400, $bg_color);
        imagestring($im, 5, 150, 180, 'No Image', $text_color);
        imagestring($im, 3, 120, 210, 'Toko Baju Online', $text_color);
        imagejpeg($im, $default_image, 80);
        imagedestroy($im);
        echo "<p class='success'>✅ Gambar default.jpg berhasil dibuat</p>";
    } else {
        echo "<p class='error'>❌ Gagal membuat folder 'images'</p>";
    }
} else {
    echo "<p class='warning'>⚠ Folder 'images' sudah ada</p>";
}

echo "</div>";

// ============================================
// STEP 7: VERIFIKASI DATABASE
// ============================================
echo "<div class='step'>";
echo "<h3>Step 7: Verifikasi Database</h3>";

// Cek tabel
$tables = ['users', 'products', 'cart', 'orders', 'order_items'];
foreach ($tables as $table) {
    $result = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    if (mysqli_num_rows($result) > 0) {
        echo "<p class='success'>✅ Tabel '$table' tersedia</p>";
    } else {
        echo "<p class='error'>❌ Tabel '$table' TIDAK ditemukan!</p>";
    }
}

// Cek admin users
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role = 'admin'");
$row = mysqli_fetch_assoc($result);
echo "<p class='info'>📊 Jumlah admin: " . $row['total'] . " akun</p>";

// Cek produk
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM products");
$row = mysqli_fetch_assoc($result);
echo "<p class='info'>📊 Jumlah produk: " . $row['total'] . " item</p>";

echo "</div>";

// ============================================
// STEP 8: INFORMASI LOGIN
// ============================================
echo "<div class='admin-box'>";
echo "<h3>🎉 SETUP BERHASIL!</h3>";
echo "<h4>📋 INFORMASI LOGIN ADMIN:</h4>";

echo "<table>
        <tr>
            <th>Username</th>
            <th>Password</th>
            <th>Role</th>
            <th>Nama</th>
        </tr>";

foreach ($admins as $admin) {
    echo "<tr>
            <td><strong>{$admin['username']}</strong></td>
            <td><strong>{$admin['password']}</strong></td>
            <td>{$admin['role']}</td>
            <td>{$admin['nama_lengkap']}</td>
          </tr>";
}

echo "</table>";

echo "<br>";
echo "<h4>🔗 LINK PENTING:</h4>";
echo "<p>
        <a href='index.php' class='btn' target='_blank'>🏠 Halaman Utama</a>
        <a href='auth/login.php' class='btn btn-success' target='_blank'>🔐 Halaman Login</a>
        <a href='admin/index.php' class='btn' target='_blank'>👨‍💼 Admin Panel</a>
        <a href='test_login.php' class='btn' target='_blank'>🧪 Test Login</a>
      </p>";

echo "</div>";

mysqli_close($conn);

echo "</div>
</body>
</html>";
?>