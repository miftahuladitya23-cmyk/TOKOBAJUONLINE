<?php
require_once '../config/database.php';

// CEK ADMIN DENGAN CARA YANG BENAR
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = 'Silakan login terlebih dahulu';
    redirect('../auth/login.php');
}

// Ambil data user dari database untuk memastikan role benar
$user_id = $_SESSION['user_id'];
$user_query = mysqli_query($conn, "SELECT role FROM users WHERE id = $user_id");
$user_data = mysqli_fetch_assoc($user_query);

if (!$user_data || $user_data['role'] != 'admin') {
    $_SESSION['error'] = 'Akses ditolak. Hanya untuk admin.';
    redirect('../index.php');
}

// Jika sampai sini, user adalah admin
// Hitung statistik
$total_produk = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) FROM products"))[0];
$total_pesanan = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) FROM orders"))[0];
$total_pelanggan = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) FROM users WHERE role='pelanggan'"))[0];
$total_pendapatan = mysqli_fetch_array(mysqli_query($conn, "SELECT COALESCE(SUM(total_harga), 0) FROM orders WHERE status='selesai'"))[0];

// Ambil pesanan terbaru
$recent_orders = mysqli_query($conn, 
    "SELECT o.*, u.nama_lengkap 
     FROM orders o 
     JOIN users u ON o.user_id = u.id 
     ORDER BY o.created_at DESC 
     LIMIT 5");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Toko Baju Online</title>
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
            background-color: #f8f9fa;
        }
        
        .sidebar {
            background: linear-gradient(135deg, var(--primary) 0%, #1a2530 100%);
            color: white;
            min-height: 100vh;
            position: fixed;
            width: 250px;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        
        .main-content {
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
        }
        
        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-header h4 {
            margin: 0;
            color: white;
        }
        
        .sidebar-menu {
            padding: 20px 0;
        }
        
        .sidebar-menu a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            border-left: 4px solid transparent;
            transition: all 0.3s;
        }
        
        .sidebar-menu a:hover {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left-color: var(--secondary);
        }
        
        .sidebar-menu a.active {
            background: rgba(52, 152, 219, 0.2);
            color: white;
            border-left-color: var(--secondary);
        }
        
        .sidebar-menu a i {
            width: 20px;
            margin-right: 10px;
        }
        
        .stats-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            margin-bottom: 20px;
            border-top: 4px solid var(--secondary);
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
        }
        
        .stats-icon {
            font-size: 40px;
            color: var(--secondary);
            margin-bottom: 15px;
        }
        
        .stats-card h3 {
            font-size: 28px;
            color: var(--primary);
            margin: 10px 0;
        }
        
        .stats-card p {
            color: #7f8c8d;
            margin: 0;
        }
        
        .table-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .admin-header {
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .badge-status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .badge-pending { background: #f39c12; color: white; }
        .badge-diproses { background: #3498db; color: white; }
        .badge-dikirim { background: #9b59b6; color: white; }
        .badge-selesai { background: #27ae60; color: white; }
        .badge-dibatalkan { background: #e74c3c; color: white; }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                min-height: auto;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h4><i class="fas fa-crown me-2"></i> Admin Panel</h4>
            <small class="text-muted">Welcome, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></small>
        </div>
        
        <div class="sidebar-menu">
            <a href="index.php" class="active">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="produk.php">
                <i class="fas fa-box"></i> Kelola Produk
            </a>
            <a href="pesanan.php">
                <i class="fas fa-shopping-cart"></i> Kelola Pesanan
            </a>
            <a href="users.php">
                <i class="fas fa-users"></i> Kelola User
            </a>
            <hr style="border-color: rgba(255,255,255,0.1); margin: 20px;">
            <a href="../index.php">
                <i class="fas fa-home"></i> Ke Beranda
            </a>
            <a href="../auth/logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="admin-header">
            <h2 class="mb-0">Dashboard Admin</h2>
            <div>
                <span class="badge bg-primary">Role: <?php echo $_SESSION['role']; ?></span>
                <span class="badge bg-secondary">ID: <?php echo $_SESSION['user_id']; ?></span>
            </div>
        </div>
        
        <!-- Pesan -->
        <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i>
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <!-- Statistik -->
        <div class="row">
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-tshirt"></i>
                    </div>
                    <h3><?php echo $total_produk; ?></h3>
                    <p>Total Produk</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <h3><?php echo $total_pesanan; ?></h3>
                    <p>Total Pesanan</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3><?php echo $total_pelanggan; ?></h3>
                    <p>Total Pelanggan</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <h3><?php echo rupiah($total_pendapatan); ?></h3>
                    <p>Total Pendapatan</p>
                </div>
            </div>
        </div>
        
        <!-- Pesanan Terbaru -->
        <div class="table-container mt-4">
            <h4 class="mb-3"><i class="fas fa-clock me-2"></i> Pesanan Terbaru</h4>
            
            <?php if(mysqli_num_rows($recent_orders) > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Kode Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($order = mysqli_fetch_assoc($recent_orders)): ?>
                        <tr>
                            <td><strong><?php echo $order['order_code']; ?></strong></td>
                            <td><?php echo htmlspecialchars($order['nama_lengkap']); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                            <td><?php echo rupiah($order['total_harga']); ?></td>
                            <td>
                                <?php
                                $status_class = [
                                    'pending' => 'badge-pending',
                                    'diproses' => 'badge-diproses',
                                    'dikirim' => 'badge-dikirim',
                                    'selesai' => 'badge-selesai',
                                    'dibatalkan' => 'badge-dibatalkan'
                                ];
                                $status = $order['status'];
                                ?>
                                <span class="badge-status <?php echo $status_class[$status]; ?>">
                                    <?php echo ucfirst($status); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                Belum ada pesanan yang masuk.
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Quick Actions -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="table-container">
                    <h5><i class="fas fa-bolt me-2"></i> Quick Actions</h5>
                    <div class="d-grid gap-2">
                        <a href="produk.php?action=tambah" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i> Tambah Produk Baru
                        </a>
                        <a href="pesanan.php" class="btn btn-success">
                            <i class="fas fa-eye me-2"></i> Lihat Semua Pesanan
                        </a>
                        <a href="users.php" class="btn btn-info">
                            <i class="fas fa-user-plus me-2"></i> Kelola Pengguna
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="table-container">
                    <h5><i class="fas fa-chart-line me-2"></i> System Info</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-server me-2"></i> Database: <?php echo DB_NAME; ?></li>
                        <li><i class="fas fa-user me-2"></i> Admin Logged: <?php echo $_SESSION['username']; ?></li>
                        <li><i class="fas fa-clock me-2"></i> Login Time: <?php echo date('H:i:s'); ?></li>
                        <li><i class="fas fa-calendar me-2"></i> Date: <?php echo date('d F Y'); ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto refresh setiap 30 detik
        setTimeout(function() {
            location.reload();
        }, 30000);
        
        // Animasi untuk stats cards
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.stats-card');
            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
</body>
</html>