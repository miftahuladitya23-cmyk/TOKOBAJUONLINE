<?php
require_once '../config/database.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = 'Silakan login terlebih dahulu';
    redirect('../auth/login.php');
}

$user_id = $_SESSION['user_id'];

// Cek apakah keranjang kosong
$cart_check = mysqli_query($conn, "SELECT COUNT(*) as total FROM cart WHERE user_id = $user_id");
$cart_row = mysqli_fetch_array($cart_check);
$cart_total = $cart_row[0];

if ($cart_total == 0) {
    $_SESSION['error'] = 'Keranjang belanja kosong!';
    redirect('../keranjang/index.php');
}

// Ambil data user
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");
$user = mysqli_fetch_assoc($user_query);

// Ambil data keranjang
$cart_query = mysqli_query($conn, 
    "SELECT c.*, p.nama, p.harga, p.stok, p.gambar
     FROM cart c 
     JOIN products p ON c.product_id = p.id 
     WHERE c.user_id = $user_id");

// Hitung total
$total_harga = 0;
$cart_items = [];
while ($item = mysqli_fetch_assoc($cart_query)) {
    $subtotal = $item['harga'] * $item['quantity'];
    $total_harga += $subtotal;
    $cart_items[] = $item;
}

// Proses checkout
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $alamat = sanitize($_POST['alamat']);
    $no_hp = sanitize($_POST['no_hp']);
    $metode_pembayaran = sanitize($_POST['metode_pembayaran']);
    
    if (empty($alamat) || empty($no_hp) || empty($metode_pembayaran)) {
        $_SESSION['error'] = 'Semua field wajib diisi!';
    } else {
        // Mulai transaksi
        mysqli_begin_transaction($conn);
        
        try {
            // Update data user
            mysqli_query($conn, "UPDATE users SET alamat = '$alamat', no_hp = '$no_hp' WHERE id = $user_id");
            
            // Generate order code
            $order_code = 'ORD' . date('Ymd') . strtoupper(substr(uniqid(), -6));
            
            // Buat pesanan
            $order_sql = "INSERT INTO orders (order_code, user_id, total_harga, metode_pembayaran, alamat_pengiriman) 
                         VALUES ('$order_code', $user_id, $total_harga, '$metode_pembayaran', '$alamat')";
            
            if (mysqli_query($conn, $order_sql)) {
                $order_id = mysqli_insert_id($conn);
                
                // Tambah order items
                foreach ($cart_items as $item) {
                    $product_id = $item['product_id'];
                    $quantity = $item['quantity'];
                    $harga = $item['harga'];
                    
                    // Insert order item
                    mysqli_query($conn, 
                        "INSERT INTO order_items (order_id, product_id, quantity, harga) 
                         VALUES ($order_id, $product_id, $quantity, $harga)");
                    
                    // Update stok
                    mysqli_query($conn, 
                        "UPDATE products SET stok = stok - $quantity WHERE id = $product_id");
                }
                
                // Kosongkan keranjang
                mysqli_query($conn, "DELETE FROM cart WHERE user_id = $user_id");
                
                // Commit transaksi
                mysqli_commit($conn);
                
                // Success message
                $_SESSION['success'] = "✅ Pesanan berhasil dibuat!<br>
                                      Kode Pesanan: <strong>$order_code</strong><br>
                                      Total: <strong>" . rupiah($total_harga) . "</strong>";
                
                redirect('../index.php');
                
            } else {
                throw new Exception("Gagal membuat pesanan: " . mysqli_error($conn));
            }
            
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $_SESSION['error'] = "Terjadi kesalahan: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Toko Baju Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
        .checkout-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .checkout-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border: none;
        }
        .checkout-header {
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .checkout-header h4 {
            color: #2c3e50;
            font-weight: bold;
        }
        .product-item {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .total-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
        }
        .btn-checkout {
            background: linear-gradient(135deg, #27ae60 0%, #219653 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s;
        }
        .btn-checkout:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(39, 174, 96, 0.4);
            color: white;
        }
        .product-image-small {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }
        .payment-method {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .payment-method:hover {
            border-color: #3498db;
            background: #f8f9fa;
        }
        .payment-method.selected {
            border-color: #3498db;
            background: #e3f2fd;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
        <div class="container">
            <a class="navbar-brand" href="../index.php">
                <i class="fas fa-tshirt me-2"></i>
                <strong>TokoBaju</strong>Online
            </a>
            <div class="navbar-nav">
                <a href="../keranjang/index.php" class="nav-link">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Keranjang
                </a>
            </div>
        </div>
    </nav>
    
    <div class="container py-4">
        <div class="checkout-container">
            <h1 class="mb-4 text-center">💰 Checkout</h1>
            
            <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="row">
                    <!-- Data Pengiriman -->
                    <div class="col-md-8">
                        <div class="checkout-card">
                            <div class="checkout-header">
                                <h4><i class="fas fa-truck me-2"></i> Data Pengiriman</h4>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Nama Lengkap</label>
                                    <input type="text" class="form-control" 
                                           value="<?php echo htmlspecialchars($user['nama_lengkap']); ?>" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Email</label>
                                    <input type="email" class="form-control" 
                                           value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Alamat Lengkap <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="alamat" rows="3" required 
                                          placeholder="Masukkan alamat lengkap termasuk nomor rumah, RT/RW, kelurahan, kecamatan, kota, dan kode pos"><?php 
                                    echo isset($user['alamat']) ? htmlspecialchars($user['alamat']) : ''; 
                                ?></textarea>
                                <small class="text-muted">Wajib diisi untuk pengiriman barang</small>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Nomor HP/WhatsApp <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="no_hp" 
                                           value="<?php echo isset($user['no_hp']) ? htmlspecialchars($user['no_hp']) : ''; ?>" 
                                           placeholder="Contoh: 081234567890" required>
                                    <small class="text-muted">Untuk konfirmasi pengiriman</small>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Metode Pembayaran <span class="text-danger">*</span></label>
                                    <div id="payment-methods">
                                        <div class="payment-method" onclick="selectPayment('transfer_bank')">
                                            <input type="radio" name="metode_pembayaran" value="transfer_bank" id="bank" style="display: none;" required>
                                            <label for="bank" style="cursor: pointer; width: 100%;">
                                                <i class="fas fa-university me-2"></i> Transfer Bank
                                            </label>
                                        </div>
                                        <div class="payment-method" onclick="selectPayment('cod')">
                                            <input type="radio" name="metode_pembayaran" value="cod" id="cod" style="display: none;">
                                            <label for="cod" style="cursor: pointer; width: 100%;">
                                                <i class="fas fa-money-bill-wave me-2"></i> Cash on Delivery (COD)
                                            </label>
                                        </div>
                                        <div class="payment-method" onclick="selectPayment('e_wallet')">
                                            <input type="radio" name="metode_pembayaran" value="e_wallet" id="ewallet" style="display: none;">
                                            <label for="ewallet" style="cursor: pointer; width: 100%;">
                                                <i class="fas fa-mobile-alt me-2"></i> E-Wallet (OVO/GoPay/DANA)
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" id="terms" required>
                                <label class="form-check-label" for="terms">
                                    Saya menyetujui <a href="#termsModal" data-bs-toggle="modal">syarat dan ketentuan</a> yang berlaku
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Ringkasan Pesanan -->
                    <div class="col-md-4">
                        <div class="checkout-card sticky-top" style="top: 20px;">
                            <div class="checkout-header">
                                <h4><i class="fas fa-receipt me-2"></i> Ringkasan Pesanan</h4>
                            </div>
                            
                            <div class="mb-3">
                                <h6>Produk yang dibeli:</h6>
                                <?php foreach ($cart_items as $item): ?>
                                <div class="product-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center">
                                            <img src="../images/<?php echo htmlspecialchars($item['gambar']); ?>" 
                                                 class="product-image-small me-3"
                                                 onerror="this.src='../images/default.jpg'">
                                            <div>
                                                <small class="d-block fw-bold"><?php echo htmlspecialchars($item['nama']); ?></small>
                                                <small class="text-muted"><?php echo $item['quantity']; ?> x <?php echo rupiah($item['harga']); ?></small>
                                            </div>
                                        </div>
                                        <small class="fw-bold"><?php echo rupiah($item['harga'] * $item['quantity']); ?></small>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <div class="total-section">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal:</span>
                                    <span><?php echo rupiah($total_harga); ?></span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Biaya Pengiriman:</span>
                                    <span class="text-success">Gratis</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Biaya Layanan:</span>
                                    <span>Rp 0</span>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <h5 class="mb-0">Total:</h5>
                                    <h4 class="mb-0 text-primary"><?php echo rupiah($total_harga); ?></h4>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" class="btn btn-checkout">
                                    <i class="fas fa-check-circle me-2"></i> Selesaikan Pesanan
                                </button>
                                <a href="../keranjang/index.php" class="btn btn-outline-secondary">
                                    <i class="fas fa-edit me-2"></i> Edit Keranjang
                                </a>
                            </div>
                            
                            <div class="alert alert-info mt-3">
                                <i class="fas fa-info-circle me-2"></i>
                                <small>Pesanan akan diproses dalam 1x24 jam setelah pembayaran dikonfirmasi.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Modal Syarat dan Ketentuan -->
    <div class="modal fade" id="termsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Syarat dan Ketentuan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <h6>1. Ketentuan Umum</h6>
                    <p>Dengan melakukan checkout, Anda menyetujui semua syarat dan ketentuan yang berlaku.</p>
                    
                    <h6>2. Harga dan Pembayaran</h6>
                    <p>Harga yang tertera sudah termasuk PPN. Pembayaran harus dilakukan dalam waktu 24 jam setelah pemesanan.</p>
                    
                    <h6>3. Pengiriman</h6>
                    <p>Pengiriman dilakukan dalam waktu 1-3 hari kerja setelah pembayaran dikonfirmasi.</p>
                    
                    <h6>4. Pengembalian dan Penukaran</h6>
                    <p>Produk dapat dikembalikan dalam waktu 7 hari dengan syarat tag masih terpasang dan kondisi baru.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">© 2024 TokoBajuOnline. All rights reserved.</p>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Fungsi untuk memilih metode pembayaran
        function selectPayment(method) {
            // Hapus selected class dari semua
            document.querySelectorAll('.payment-method').forEach(el => {
                el.classList.remove('selected');
            });
            
            // Tambah selected class ke yang dipilih
            event.currentTarget.classList.add('selected');
            
            // Set radio button value
            document.querySelector('input[name="metode_pembayaran"][value="' + method + '"]').checked = true;
        }
        
        // Validasi form sebelum submit
        document.querySelector('form').addEventListener('submit', function(e) {
            const terms = document.getElementById('terms');
            if (!terms.checked) {
                e.preventDefault();
                alert('Anda harus menyetujui syarat dan ketentuan terlebih dahulu.');
                return false;
            }
            
            const paymentMethod = document.querySelector('input[name="metode_pembayaran"]:checked');
            if (!paymentMethod) {
                e.preventDefault();
                alert('Pilih metode pembayaran terlebih dahulu.');
                return false;
            }
            
            return true;
        });
    </script>
</body>
</html>