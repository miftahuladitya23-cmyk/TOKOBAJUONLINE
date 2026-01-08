<?php
require_once '../includes/header.php';
require_once '../includes/functions.php';
check_admin();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = sanitize($_POST['nama']);
    $deskripsi = sanitize($_POST['deskripsi']);
    $harga = (float)$_POST['harga'];
    $kategori = sanitize($_POST['kategori']);
    $stok = (int)$_POST['stok'];
    
    // Handle upload gambar
    $gambar = 'default.jpg';
    if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        
        if(in_array($ext, $allowed)) {
            $gambar = time() . '_' . basename($_FILES['gambar']['name']);
            $target = "../images/" . $gambar;
            
            move_uploaded_file($_FILES['gambar']['tmp_name'], $target);
        }
    }
    
    $query = "INSERT INTO products (nama, deskripsi, harga, kategori, gambar, stok) 
              VALUES ('$nama', '$deskripsi', $harga, '$kategori', '$gambar', $stok)";
    
    if(mysqli_query($conn, $query)) {
        $_SESSION['message'] = 'Produk berhasil ditambahkan!';
        $_SESSION['message_type'] = 'success';
        redirect('produk.php');
    } else {
        $_SESSION['message'] = 'Gagal menambahkan produk: ' . mysqli_error($conn);
        $_SESSION['message_type'] = 'danger';
    }
}
?>

<h2>Tambah Produk Baru</h2>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Produk *</label>
                        <input type="text" class="form-control" id="nama" name="nama" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi *</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="harga" class="form-label">Harga (Rp) *</label>
                            <input type="number" class="form-control" id="harga" name="harga" min="0" step="1000" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="kategori" class="form-label">Kategori *</label>
                            <select class="form-control" id="kategori" name="kategori" required>
                                <option value="">Pilih Kategori</option>
                                <option value="Kaos">Kaos</option>
                                <option value="Kemeja">Kemeja</option>
                                <option value="Celana">Celana</option>
                                <option value="Jaket">Jaket</option>
                                <option value="Baju Muslim">Baju Muslim</option>
                                <option value="Aksesoris">Aksesoris</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="stok" class="form-label">Stok *</label>
                            <input type="number" class="form-control" id="stok" name="stok" min="0" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="gambar" class="form-label">Gambar Produk</label>
                            <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                            <small class="text-muted">Format: JPG, PNG, GIF. Max 2MB</small>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="produk.php" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan Produk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>