<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
check_admin();

if(isset($_GET['id'])) {
    $product_id = sanitize($_GET['id']);
    
    // Ambil nama gambar
    $query = mysqli_query($conn, "SELECT gambar FROM products WHERE id = $product_id");
    $product = mysqli_fetch_assoc($query);
    
    // Hapus gambar jika bukan default
    if($product['gambar'] != 'default.jpg' && file_exists("../images/{$product['gambar']}")) {
        unlink("../images/{$product['gambar']}");
    }
    
    // Hapus produk
    mysqli_query($conn, "DELETE FROM products WHERE id = $product_id");
    
    $_SESSION['message'] = 'Produk berhasil dihapus!';
    $_SESSION['message_type'] = 'success';
}

redirect('produk.php');
?>