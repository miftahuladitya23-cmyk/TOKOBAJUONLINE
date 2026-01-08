<?php
// create_images.php - Buat gambar placeholder untuk produk
echo "<style>
    body { font-family: Arial, sans-serif; padding: 20px; background: #f0f0f0; }
    .image-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-top: 20px; }
    .image-item { background: white; padding: 10px; border-radius: 10px; text-align: center; }
    .image-item img { width: 100%; height: 200px; object-fit: cover; border-radius: 5px; }
    .success { color: green; font-weight: bold; }
</style>";

echo "<h2>🎨 Membuat Gambar Produk</h2>";

// Pastikan folder images ada
if (!is_dir('images')) {
    mkdir('images', 0777, true);
    echo "<p class='success'>✓ Folder 'images' dibuat</p>";
}

// Warna untuk kategori
$category_colors = [
    'Kaos' => ['bg' => [255, 240, 245], 'text' => [219, 112, 147]], // Pink
    'Kemeja' => ['bg' => [230, 245, 255], 'text' => [70, 130, 180]], // Blue
    'Celana' => ['bg' => [245, 245, 220], 'text' => [139, 69, 19]], // Brown
    'Jaket' => ['bg' => [255, 245, 238], 'text' => [210, 105, 30]], // Orange
    'Baju Muslim' => ['bg' => [240, 255, 240], 'text' => [60, 179, 113]], // Green
    'Aksesoris' => ['bg' => [255, 250, 240], 'text' => [218, 165, 32]] // Gold
];

// Produk dengan kategori
$products = [
    'kaos_putih.jpg' => 'Kaos Polos Putih',
    'kemeja_flanel.jpg' => 'Kemeja Flanel',
    'jeans_hitam.jpg' => 'Celana Jeans',
    'hoodie_hitam.jpg' => 'Hoodie Sweater',
    'kemeja_formal.jpg' => 'Kemeja Formal',
    'chino_beige.jpg' => 'Celana Chino',
    'jacket_denim.jpg' => 'Jacket Denim',
    'polo_striped.jpg' => 'Kaos Polo',
    'gamis_navy.jpg' => 'Gamis Muslimah',
    'peci_hitam.jpg' => 'Peci Hitam',
    'blazer_grey.jpg' => 'Blazer Formal',
    'tshirt_graphic.jpg' => 'T-Shirt Graphic'
];

$category_map = [
    'Kaos Polos Putih' => 'Kaos',
    'Kemeja Flanel' => 'Kemeja',
    'Celana Jeans' => 'Celana',
    'Hoodie Sweater' => 'Jaket',
    'Kemeja Formal' => 'Kemeja',
    'Celana Chino' => 'Celana',
    'Jacket Denim' => 'Jaket',
    'Kaos Polo' => 'Kaos',
    'Gamis Muslimah' => 'Baju Muslim',
    'Peci Hitam' => 'Aksesoris',
    'Blazer Formal' => 'Jaket',
    'T-Shirt Graphic' => 'Kaos'
];

echo "<div class='image-grid'>";

foreach ($products as $filename => $product_name) {
    $filepath = 'images/' . $filename;
    $category = $category_map[$product_name] ?? 'Kaos';
    $colors = $category_colors[$category] ?? $category_colors['Kaos'];
    
    // Buat gambar
    $width = 400;
    $height = 400;
    
    $image = imagecreatetruecolor($width, $height);
    
    // Background gradient
    $bg_color = imagecolorallocate($image, $colors['bg'][0], $colors['bg'][1], $colors['bg'][2]);
    $text_color = imagecolorallocate($image, $colors['text'][0], $colors['text'][1], $colors['text'][2]);
    $dark_text = imagecolorallocate($image, 50, 50, 50);
    
    imagefilledrectangle($image, 0, 0, $width, $height, $bg_color);
    
    // Tambahkan pola background
    for($i = 0; $i < 20; $i++) {
        $x1 = rand(0, $width);
        $y1 = rand(0, $height);
        $x2 = rand(0, $width);
        $y2 = rand(0, $height);
        $pattern_color = imagecolorallocatealpha($image, 
            $colors['text'][0], 
            $colors['text'][1], 
            $colors['text'][2], 
            80
        );
        imageline($image, $x1, $y1, $x2, $y2, $pattern_color);
    }
    
    // Tambahkan icon berdasarkan kategori
    $icons = [
        'Kaos' => '👕',
        'Kemeja' => '👔',
        'Celana' => '👖',
        'Jaket' => '🧥',
        'Baju Muslim' => '🕌',
        'Aksesoris' => '💍'
    ];
    
    $icon = $icons[$category] ?? '👕';
    
    // Tulis icon besar
    $icon_size = 80;
    imagettftext($image, $icon_size, 0, 160, 180, $text_color, __DIR__ . '/arial.ttf', $icon);
    
    // Tulis nama produk
    $lines = explode(' ', $product_name);
    $current_line = '';
    $line_number = 0;
    
    foreach ($lines as $word) {
        if (strlen($current_line . ' ' . $word) <= 15) {
            $current_line .= ($current_line ? ' ' : '') . $word;
        } else {
            imagettftext($image, 16, 0, 50, 250 + ($line_number * 30), $dark_text, __DIR__ . '/arial.ttf', $current_line);
            $current_line = $word;
            $line_number++;
        }
    }
    
    if ($current_line) {
        imagettftext($image, 16, 0, 50, 250 + ($line_number * 30), $dark_text, __DIR__ . '/arial.ttf', $current_line);
    }
    
    // Tulis kategori
    imagettftext($image, 14, 0, 150, 320, $text_color, __DIR__ . '/arial.ttf', $category);
    
    // Tulis Toko Baju
    imagettftext($image, 12, 0, 140, 350, $dark_text, __DIR__ . '/arial.ttf', 'Toko Baju Online');
    
    // Simpan gambar
    imagejpeg($image, $filepath, 85);
    imagedestroy($image);
    
    echo "<div class='image-item'>
            <img src='images/$filename' alt='$product_name'>
            <p><strong>$product_name</strong></p>
            <small style='color: rgb({$colors['text'][0]}, {$colors['text'][1]}, {$colors['text'][2]})'>
                $category
            </small>
          </div>";
    
    echo "<p class='success'>✓ $filename dibuat</p>";
}

echo "</div>";

// Buat default.jpg
$default_image = imagecreatetruecolor(400, 400);
$bg = imagecolorallocate($default_image, 240, 240, 240);
$text = imagecolorallocate($default_image, 150, 150, 150);
imagefilledrectangle($default_image, 0, 0, 400, 400, $bg);
imagettftext($default_image, 30, 0, 120, 180, $text, __DIR__ . '/arial.ttf', 'No Image');
imagettftext($default_image, 20, 0, 100, 220, $text, __DIR__ . '/arial.ttf', 'Toko Baju Online');
imagejpeg($default_image, 'images/default.jpg', 80);
imagedestroy($default_image);

echo "<p class='success'>✓ default.jpg dibuat</p>";

echo "<hr>";
echo "<h3>✅ Semua Gambar Berhasil Dibuat!</h3>";
echo "<p>Total: " . count($products) . " gambar produk + default.jpg</p>";

echo "<br>";
echo "<a href='setup.php' style='padding: 10px 20px; background: #2196f3; color: white; text-decoration: none; border-radius: 5px;'>
    Kembali ke Setup
</a>";
?>