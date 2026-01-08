<?php
require_once '../includes/header.php';
require_once '../includes/functions.php';
check_admin();

if(!isset($_GET['id'])) {
    redirect('produk.php');
}

$product_id = sanitize($_GET['id']);
$query = "SELECT * FROM products WHERE id = $product_id";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) == 0) {
    redirect('produk.php');
}

$product = mysqli_fetch_assoc($result);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = sanitize($_POST['nama']);
    $deskripsi = sanitize($_POST['deskripsi']);
    $harga = (float)$_POST['harga'];
    $kategori = sanitize($_POST['kategori']);
    $stok = (int)$_POST['stok'];
    
    // Handle upload gambar
    $gambar = $product['gambar'];
    if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        
        if(in_array($ext, $allowed)) {
            // Hapus gambar lama jika bukan default
            if($gambar != 'default.jpg' && file_exists("../images/$gambar")) {
                unlink("../images/$gambar");
            }
            
            $gambar = time() . '_' . basename($_FILES['gambar']['name']);
            $target = "../images/" . $gambar;
            
            move_uploaded_file($_FILES['gambar']['tmp_name'], $target);
        }
    }
    
    $query = "UPDATE products SET 
              nama = '$nama',
              deskripsi = '$deskripsi',
              harga = $harga,
              kategori = '$kategori',
              gambar = '$gambar',
              stok = $stok
              WHERE id = $product_id";
    
    if(mysqli_query($conn, $query)) {
        $_SESSION['message'] = 'Produk berhasil diperbarui!';
        $_SESSION['message_type'] = 'success';
        redirect('produk.php');
    } else {
        $_SESSION['message'] = 'Gagal memperbarui produk: ' . mysqli_error($conn);
        $_SESSION['message_type'] = 'danger';
    }
}
?>

<h2>Edit Produk</h2>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Produk *</label>
                        <input type="text" class="form-control" id="nama" name="nama" 
                               value="<?php echo $product['nama']; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi *</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required><?php echo $product['deskripsi']; ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="harga" class="form-label">Harga (Rp) *</label>
                            <input type="number" class="form-control" id="harga" name="harga" 
                                   value="<?php echo $product['harga']; ?>" min="0" step="1000" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="kategori" class="form-label">Kategori *</label>
                            <select class="form-control" id="kategori" name="kategori" required>
                                <option value="Kaos" <?php echo $product['kategori'] == 'Kaos' ? 'selected' : ''; ?>>Kaos</option>
                                <option value="Kemeja" <?php echo $product['kategori'] == 'Kemeja' ? 'selected' : ''; ?>>Kemeja</option>
                                <option value="Celana" <?php echo $product['kategori'] == 'Celana' ? 'selected' : ''; ?>>Celana</option>
                                <option value="Jaket" <?php echo $product['kategori'] == 'Jaket' ? 'selected' : ''; ?>>Jaket</option>
                                <option value="Baju Muslim" <?php echo $product['kategori'] == 'Baju Muslim' ? 'selected' : ''; ?>>Baju Muslim</option>
                                <option value="Aksesoris" <?php echo $product['kategori'] == 'Aksesoris' ? 'selected' : ''; ?>>Aksesoris</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="stok" class="form-label">Stok *</label>
                            <input type="number" class="form-control" id="stok" name="stok" 
                                   value="<?php echo $product['stok']; ?>" min="0" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="gambar" class="form-label">Gambar Produk</label>
                            <?php if($product['gambar']): ?>
                            <div class="mb-2">
                                <img src="../images/<?php echo $product['gambar']; ?>" 
                                     alt="Gambar saat ini" 
                                     style="width: 100px; height: 100px; object-fit: cover;">
                            </div>
                            <?php endif; ?>
                            <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                            <small class="text-muted">Biarkan kosong jika tidak ingin mengubah gambar</small>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="produk.php" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Update Produk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>