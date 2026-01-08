<?php
require_once '../config/database.php';
require_admin();

// Aksi: Tambah admin
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_admin'])) {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $nama_lengkap = sanitize($_POST['nama_lengkap']);
    
    // Validasi
    $errors = [];
    
    if (empty($username)) $errors[] = 'Username wajib diisi';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email tidak valid';
    if (strlen($password) < 6) $errors[] = 'Password minimal 6 karakter';
    if (empty($nama_lengkap)) $errors[] = 'Nama lengkap wajib diisi';
    
    // Cek unique
    if (empty($errors)) {
        $check = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");
        if (mysqli_num_rows($check) > 0) $errors[] = 'Username sudah digunakan';
        
        $check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
        if (mysqli_num_rows($check) > 0) $errors[] = 'Email sudah digunakan';
    }
    
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (username, email, password, nama_lengkap, role) 
                VALUES ('$username', '$email', '$hashed_password', '$nama_lengkap', 'admin')";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['success'] = "Admin berhasil ditambahkan!";
        } else {
            $_SESSION['error'] = "Gagal menambahkan admin: " . mysqli_error($conn);
        }
    } else {
        $_SESSION['error'] = implode('<br>', $errors);
    }
    
    redirect('manage_admins.php');
}

// Aksi: Hapus admin (tidak bisa hapus diri sendiri)
if (isset($_GET['delete'])) {
    $admin_id = intval($_GET['delete']);
    
    if ($admin_id != $_SESSION['user_id']) {
        mysqli_query($conn, "DELETE FROM users WHERE id = $admin_id AND role = 'admin'");
        $_SESSION['success'] = "Admin berhasil dihapus!";
    } else {
        $_SESSION['error'] = "Tidak bisa menghapus akun sendiri!";
    }
    
    redirect('manage_admins.php');
}

// Ambil semua admin
$admins = mysqli_query($conn, "SELECT * FROM users WHERE role = 'admin' ORDER BY created_at DESC");

// Hitung jumlah admin
$admin_count = mysqli_num_rows($admins);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Admin - Toko Baju Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #e74c3c;
        }
        
        .admin-management {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .admin-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            border-left: 4px solid var(--secondary);
            transition: all 0.3s;
        }
        
        .admin-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .admin-card.self {
            border-left-color: var(--accent);
            background: #fff3cd;
        }
        
        .admin-avatar {
            width: 60px;
            height: 60px;
            background: var(--secondary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
        }
        
        .btn-add-admin {
            background: linear-gradient(135deg, var(--secondary) 0%, #2980b9 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
        }
        
        .btn-delete-admin {
            background: var(--accent);
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .modal-admin {
            border-radius: 15px;
            border: none;
        }
        
        .modal-header-admin {
            background: linear-gradient(135deg, var(--primary) 0%, #1a2530 100%);
            color: white;
            border-radius: 15px 15px 0 0;
            border: none;
        }
        
        .stats-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .stats-icon {
            font-size: 40px;
            color: var(--secondary);
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                <?php include 'includes/sidebar.php'; ?>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 py-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-user-cog me-2"></i> Kelola Admin</h2>
                    <button class="btn btn-add-admin" data-bs-toggle="modal" data-bs-target="#addAdminModal">
                        <i class="fas fa-user-plus me-2"></i> Tambah Admin
                    </button>
                </div>
                
                <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>
                
                <!-- Statistik -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="stats-card">
                            <div class="stats-icon">
                                <i class="fas fa-users-cog"></i>
                            </div>
                            <h3><?php echo $admin_count; ?></h3>
                            <p>Total Admin</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stats-card">
                            <div class="stats-icon">
                                <i class="fas fa-user-check"></i>
                            </div>
                            <h3><?php echo mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users WHERE role = 'pelanggan'")); ?></h3>
                            <p>Total Pelanggan</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stats-card">
                            <div class="stats-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <h3><?php echo date('H:i'); ?></h3>
                            <p>Waktu Sistem</p>
                        </div>
                    </div>
                </div>
                
                <!-- Daftar Admin -->
                <div class="admin-management">
                    <h4 class="mb-4"><i class="fas fa-list me-2"></i> Daftar Admin</h4>
                    
                    <?php if (mysqli_num_rows($admins) > 0): ?>
                    <div class="row">
                        <?php while($admin = mysqli_fetch_assoc($admins)): 
                            $is_self = ($admin['id'] == $_SESSION['user_id']);
                        ?>
                        <div class="col-md-6">
                            <div class="admin-card <?php echo $is_self ? 'self' : ''; ?>">
                                <div class="d-flex align-items-center">
                                    <div class="admin-avatar me-3">
                                        <?php echo strtoupper(substr($admin['nama_lengkap'], 0, 1)); ?>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1"><?php echo htmlspecialchars($admin['nama_lengkap']); ?>
                                            <?php if ($is_self): ?>
                                            <span class="badge bg-danger ms-2">Anda</span>
                                            <?php endif; ?>
                                        </h5>
                                        <p class="mb-1">
                                            <i class="fas fa-user me-1"></i> 
                                            <?php echo htmlspecialchars($admin['username']); ?>
                                        </p>
                                        <p class="mb-1">
                                            <i class="fas fa-envelope me-1"></i> 
                                            <?php echo htmlspecialchars($admin['email']); ?>
                                        </p>
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i> 
                                            Bergabung: <?php echo date('d/m/Y', strtotime($admin['created_at'])); ?>
                                        </small>
                                    </div>
                                    <div>
                                        <?php if (!$is_self): ?>
                                        <a href="?delete=<?php echo $admin['id']; ?>" 
                                           class="btn-delete-admin"
                                           onclick="return confirm('Hapus admin <?php echo htmlspecialchars($admin['nama_lengkap']); ?>?')">
                                            <i class="fas fa-trash me-1"></i> Hapus
                                        </a>
                                        <?php else: ?>
                                        <span class="badge bg-info">Aktif</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Belum ada admin yang terdaftar.
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Informasi Keamanan -->
                <div class="alert alert-warning">
                    <h5><i class="fas fa-shield-alt me-2"></i> Keamanan Admin</h5>
                    <ul class="mb-0">
                        <li>Pastikan hanya user terpercaya yang menjadi admin</li>
                        <li>Gunakan password yang kuat untuk akun admin</li>
                        <li>Jangan bagikan kredensial login kepada siapapun</li>
                        <li>Monitor aktivitas admin secara berkala</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal Tambah Admin -->
    <div class="modal fade" id="addAdminModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-admin">
                <div class="modal-header modal-header-admin">
                    <h5 class="modal-title">
                        <i class="fas fa-user-plus me-2"></i> Tambah Admin Baru
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Username <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="username" 
                                   placeholder="Masukkan username" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="email" 
                                   placeholder="contoh@email.com" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama_lengkap" 
                                   placeholder="Masukkan nama lengkap" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Password <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" name="password" 
                                   id="modalPassword" placeholder="Minimal 6 karakter" required>
                            <div class="form-text">Password akan di-hash secara otomatis</div>
                        </div>
                        
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="confirmAdd" required>
                            <label class="form-check-label" for="confirmAdd">
                                Saya yakin user ini berwenang untuk menjadi admin
                            </label>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" name="add_admin" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i> Simpan Admin
                            </button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                Batal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Generate password otomatis
        function generatePassword() {
            const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*';
            let password = '';
            for (let i = 0; i < 12; i++) {
                password += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            document.getElementById('modalPassword').value = password;
            
            // Show password briefly
            const input = document.getElementById('modalPassword');
            input.type = 'text';
            setTimeout(() => { input.type = 'password'; }, 1000);
        }
        
        // Add generate password button
        document.addEventListener('DOMContentLoaded', function() {
            const passwordField = document.getElementById('modalPassword');
            if (passwordField) {
                const parent = passwordField.parentElement;
                const generateBtn = document.createElement('button');
                generateBtn.type = 'button';
                generateBtn.className = 'btn btn-sm btn-outline-secondary mt-2';
                generateBtn.innerHTML = '<i class="fas fa-random me-1"></i> Generate Password';
                generateBtn.onclick = generatePassword;
                parent.appendChild(generateBtn);
            }
        });
    </script>
</body>
</html>