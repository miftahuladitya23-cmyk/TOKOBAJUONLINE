<?php
// download_images.php - Download gambar produk dari internet
echo "<style>
    body { font-family: Arial, sans-serif; padding: 20px; }
    .success { color: green; }
    .error { color: red; }
</style>";

echo "<h2>📥 Download Gambar Produk</h2>";

// Pastikan folder images ada
if (!is_dir('images')) {
    mkdir('images', 0777, true);
}

// URL gambar dari placeholder atau gambar baju (gunakan gambar yang legal)
$image_urls = [
    'kaos_putih.jpg' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400&h=400&fit=crop',
    'kemeja_flanel.jpg' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=400&h=400&fit=crop',
    'jeans_hitam.jpg' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?w-400&h=400&fit=crop',
    'hoodie_hitam.jpg' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=400&h=400&fit=crop',
    'kemeja_formal.jpg' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=400&h=400&fit=crop',
    'chino_beige.jpg' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=400&h=400&fit=crop',
    'jacket_denim.jpg' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=400&h=400&fit=crop',
    'polo_striped.jpg' => 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=400&h=400&fit=crop',
    'gamis_navy.jpg' => 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=400&h=400&fit=crop',
    'peci_hitam.jpg' => 'https://images.unsplash.com/photo-1523381210434-271e8be1f52b?w=400&h=400&fit=crop',
    'blazer_grey.jpg' => 'https://images.unsplash.com/photo-1594938350803-c345c5ec71c9?w=400&h=400&fit=crop',
    'tshirt_graphic.jpg' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400&h=400&fit=crop'
];

$success_count = 0;
$error_count = 0;

foreach ($image_urls as $filename => $url) {
    $filepath = 'images/' . $filename;
    
    // Coba download gambar
    $image_data = @file_get_contents($url);
    
    if ($image_data !== false) {
        if (file_put_contents($filepath, $image_data)) {
            echo "<p class='success'>✓ $filename berhasil di-download</p>";
            $success_count++;
        } else {
            echo "<p class='error'>✗ Gagal menyimpan $filename</p>";
            $error_count++;
        }
    } else {
        // Buat gambar placeholder jika download gagal
        $im = imagecreatetruecolor(400, 400);
        $bg_color = imagecolorallocate($im, rand(200, 240), rand(200, 240), rand(200, 240));
        $text_color = imagecolorallocate($im, rand(100, 150), rand(100, 150), rand(100, 150));
        imagefilledrectangle($im, 0, 0, 400, 400, $bg_color);
        
        // Tulis nama produk
        $name = str_replace(['_', '.jpg'], [' ', ''], $filename);
        imagestring($im, 5, 50, 180, $name, $text_color);
        imagestring($im, 3, 120, 210, 'Toko Baju', $text_color);
        
        imagejpeg($im, $filepath, 80);
        imagedestroy($im);
        
        echo "<p class='success'>✓ $filename dibuat (placeholder)</p>";
        $success_count++;
    }
}

// Buat default.jpg jika belum ada
if (!file_exists('images/default.jpg')) {
    $im = imagecreatetruecolor(400, 400);
    $bg_color = imagecolorallocate($im, 240, 240, 240);
    $text_color = imagecolorallocate($im, 150, 150, 150);
    imagefilledrectangle($im, 0, 0, 400, 400, $bg_color);
    imagestring($im, 5, 150, 180, 'No Image', $text_color);
    imagestring($im, 3, 120, 210, 'Toko Baju Online', $text_color);
    imagejpeg($im, 'images/default.jpg', 80);
    imagedestroy($im);
    echo "<p class='success'>✓ default.jpg dibuat</p>";
    $success_count++;
}

echo "<hr>";
echo "<h3>📊 Hasil Download:</h3>";
echo "<p>Berhasil: <strong>$success_count</strong> gambar</p>";
echo "<p>Gagal: <strong>$error_count</strong> gambar</p>";

echo "<br>";
echo "<a href='setup.php' class='btn'>Kembali ke Setup</a> | ";
echo "<a href='../index.php' class='btn'>Ke Halaman Utama</a>";

// CSS untuk button
echo "<style>
    .btn {
        display: inline-block;
        padding: 10px 20px;
        background: #2196f3;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        margin: 5px;
    }
    .btn:hover {
        background: #0b7dda;
    }
</style>";
?>