<?php
require_once '../config/database.php';

// Cek apakah ada parameter id
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = 'Produk tidak ditemukan!';
    redirect('index.php');
}

$product_id = intval($_GET['id']); // Pastikan integer

// Ambil data produk
$query = "SELECT * FROM products WHERE id = $product_id";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Produk tidak ditemukan!';
    redirect('index.php');
}

$product = mysqli_fetch_assoc($result);

// Ambil produk terkait
$related_query = "SELECT * FROM products WHERE kategori = '{$product['kategori']}' AND id != $product_id LIMIT 4";
$related_products = mysqli_query($conn, $related_query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['nama']); ?> - Toko Baju Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #e74c3c;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
        }
        
        .product-detail-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .product-image {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            background: white;
            padding: 20px;
        }
        
        .main-image {
            width: 100%;
            height: 500px;
            object-fit: contain;
            border-radius: 10px;
            background: #f8f9fa;
        }
        
        .thumbnail {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.3s;
        }
        
        .thumbnail:hover, .thumbnail.active {
            border-color: var(--secondary);
            transform: scale(1.05);
        }
        
        .product-info {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        
        .product-title {
            color: var(--primary);
            font-weight: bold;
            margin-bottom: 15px;
        }
        
        .product-price {
            color: var(--accent);
            font-size: 32px;
            font-weight: bold;
            margin: 20px 0;
        }
        
        .product-category {
            display: inline-block;
            background: #e3f2fd;
            color: var(--secondary);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            margin-right: 10px;
        }
        
        .stock-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 14px;
        }
        
        .in-stock {
            background: #d4edda;
            color: #155724;
        }
        
        .out-stock {
            background: #f8d7da;
            color: #721c24;
        }
        
        .product-description {
            line-height: 1.8;
            color: #555;
            margin: 20px 0;
        }
        
        .quantity-selector {
            display: flex;
            align-items: center;
            margin: 20px 0;
        }
        
        .quantity-btn {
            width: 40px;
            height: 40px;
            border: 1px solid #ddd;
            background: #f8f9fa;
            font-size: 18px;
            cursor: pointer;
        }
        
        .quantity-input {
            width: 70px;
            height: 40px;
            text-align: center;
            border: 1px solid #ddd;
            border-left: none;
            border-right: none;
            font-size: 16px;
        }
        
        .action-buttons {
            margin: 30px 0;
        }
        
        .btn-add-cart {
            background: linear-gradient(135deg, var(--secondary) 0%, #2980b9 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            font-weight: 600;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .btn-add-cart:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }
        
        .btn-buy-now {
            background: linear-gradient(135deg, #27ae60 0%, #219653 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            font-weight: 600;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .btn-buy-now:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(39, 174, 96, 0.4);
        }
        
        .related-products {
            margin-top: 50px;
        }
        
        .product-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }
        
        .product-card-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .product-specs {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
        }
        
        .spec-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e9ecef;
        }
        
        .spec-item:last-child {
            border-bottom: none;
        }
        
        @media (max-width: 768px) {
            .main-image {
                height: 300px;
            }
            
            .product-title {
                font-size: 24px;
            }
            
            .product-price {
                font-size: 24px;
            }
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
                <a href="index.php" class="nav-link">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Produk
                </a>
            </div>
        </div>
    </nav>
    
    <div class="container py-4">
        <div class="product-detail-container">
            
            <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i>
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../index.php">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="index.php">Produk</a></li>
                    <li class="breadcrumb-item"><a href="index.php?kategori=<?php echo urlencode($product['kategori']); ?>">
                        <?php echo htmlspecialchars($product['kategori']); ?>
                    </a></li>
                    <li class="breadcrumb-item active"><?php echo htmlspecialchars($product['nama']); ?></li>
                </ol>
            </nav>
            
            <div class="row">
                <!-- Product Images -->
                <div class="col-md-6">
                    <div class="product-image mb-4">
                        <img src="../images/<?php echo htmlspecialchars($product['gambar']); ?>" 
                             class="main-image" 
                             id="mainImage"
                             alt="<?php echo htmlspecialchars($product['nama']); ?>"
                             onerror="this.src='../images/default.jpg'">
                    </div>
                    
                    <!-- Thumbnails (jika ada multiple images) -->
                    <div class="d-flex justify-content-center gap-2">
                        <img src="../images/<?php echo htmlspecialchars($product['gambar']); ?>" 
                             class="thumbnail active"
                             onclick="changeImage(this.src)"
                             onerror="this.src='../images/default.jpg'">
                        <!-- Tambahkan thumbnail lain jika ada -->
                    </div>
                </div>
                
                <!-- Product Info -->
                <div class="col-md-6">
                    <div class="product-info">
                        <h1 class="product-title"><?php echo htmlspecialchars($product['nama']); ?></h1>
                        
                        <div class="d-flex align-items-center mb-3">
                            <span class="product-category">
                                <i class="fas fa-tag me-1"></i> <?php echo htmlspecialchars($product['kategori']); ?>
                            </span>
                            <span class="stock-badge <?php echo $product['stok'] > 0 ? 'in-stock' : 'out-stock'; ?>">
                                <i class="fas fa-<?php echo $product['stok'] > 0 ? 'check' : 'times'; ?> me-1"></i>
                                <?php echo $product['stok'] > 0 ? 'Stok Tersedia' : 'Stok Habis'; ?>
                            </span>
                        </div>
                        
                        <div class="product-price" id="productPrice">
                            <?php echo rupiah($product['harga']); ?>
                        </div>
                        
                        <div class="product-description">
                            <h5>Deskripsi Produk:</h5>
                            <p><?php echo nl2br(htmlspecialchars($product['deskripsi'])); ?></p>
                        </div>
                        
                        <!-- Product Specs -->
                        <div class="product-specs">
                            <h6><i class="fas fa-info-circle me-2"></i> Spesifikasi:</h6>
                            <div class="spec-item">
                                <span>Kategori:</span>
                                <span class="fw-bold"><?php echo htmlspecialchars($product['kategori']); ?></span>
                            </div>
                            <div class="spec-item">
                                <span>Stok Tersedia:</span>
                                <span class="fw-bold"><?php echo $product['stok']; ?> pcs</span>
                            </div>
                            <div class="spec-item">
                                <span>Kode Produk:</span>
                                <span class="fw-bold">PROD-<?php echo str_pad($product['id'], 4, '0', STR_PAD_LEFT); ?></span>
                            </div>
                            <div class="spec-item">
                                <span>Ditambahkan:</span>
                                <span class="fw-bold"><?php echo date('d F Y', strtotime($product['created_at'])); ?></span>
                            </div>
                        </div>
                        
                        <?php if($product['stok'] > 0): ?>
                        <!-- Quantity Selector -->
                        <div class="quantity-selector">
                            <label class="me-3 fw-bold">Jumlah:</label>
                            <button type="button" class="quantity-btn" onclick="decreaseQuantity()">-</button>
                            <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo $product['stok']; ?>" class="quantity-input">
                            <button type="button" class="quantity-btn" onclick="increaseQuantity()">+</button>
                            <span class="ms-3 text-muted">Maks: <?php echo $product['stok']; ?> pcs</span>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="action-buttons">
                            <div class="d-grid gap-2">
                                <?php if(isset($_SESSION['user_id'])): ?>
                                <form action="../keranjang/tambah.php" method="POST">
                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                    <input type="hidden" name="quantity" id="quantityValue" value="1">
                                    <button type="submit" class="btn btn-add-cart w-100">
                                        <i class="fas fa-cart-plus me-2"></i> Tambah ke Keranjang
                                    </button>
                                </form>
                                
                                <form action="../checkout/direct.php" method="POST" style="display: none;" id="directBuyForm">
                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                    <input type="hidden" name="quantity" id="directQuantity" value="1">
                                </form>
                                
                                <button type="button" class="btn btn-buy-now w-100" onclick="buyNow()">
                                    <i class="fas fa-bolt me-2"></i> Beli Sekarang
                                </button>
                                <?php else: ?>
                                <a href="../auth/login.php" class="btn btn-primary btn-lg w-100">
                                    <i class="fas fa-sign-in-alt me-2"></i> Login untuk Membeli
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Maaf, produk ini sedang habis. Silakan cek kembali nanti.
                        </div>
                        <?php endif; ?>
                        
                        <!-- Share & Wishlist -->
                        <div class="d-flex justify-content-between mt-4">
                            <div>
                                <small class="text-muted">Bagikan:</small>
                                <a href="#" class="ms-2 text-decoration-none"><i class="fab fa-facebook text-primary"></i></a>
                                <a href="#" class="ms-2 text-decoration-none"><i class="fab fa-twitter text-info"></i></a>
                                <a href="#" class="ms-2 text-decoration-none"><i class="fab fa-whatsapp text-success"></i></a>
                            </div>
                            <?php if(isset($_SESSION['user_id'])): ?>
                            <div>
                                <a href="#" class="text-decoration-none text-danger">
                                    <i class="far fa-heart me-1"></i> Tambah ke Wishlist
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Related Products -->
            <?php if(mysqli_num_rows($related_products) > 0): ?>
            <div class="related-products">
                <h3 class="mb-4">🔥 Produk Terkait Lainnya</h3>
                <div class="row">
                    <?php while($related = mysqli_fetch_assoc($related_products)): ?>
                    <div class="col-md-3">
                        <a href="detail.php?id=<?php echo $related['id']; ?>" class="text-decoration-none">
                            <div class="product-card">
                                <img src="../images/<?php echo htmlspecialchars($related['gambar']); ?>" 
                                     class="product-card-img"
                                     alt="<?php echo htmlspecialchars($related['nama']); ?>"
                                     onerror="this.src='../images/default.jpg'">
                                <div class="p-3">
                                    <h6 class="mb-2"><?php echo htmlspecialchars($related['nama']); ?></h6>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-primary fw-bold"><?php echo rupiah($related['harga']); ?></span>
                                        <span class="badge bg-info"><?php echo $related['kategori']; ?></span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>TokoBajuOnline</h5>
                    <p>Menjual berbagai macam baju dengan kualitas terbaik</p>
                </div>
                <div class="col-md-6 text-end">
                    <p>© 2024 TokoBajuOnline. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Fungsi untuk mengubah gambar utama
        function changeImage(src) {
            document.getElementById('mainImage').src = src;
            
            // Update thumbnail active state
            document.querySelectorAll('.thumbnail').forEach(thumb => {
                thumb.classList.remove('active');
            });
            event.target.classList.add('active');
        }
        
        // Fungsi untuk quantity
        function decreaseQuantity() {
            const input = document.getElementById('quantity');
            if (parseInt(input.value) > 1) {
                input.value = parseInt(input.value) - 1;
                updateQuantity();
            }
        }
        
        function increaseQuantity() {
            const input = document.getElementById('quantity');
            const max = parseInt(input.max);
            if (parseInt(input.value) < max) {
                input.value = parseInt(input.value) + 1;
                updateQuantity();
            }
        }
        
        function updateQuantity() {
            const quantity = document.getElementById('quantity').value;
            document.getElementById('quantityValue').value = quantity;
            document.getElementById('directQuantity').value = quantity;
            
            // Update total price if needed
            // const price = <?php echo $product['harga']; ?>;
            // const total = price * quantity;
            // document.getElementById('productPrice').innerHTML = 'Rp ' + total.toLocaleString('id-ID');
        }
        
        // Validasi input quantity
        document.getElementById('quantity').addEventListener('change', function() {
            const max = parseInt(this.max);
            const min = parseInt(this.min);
            let value = parseInt(this.value);
            
            if (isNaN(value) || value < min) value = min;
            if (value > max) value = max;
            
            this.value = value;
            updateQuantity();
        });
        
        // Fungsi beli sekarang
        function buyNow() {
            const quantity = document.getElementById('quantity').value;
            if (quantity > 0) {
                // Buat form untuk direct checkout
                const form = document.getElementById('directBuyForm');
                
                // Simpan ke cart terlebih dahulu
                const xhr = new XMLHttpRequest();
                xhr.open('POST', '../keranjang/tambah_direct.php', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                xhr.onload = function() {
                    if (this.status === 200) {
                        // Redirect ke checkout
                        form.submit();
                    }
                };
                xhr.send('product_id=<?php echo $product['id']; ?>&quantity=' + quantity);
            }
        }
        
        // Update quantity saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            updateQuantity();
        });
    </script>
</body>
</html>