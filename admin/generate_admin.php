<?php
require_once '../config/database.php';
require_admin();

// Hanya super admin yang bisa akses
if ($_SESSION['username'] !== 'admin') {
    $_SESSION['error'] = 'Hanya Super Admin yang bisa mengakses halaman ini!';
    redirect('index.php');
}

// Generate kode admin baru
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'generate_code') {
        // Generate kode unik
        $new_code = 'ADMIN' . date('Ymd') . strtoupper(substr(md5(uniqid()), 0, 6));
        $_SESSION['generated_code'] = $new_code;
        $_SESSION['success'] = "Kode admin baru berhasil digenerate!";
        
    } elseif ($action == 'create_admin') {
        $username = sanitize($_POST['username']);
        $email = sanitize($_POST['email']);
        $password = $_POST['password'];
        $nama_lengkap = sanitize($_POST['nama_lengkap']);
        $admin_code = sanitize($_POST['admin_code']);
        
        // Validasi kode
        if ($admin_code !== ($_SESSION['generated_code'] ?? '')) {
            $_SESSION['error'] = "Kode admin tidak valid!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (username, email, password, nama_lengkap, role) 
                    VALUES ('$username', '$email', '$hashed_password', '$nama_lengkap', 'admin')";
            
            if (mysqli_query($conn, $sql)) {
                $_SESSION['success'] = "Akun admin berhasil dibuat!";
                unset($_SESSION['generated_code']);
            } else {
                $_SESSION['error'] = "Gagal membuat akun: " . mysqli_error($conn);
            }
        }
    }
    
    redirect('generate_admin.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Admin Code - Toko Baju Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .code-box {
            background: linear-gradient(135deg, #2c3e50 0%, #1a2530 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            margin: 20px 0;
            font-family: 'Courier New', monospace;
            border: 2px dashed #3498db;
        }
        
        .code-display {
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 2px;
            background: rgba(255,255,255,0.1);
            padding: 15px;
            border-radius: 10px;
            margin: 15px 0;
        }
        
        .btn-generate {
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: bold;
            font-size: 18px;
        }
        
        .expiry-time {
            background: #f39c12;
            color: white;
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container-fluid">
        <div class="row">
            <?php include 'includes/sidebar.php'; ?>
            
            <div class="col-md-9 py-4">
                <h2><i class="fas fa-key me-2"></i> Generate Kode Admin</h2>
                <p class="text-muted">Halaman ini hanya untuk Super Admin</p>
                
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
                
                <div class="row">
                    <div class="col-md-6">
                        <!-- Generate Code Section -->
                        <div class="code-box">
                            <h4><i class="fas fa-qrcode me-2"></i> Generate Kode Baru</h4>
                            <p>Klik tombol untuk generate kode admin baru:</p>
                            
                            <form method="POST" action="">
                                <input type="hidden" name="action" value="generate_code">
                                <button type="submit" class="btn-generate">
                                    <i class="fas fa-bolt me-2"></i> GENERATE CODE
                                </button>
                            </form>
                            
                            <?php if (isset($_SESSION['generated_code'])): ?>
                            <div class="code-display mt-4">
                                <?php echo $_SESSION['generated_code']; ?>
                            </div>
                            <div class="expiry-time">
                                <i class="fas fa-clock me-1"></i>
                                Kode valid sampai: <?php echo date('H:i', strtotime('+1 hour')); ?>
                            </div>
                            <p class="mt-3">
                                <small>Berikan kode ini kepada calon admin untuk mendaftar di halaman login</small>
                            </p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <!-- Create Admin Section -->
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i> Buat Admin Langsung</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="">
                                    <input type="hidden" name="action" value="create_admin">
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Kode Admin</label>
                                        <input type="text" class="form-control" name="admin_code" 
                                               value="<?php echo $_SESSION['generated_code'] ?? ''; ?>" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Username</label>
                                        <input type="text" class="form-control" name="username" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Nama Lengkap</label>
                                        <input type="text" class="form-control" name="nama_lengkap" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        <input type="password" class="form-control" name="password" required>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="fas fa-save me-2"></i> Buat Akun Admin
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Daftar Admin yang bisa generate kode -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-user-shield me-2"></i> Super Admin</h5>
                    </div>
                    <div class="card-body">
                        <p>Hanya user dengan username berikut yang bisa generate kode admin:</p>
                        <ul>
                            <li><strong>admin</strong> - Super Administrator</li>
                        </ul>
                        <p class="text-muted">
                            <small>
                                <i class="fas fa-info-circle me-1"></i>
                                User lain tidak akan melihat halaman ini
                            </small>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto copy code to clipboard
        function copyToClipboard() {
            const code = document.querySelector('.code-display')?.textContent;
            if (code) {
                navigator.clipboard.writeText(code).then(() => {
                    alert('Kode berhasil disalin ke clipboard!');
                });
            }
        }
        
        // Auto copy when code is displayed
        document.addEventListener('DOMContentLoaded', function() {
            const codeDisplay = document.querySelector('.code-display');
            if (codeDisplay) {
                // Add copy button
                const copyBtn = document.createElement('button');
                copyBtn.type = 'button';
                copyBtn.className = 'btn btn-outline-light btn-sm mt-2';
                copyBtn.innerHTML = '<i class="fas fa-copy me-1"></i> Salin Kode';
                copyBtn.onclick = copyToClipboard;
                codeDisplay.parentElement.appendChild(copyBtn);
            }
        });
    </script>
</body>
</html>