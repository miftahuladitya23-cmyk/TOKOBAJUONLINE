<?php
session_start();
require_once '../config/database.php';

// Filter kategori
$kategori_filter = isset($_GET['kategori']) ? mysqli_real_escape_string($conn, $_GET['kategori']) : '';

// Query produk
if($kategori_filter) {
    $query = "SELECT * FROM products WHERE kategori = '$kategori_filter' ORDER BY nama";
    $title = "Produk " . $kategori_filter;
} else {
    $query = "SELECT * FROM products ORDER BY nama";
    $title = "Semua Produk";
}
$result = mysqli_query($conn, $query);

// Ambil semua kategori unik
$kategori_query = mysqli_query($conn, "SELECT DISTINCT kategori FROM products WHERE kategori IS NOT NULL");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Baju Online - <?php echo $title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="../index.php">🏬 TokoBajuKu</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Produk</a>
                    </li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="../keranjang/index.php">
                            🛒 Keranjang 
                            <?php 
                            $user_id = $_SESSION['user_id'];
                            $cart_count = mysqli_query($conn, "SELECT COUNT(*) as total FROM cart WHERE user_id = $user_id");
                            $count = mysqli_fetch_assoc($cart_count)['total'];
                            if($count > 0): ?>
                                <span class="badge bg-danger"><?php echo $count; ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                👤 <?php echo $_SESSION['nama_lengkap']; ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="../auth/profile.php">Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="../auth/logout.php">Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="btn btn-outline-light me-2" href="../auth/login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-light" href="../auth/register.php">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    
    <div class="container mt-4">
        <h1 class="mb-4"><?php echo $title; ?></h1>
        
        <div class="row">
            <!-- Sidebar Filter -->
            <div class="col-md-3">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">🔍 Filter</h5>
                    </div>
                    <div class="card-body">
                        <h6>Kategori:</h6>
                        <div class="list-group">
                            <a href="?kategori=" 
                               class="list-group-item list-group-item-action <?php echo !$kategori_filter ? 'active' : ''; ?>">
                                Semua Kategori
                            </a>
                            <?php while($kategori = mysqli_fetch_assoc($kategori_query)): ?>
                            <a href="?kategori=<?php echo urlencode($kategori['kategori']); ?>" 
                               class="list-group-item list-group-item-action <?php echo $kategori_filter == $kategori['kategori'] ? 'active' : ''; ?>">
                                <?php echo $kategori['kategori']; ?>
                            </a>
                            <?php endwhile; ?>
                        </div>
                        
                        <hr>
                        
                        <h6>Harga:</h6>
                        <form method="GET" action="">
                            <div class="mb-3">
                                <label class="form-label">Minimal</label>
                                <input type="number" class="form-control" name="min_harga" placeholder="Rp">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Maksimal</label>
                                <input type="number" class="form-control" name="max_harga" placeholder="Rp">
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Filter Harga</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Daftar Produk -->
            <div class="col-md-9">
                <?php
                if(mysqli_num_rows($result) > 0):
                    // Hitung total produk
                    $total_produk = mysqli_num_rows($result);
                ?>
                <div class="mb-3">
                    <p>Menampilkan <?php echo $total_produk; ?> produk</p>
                </div>
                
                <div class="row">
                    <?php while($product = mysqli_fetch_assoc($result)): 
                        $stok_class = $product['stok'] > 0 ? 'success' : 'danger';
                        $stok_text = $product['stok'] > 0 ? 'Tersedia' : 'Habis';
                    ?>
                    <div class="col-md-4 mb-4">
                        <div class="card product-card h-100">
                            <div class="product-image position-relative">
                                <img src="../images/<?php echo $product['gambar'] ?: 'default.jpg'; ?>" 
                                     class="card-img-top" 
                                     alt="<?php echo htmlspecialchars($product['nama']); ?>"
                                     style="height: 200px; object-fit: cover;">
                                <span class="badge bg-<?php echo $stok_class; ?> position-absolute top-0 end-0 m-2">
                                    <?php echo $stok_text; ?>
                                </span>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($product['nama']); ?></h5>
                                <p class="card-text text-muted small">
                                    <?php echo substr($product['deskripsi'], 0, 60); ?>...
                                </p>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h5 class="text-primary mb-0">Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></h5>
                                    <span class="badge bg-info"><?php echo $product['kategori']; ?></span>
                                </div>
                                <p class="mb-1"><small>Stok: <?php echo $product['stok']; ?> pcs</small></p>
                            </div>
                            <div class="card-footer bg-white">
                                <div class="d-grid gap-2">
                                    <a href="detail.php?id=<?php echo $product['id']; ?>" 
                                       class="btn btn-outline-primary">Lihat Detail</a>
                                    <?php if(isset($_SESSION['user_id']) && $product['stok'] > 0): ?>
                                    <form action="../keranjang/tambah.php" method="POST" class="d-grid">
                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-success">+ Keranjang</button>
                                    </form>
                                    <?php elseif(!isset($_SESSION['user_id'])): ?>
                                        <a href="../auth/login.php" class="btn btn-secondary">Login untuk Beli</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
                <?php else: ?>
                <div class="alert alert-info text-center py-5">
                    <h4>😞 Produk tidak ditemukan</h4>
                    <p>Tidak ada produk yang sesuai dengan filter yang dipilih.</p>
                    <a href="index.php" class="btn btn-primary">Lihat Semua Produk</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>TokoBajuKu</h5>
                    <p>Menjual berbagai macam baju dengan kualitas terbaik dan harga terjangkau.</p>
                </div>
                <div class="col-md-4">
                    <h5>Kontak</h5>
                    <p>📧 Email: info@tokobajuku.com</p>
                    <p>📞 Telp: 0812-3456-7890</p>
                </div>
                <div class="col-md-4">
                    <h5>Jam Operasional</h5>
                    <p>Senin - Jumat: 08:00 - 17:00</p>
                    <p>Sabtu - Minggu: 09:00 - 15:00</p>
                </div>
            </div>
            <hr class="bg-white">
            <p class="text-center mb-0">© 2024 TokoBajuKu. All rights reserved.</p>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>