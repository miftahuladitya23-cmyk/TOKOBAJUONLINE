<?php
session_start();
require_once '../config/database.php';

// Cek login
if(!isset($_SESSION['user_id'])) {
    $_SESSION['message'] = 'Silakan login terlebih dahulu';
    $_SESSION['message_type'] = 'warning';
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil data keranjang
$query = "SELECT c.*, p.nama, p.harga, p.gambar, p.stok 
          FROM cart c 
          JOIN products p ON c.product_id = p.id 
          WHERE c.user_id = $user_id 
          ORDER BY c.created_at DESC";
$result = mysqli_query($conn, $query);

// Hitung total
$total = 0;
$items = [];
while($item = mysqli_fetch_assoc($result)) {
    $subtotal = $item['harga'] * $item['quantity'];
    $total += $subtotal;
    $items[] = $item;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Baju Online - Keranjang Belanja</title>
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
                        <a class="nav-link" href="../produk/index.php">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">
                            🛒 Keranjang 
                            <?php if(count($items) > 0): ?>
                                <span class="badge bg-danger"><?php echo count($items); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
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
                </ul>
            </div>
        </div>
    </nav>
    
    <div class="container mt-4">
        <h1 class="mb-4">🛒 Keranjang Belanja</h1>
        
        <?php
        if(isset($_SESSION['message'])) {
            $type = $_SESSION['message_type'] ?? 'info';
            echo '<div class="alert alert-' . $type . '">' . $_SESSION['message'] . '</div>';
            unset($_SESSION['message']);
            unset($_SESSION['message_type']);
        }
        ?>
        
        <?php if(count($items) > 0): ?>
        <form action="update.php" method="POST">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-primary">
                        <tr>
                            <th width="50px">No</th>
                            <th>Produk</th>
                            <th width="120px">Harga</th>
                            <th width="150px">Jumlah</th>
                            <th width="120px">Subtotal</th>
                            <th width="100px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($items as $index => $item): 
                            $subtotal = $item['harga'] * $item['quantity'];
                        ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="../images/<?php echo $item['gambar'] ?: 'default.jpg'; ?>" 
                                         class="img-thumbnail me-3" 
                                         style="width: 80px; height: 80px; object-fit: cover;">
                                    <div>
                                        <h6 class="mb-1"><?php echo htmlspecialchars($item['nama']); ?></h6>
                                        <small class="text-muted">Stok: <?php echo $item['stok']; ?></small><br>
                                        <small class="text-muted">ID: <?php echo $item['product_id']; ?></small>
                                    </div>
                                </div>
                            </td>
                            <td class="align-middle">
                                <strong>Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></strong>
                            </td>
                            <td class="align-middle">
                                <div class="input-group">
                                    <input type="number" 
                                           name="quantity[<?php echo $item['id']; ?>]" 
                                           value="<?php echo $item['quantity']; ?>" 
                                           min="1" 
                                           max="<?php echo $item['stok']; ?>"
                                           class="form-control text-center"
                                           style="width: 70px;">
                                </div>
                            </td>
                            <td class="align-middle">
                                <strong class="text-primary">Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></strong>
                            </td>
                            <td class="align-middle">
                                <a href="hapus.php?id=<?php echo $item['id']; ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus produk ini dari keranjang?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-secondary">
                        <tr>
                            <td colspan="4" class="text-end"><h5 class="mb-0">Total Belanja:</h5></td>
                            <td colspan="2">
                                <h4 class="text-primary mb-0">Rp <?php echo number_format($total, 0, ',', '.'); ?></h4>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
            <div class="d-flex justify-content-between mt-4">
                <a href="../produk/index.php" class="btn btn-outline-primary">
                    ← Lanjut Belanja
                </a>
                <div>
                    <button type="submit" name="update_cart" class="btn btn-warning me-2">
                        🔄 Update Keranjang
                    </button>
                    <a href="../checkout/index.php" class="btn btn-success">
                        🛍️ Checkout Sekarang
                    </a>
                </div>
            </div>
        </form>
        <?php else: ?>
        <div class="text-center py-5">
            <div class="display-1 mb-4">🛒</div>
            <h3>Keranjang belanja Anda kosong</h3>
            <p class="text-muted mb-4">Tambahkan beberapa produk ke keranjang belanja Anda</p>
            <a href="../produk/index.php" class="btn btn-primary btn-lg">Mulai Belanja</a>
        </div>
        <?php endif; ?>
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