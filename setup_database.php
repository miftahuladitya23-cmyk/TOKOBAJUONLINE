<?php
// setup.php - Jalankan sekali saja untuk setup lengkap
echo "<style>
    body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
    .success { color: green; font-weight: bold; }
    .error { color: red; font-weight: bold; }
    .box { background: white; padding: 20px; border-radius: 10px; margin: 10px 0; }
</style>";

echo "<div class='box'>";
echo "<h1>🔧 Setup Database Toko Baju</h1>";

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'toko_baju';

// Koneksi ke MySQL
$conn = mysqli_connect($host, $user, $pass);

if (!$conn) {
    die("❌ Koneksi MySQL gagal: " . mysqli_connect_error());
}

echo "<p class='success'>✓ Terhubung ke MySQL Server</p>";

// Buat database
if (mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci")) {
    echo "<p class='success'>✓ Database '$dbname' berhasil dibuat/ditemukan</p>";
} else {
    echo "<p class='error'>✗ Gagal membuat database: " . mysqli_error($conn) . "</p>";
}

// Pilih database
mysqli_select_db($conn, $dbname);

// ============================================
// 1. BUAT TABEL USERS
// ============================================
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
    echo "<p class='success'>✓ Tabel 'users' berhasil dibuat</p>";
} else {
    echo "<p class='error'>✗ Error tabel users: " . mysqli_error($conn) . "</p>";
}

// ============================================
// 2. BUAT TABEL PRODUCTS DENGAN GAMBAR
// ============================================
$sql = "CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(200) NOT NULL,
    deskripsi TEXT,
    harga DECIMAL(10,2) NOT NULL,
    kategori VARCHAR(50),
    gambar VARCHAR(255) NOT NULL DEFAULT 'default.jpg',
    stok INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $sql)) {
    echo "<p class='success'>✓ Tabel 'products' berhasil dibuat</p>";
} else {
    echo "<p class='error'>✗ Error tabel products: " . mysqli_error($conn) . "</p>";
}

// ============================================
// 3. BUAT TABEL CART
// ============================================
$sql = "CREATE TABLE IF NOT EXISTS cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user (user_id),
    INDEX idx_product (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $sql)) {
    echo "<p class='success'>✓ Tabel 'cart' berhasil dibuat</p>";
} else {
    echo "<p class='error'>✗ Error tabel cart: " . mysqli_error($conn) . "</p>";
}

// ============================================
// 4. BUAT TABEL ORDERS
// ============================================
$sql = "CREATE TABLE IF NOT EXISTS orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_code VARCHAR(20) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    total_harga DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'diproses', 'dikirim', 'selesai', 'dibatalkan') DEFAULT 'pending',
    metode_pembayaran VARCHAR(50),
    alamat_pengiriman TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $sql)) {
    echo "<p class='success'>✓ Tabel 'orders' berhasil dibuat</p>";
} else {
    echo "<p class='error'>✗ Error tabel orders: " . mysqli_error($conn) . "</p>";
}

// ============================================
// 5. BUAT TABEL ORDER_ITEMS
// ============================================
$sql = "CREATE TABLE IF NOT EXISTS order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    INDEX idx_order (order_id),
    INDEX idx_product (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($conn, $sql)) {
    echo "<p class='success'>✓ Tabel 'order_items' berhasil dibuat</p>";
} else {
    echo "<p class='error'>✗ Error tabel order_items: " . mysqli_error($conn) . "</p>";
}

echo "<hr>";

// ============================================
// TAMBAH MULTIPLE ADMIN ACCOUNT
// ============================================
echo "<h3>👨‍💼 Membuat Akun Admin</h3>";

$admins = [
    [
        'username' => 'admin',
        'email' => 'admin@tokobaju.com',
        'password' => 'admin123',
        'nama' => 'Super Admin',
        'role' => 'admin'
    ],
    [
        'username' => 'manager',
        'email' => 'manager@tokobaju.com',
        'password' => 'manager123',
        'nama' => 'Store Manager',
        'role' => 'admin'
    ],
    [
        'username' => 'owner',
        'email' => 'owner@tokobaju.com',
        'password' => 'owner123',
        'nama' => 'Business Owner',
        'role' => 'admin'
    ]
];

foreach ($admins as $admin) {
    // Hapus jika sudah ada
    mysqli_query($conn, "DELETE FROM users WHERE username = '{$admin['username']}'");
    
    // Hash password
    $hashed_password = password_hash($admin['password'], PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO users (username, email, password, nama_lengkap, role) 
            VALUES (
                '{$admin['username']}',
                '{$admin['email']}',
                '$hashed_password',
                '{$admin['nama']}',
                '{$admin['role']}'
            )";
    
    if (mysqli_query($conn, $sql)) {
        echo "<p class='success'>✓ Admin '{$admin['username']}' berhasil dibuat</p>";
        echo "<small>Username: <strong>{$admin['username']}</strong> | Password: <strong>{$admin['password']}</strong></small><br>";
    } else {
        echo "<p class='error'>✗ Gagal membuat admin '{$admin['username']}': " . mysqli_error($conn) . "</p>";
    }
}

echo "<hr>";

// ============================================
// TAMBAH PRODUK DENGAN GAMBAR
// ============================================
echo "<h3>🛍️ Menambahkan Produk dengan Gambar</h3>";

// Hapus produk lama jika ada
mysqli_query($conn, "DELETE FROM products");

// Array produk dengan gambar (gunakan gambar placeholder dari internet)
$products = [
    [
        'nama' => 'Kaos Polos Premium Putih',
        'deskripsi' => 'Kaos katun combed 30s premium, bahan halus dan nyaman untuk sehari-hari. Tersedia dalam berbagai ukuran dari S sampai XXL.',
        'harga' => 75000,
        'kategori' => 'Kaos',
        'gambar' => 'kaos_putih.jpg',
        'stok' => 50
    ],
    [
        'nama' => 'Kemeja Flanel Kotak Merah',
        'deskripsi' => 'Kemeja flanel dengan bahan tebal dan hangat, motif kotak-kotak klasik yang stylish untuk berbagai acara kasual.',
        'harga' => 150000,
        'kategori' => 'Kemeja',
        'gambar' => 'kemeja_flanel.jpg',
        'stok' => 30
    ],
    [
        'nama' => 'Celana Jeans Slim Fit Hitam',
        'deskripsi' => 'Celana jeans slim fit dengan bahan denim premium, warna hitam yang elegan dan cocok untuk berbagai gaya fashion.',
        'harga' => 250000,
        'kategori' => 'Celana',
        'gambar' => 'jeans_hitam.jpg',
        'stok' => 25
    ],
    [
        'nama' => 'Hoodie Sweater Hitam Premium',
        'deskripsi' => 'Hoodie sweater dengan bahan fleece tebal berkualitas, hood dengan tali penarik, kantong depan, nyaman dipakai musim dingin.',
        'harga' => 200000,
        'kategori' => 'Jaket',
        'gambar' => 'hoodie_hitam.jpg',
        'stok' => 40
    ],
    [
        'nama' => 'Kemeja Formal Putih Oxford',
        'deskripsi' => 'Kemeja formal untuk kerja atau acara resmi, bahan katun oxford dengan kerah klasik dan saku dada, tersedia ukuran lengkap.',
        'harga' => 180000,
        'kategori' => 'Kemeja',
        'gambar' => 'kemeja_formal.jpg',
        'stok' => 35
    ],
    [
        'nama' => 'Celana Chino Beige Casual',
        'deskripsi' => 'Celana chino casual dengan warna beige yang versatile, bahan twill katun yang nyaman dan tidak mudah kusut, perfect for daily wear.',
        'harga' => 175000,
        'kategori' => 'Celana',
        'gambar' => 'chino_beige.jpg',
        'stok' => 45
    ],
    [
        'nama' => 'Jacket Denim Blue Classic',
        'deskripsi' => 'Jaket denim klasik warna blue wash, dengan kancing metal dan kantong depan, cocok untuk gaya casual dan outdoor activities.',
        'harga' => 300000,
        'kategori' => 'Jaket',
        'gambar' => 'jacket_denim.jpg',
        'stok' => 20
    ],
    [
        'nama' => 'Kaos Polo Striped Navy',
        'deskripsi' => 'Kaos polo dengan motif garis-garis navy, kerah polo klasik, bahan pique katun yang adem dan nyaman untuk aktivitas outdoor.',
        'harga' => 120000,
        'kategori' => 'Kaos',
        'gambar' => 'polo_striped.jpg',
        'stok' => 60
    ],
    [
        'nama' => 'Gamis Muslimah Navy Elegan',
        'deskripsi' => 'Gamis modern dengan bahan rayon yang flowy, warna navy elegan, dengan detail bordir dan kerawang, cocok untuk acara spesial.',
        'harga' => 350000,
        'kategori' => 'Baju Muslim',
        'gambar' => 'gamis_navy.jpg',
        'stok' => 15
    ],
    [
        'nama' => 'Peci Hitam Premium Sutra',
        'deskripsi' => 'Peci hitam dengan bahan sutra premium, cocok untuk acara formal dan ibadah, ringan, nyaman, dan elegan.',
        'harga' => 50000,
        'kategori' => 'Aksesoris',
        'gambar' => 'peci_hitam.jpg',
        'stok' => 100
    ],
    [
        'nama' => 'Blazer Formal Grey',
        'deskripsi' => 'Blazer formal warna grey untuk acara resmi, bahan wool mix yang tidak mudah kusut, potongan slim fit yang elegan.',
        'harga' => 450000,
        'kategori' => 'Jaket',
        'gambar' => 'blazer_grey.jpg',
        'stok' => 18
    ],
    [
        'nama' => 'T-Shirt Graphic Cotton',
        'deskripsi' => 'T-Shirt dengan graphic design exclusive, bahan cotton 100% yang nyaman, berbagai design menarik tersedia.',
        'harga' => 95000,
        'kategori' => 'Kaos',
        'gambar' => 'tshirt_graphic.jpg',
        'stok' => 75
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
        echo "<p class='success'>✓ Produk '{$product['nama']}' berhasil ditambahkan</p>";
    } else {
        echo "<p class='error'>✗ Gagal menambahkan produk: " . mysqli_error($conn) . "</p>";
    }
}

// ============================================
// BUAT FOLDER IMAGES DAN DOWNLOAD GAMBAR SAMPEL
// ============================================
echo "<h3>🖼️ Menyiapkan Folder Images</h3>";

$images_dir = __DIR__ . '/images';
if (!is_dir($images_dir)) {
    if (mkdir($images_dir, 0777, true)) {
        echo "<p class='success'>✓ Folder 'images' berhasil dibuat</p>";
    } else {
        echo "<p class='error'>✗ Gagal membuat folder 'images'</p>";
    }
} else {
    echo "<p class='success'>✓ Folder 'images' sudah ada</p>";
}

// Buat file default.jpg jika belum ada
$default_image = $images_dir . '/default.jpg';
if (!file_exists($default_image)) {
    // Create a simple default image
    $im = imagecreatetruecolor(400, 400);
    $bg_color = imagecolorallocate($im, 240, 240, 240);
    $text_color = imagecolorallocate($im, 150, 150, 150);
    imagefilledrectangle($im, 0, 0, 400, 400, $bg_color);
    imagestring($im, 5, 150, 180, 'No Image', $text_color);
    imagestring($im, 3, 120, 210, 'Toko Baju Online', $text_color);
    imagejpeg($im, $default_image, 80);
    imagedestroy($im);
    echo "<p class='success'>✓ Gambar default.jpg berhasil dibuat</p>";
}

echo "<hr>";

// ============================================
// INFO AKUN ADMIN
// ============================================
echo "<div class='box' style='background: #e3f2fd;'>";
echo "<h3>✅ SETUP BERHASIL!</h3>";
echo "<h4>📋 Informasi Login Admin:</h4>";

echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
echo "<tr style='background: #2196f3; color: white;'>
        <th>Username</th>
        <th>Password</th>
        <th>Role</th>
        <th>Nama</th>
      </tr>";

foreach ($admins as $admin) {
    echo "<tr style='background: white;'>
            <td><strong>{$admin['username']}</strong></td>
            <td><strong>{$admin['password']}</strong></td>
            <td>{$admin['role']}</td>
            <td>{$admin['nama']}</td>
          </tr>";
}

echo "</table>";

echo "<br>";
echo "<h4>🔗 Link Penting:</h4>";
echo "<ul>";
echo "<li><a href='../index.php' target='_blank'>🏠 Halaman Utama</a></li>";
echo "<li><a href='auth/login.php' target='_blank'>🔐 Halaman Login</a></li>";
echo "<li><a href='admin/index.php' target='_blank'>👨‍💼 Admin Panel</a></li>";
echo "</ul>";
echo "</div>";

mysqli_close($conn);

echo "</div>";
?>