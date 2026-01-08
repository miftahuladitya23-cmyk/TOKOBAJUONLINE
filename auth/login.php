<?php
require_once '../config/database.php';

// Jika sudah login, redirect
if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
        redirect('../admin/index.php');
    } else {
        redirect('../index.php');
    }
}

$error = '';
$success = '';
$show_admin_register = false;

// Toggle untuk form register admin (hanya bisa diakses dengan kode khusus)
if (isset($_GET['admin_register']) && $_GET['admin_register'] == 'secret123') {
    $show_admin_register = true;
}

// Proses login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Cek apakah ini login biasa atau register admin
    if (isset($_POST['register_admin'])) {
        // ============================================
        // PROSES REGISTER ADMIN
        // ============================================
        $username = sanitize($_POST['username']);
        $email = sanitize($_POST['email']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        $nama_lengkap = sanitize($_POST['nama_lengkap']);
        $admin_code = sanitize($_POST['admin_code']);
        
        // Validasi kode admin (harus: ADMIN2024)
        if ($admin_code !== 'ADMIN2024') {
            $error = "Kode admin tidak valid!";
        } else {
            // Validasi form
            $errors = [];
            
            if (empty($username)) {
                $errors[] = 'Username wajib diisi';
            }
            
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Email tidak valid';
            }
            
            if (strlen($password) < 6) {
                $errors[] = 'Password minimal 6 karakter';
            }
            
            if ($password !== $confirm_password) {
                $errors[] = 'Password tidak cocok';
            }
            
            if (empty($nama_lengkap)) {
                $errors[] = 'Nama lengkap wajib diisi';
            }
            
            // Cek username unique
            if (empty($errors)) {
                $check_user = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");
                if (mysqli_num_rows($check_user) > 0) {
                    $errors[] = 'Username sudah digunakan';
                }
                
                // Cek email unique
                $check_email = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
                if (mysqli_num_rows($check_email) > 0) {
                    $errors[] = 'Email sudah digunakan';
                }
            }
            
            if (empty($errors)) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                $sql = "INSERT INTO users (username, email, password, nama_lengkap, role) 
                        VALUES ('$username', '$email', '$hashed_password', '$nama_lengkap', 'admin')";
                
                if (mysqli_query($conn, $sql)) {
                    $success = "✅ Akun admin berhasil dibuat!<br>
                               Username: <strong>$username</strong><br>
                               Password: <strong>$password</strong><br>
                               <small>Simpan informasi ini dengan aman!</small>";
                    $show_admin_register = false; // Kembali ke form login
                } else {
                    $error = "Gagal membuat akun: " . mysqli_error($conn);
                }
            } else {
                $error = implode('<br>', $errors);
            }
        }
    } else {
        // ============================================
        // PROSES LOGIN BIASA
        // ============================================
        $username = sanitize($_POST['username']);
        $password = $_POST['password'];
        
        // Query untuk mencari user
        $sql = "SELECT * FROM users WHERE username = '$username' OR email = '$username' LIMIT 1";
        $result = mysqli_query($conn, $sql);
        
        if ($result && mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);
            
            // Verifikasi password
            if (password_verify($password, $user['password'])) {
                // Set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                $_SESSION['role'] = $user['role'];
                
                // Set success message
                $_SESSION['success'] = "Login berhasil! Selamat datang " . $user['nama_lengkap'];
                
                // Redirect berdasarkan role
                if ($user['role'] == 'admin') {
                    redirect('../admin/index.php');
                } else {
                    redirect('../index.php');
                }
            } else {
                $error = "Password salah!";
            }
        } else {
            $error = "Username atau email tidak ditemukan!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $show_admin_register ? 'Register Admin' : 'Login'; ?> - Toko Baju Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #e74c3c;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 20px;
        }
        
        .auth-container {
            max-width: 500px;
            width: 100%;
            margin: 0 auto;
        }
        
        .auth-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            position: relative;
            overflow: hidden;
        }
        
        .auth-header {
            text-align: center;
            margin-bottom: 30px;
            position: relative;
        }
        
        .auth-icon {
            font-size: 50px;
            color: var(--secondary);
            margin-bottom: 15px;
            display: block;
        }
        
        .auth-title {
            color: var(--primary);
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .auth-subtitle {
            color: #7f8c8d;
            margin-bottom: 30px;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 8px;
        }
        
        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }
        
        .btn-auth {
            background: linear-gradient(135deg, var(--secondary) 0%, #2980b9 100%);
            color: white;
            border: none;
            padding: 14px;
            font-weight: 600;
            width: 100%;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s;
            margin-top: 10px;
        }
        
        .btn-auth:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .btn-register-admin {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
        }
        
        .btn-back-to-login {
            background: linear-gradient(135deg, #95a5a6 0%, #7f8c8d 100%);
        }
        
        .admin-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: var(--accent);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .test-accounts {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-top: 30px;
        }
        
        .password-strength {
            height: 5px;
            border-radius: 3px;
            margin-top: 5px;
            transition: all 0.3s;
        }
        
        .weak { background: #e74c3c; width: 30%; }
        .medium { background: #f39c12; width: 60%; }
        .strong { background: #27ae60; width: 100%; }
        
        .toggle-form {
            text-align: center;
            margin-top: 20px;
        }
        
        .toggle-form a {
            color: var(--secondary);
            text-decoration: none;
            font-weight: 600;
        }
        
        .toggle-form a:hover {
            text-decoration: underline;
        }
        
        .form-note {
            font-size: 12px;
            color: #7f8c8d;
            margin-top: 5px;
        }
        
        .admin-warning {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
            padding: 10px;
            border-radius: 5px;
            font-size: 14px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="auth-container">
            <div class="auth-card">
                <?php if ($show_admin_register): ?>
                <div class="admin-badge">
                    <i class="fas fa-crown me-1"></i> ADMIN REGISTER
                </div>
                <?php endif; ?>
                
                <div class="auth-header">
                    <?php if ($show_admin_register): ?>
                    <span class="auth-icon">👑</span>
                    <h2 class="auth-title">Register Admin Baru</h2>
                    <p class="auth-subtitle">Buat akun admin baru untuk sistem</p>
                    <?php else: ?>
                    <span class="auth-icon">🔐</span>
                    <h2 class="auth-title">Login</h2>
                    <p class="auth-subtitle">Masuk ke akun Anda</p>
                    <?php endif; ?>
                </div>
                
                <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?php echo $error; ?>
                </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php echo $success; ?>
                </div>
                <?php endif; ?>
                
                <?php if ($show_admin_register): ?>
                <!-- ============================================
                     FORM REGISTER ADMIN
                ============================================= -->
                <form method="POST" action="">
                    <input type="hidden" name="register_admin" value="1">
                    
                    <div class="admin-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>PERINGATAN:</strong> Hanya untuk user yang berwenang!
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Kode Admin <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" name="admin_code" 
                               placeholder="Masukkan kode admin" required>
                        <div class="form-note">Kode: <strong>ADMIN2024</strong></div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Username <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="username" 
                                   placeholder="Masukkan username" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="email" 
                                   placeholder="contoh@email.com" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="nama_lengkap" 
                               placeholder="Masukkan nama lengkap" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" name="password" 
                                   id="password" placeholder="Minimal 6 karakter" required>
                            <div class="password-strength" id="password-strength"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" name="confirm_password" 
                                   id="confirm_password" placeholder="Ulangi password" required>
                            <div id="password-match" class="form-note"></div>
                        </div>
                    </div>
                    
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="admin_terms" required>
                        <label class="form-check-label" for="admin_terms">
                            Saya menyetujui bahwa saya berwenang untuk membuat akun admin
                        </label>
                    </div>
                    
                    <button type="submit" class="btn-auth btn-register-admin">
                        <i class="fas fa-user-plus me-2"></i> Buat Akun Admin
                    </button>
                    
                    <div class="toggle-form">
                        <a href="login.php"><i class="fas fa-arrow-left me-1"></i> Kembali ke Login</a>
                    </div>
                </form>
                
                <?php else: ?>
                <!-- ============================================
                     FORM LOGIN BIASA
                ============================================= -->
                <form method="POST" action="">
                    <div class="mb-4">
                        <label class="form-label">Username atau Email</label>
                        <input type="text" class="form-control" name="username" 
                               placeholder="Masukkan username atau email" required autofocus>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" 
                               placeholder="Masukkan password" required>
                        <div class="text-end mt-2">
                            <a href="#" class="text-decoration-none" style="font-size: 14px;">
                                <i class="fas fa-key me-1"></i> Lupa Password?
                            </a>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-auth">
                        <i class="fas fa-sign-in-alt me-2"></i> LOGIN
                    </button>
                    
                    <div class="toggle-form">
                        <p>Belum punya akun? <a href="register.php">Daftar sebagai Pelanggan</a></p>
                        <p class="mt-2">
                            <small>Untuk mendaftar sebagai admin, hubungi super admin atau</small><br>
                            <a href="?admin_register=secret123" class="text-danger fw-bold">
                                <i class="fas fa-crown me-1"></i> Klik di sini dengan kode khusus
                            </a>
                        </p>
                    </div>
                </form>
                
                <div class="test-accounts">
                    <h6><i class="fas fa-vial me-2"></i> Akun Testing:</h6>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <small class="d-block text-muted">Admin Accounts:</small>
                                <small><strong>admin</strong> / admin123</small><br>
                                <small><strong>manager</strong> / manager123</small><br>
                                <small><strong>owner</strong> / owner123</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <small class="d-block text-muted">Regular User:</small>
                                <small><strong>user1</strong> / user123</small><br>
                                <small><strong>user2</strong> / user123</small>
                            </div>
                        </div>
                    </div>
                    <small class="text-muted d-block mt-2">
                        <i class="fas fa-info-circle me-1"></i>
                        Register user biasa di halaman <a href="register.php">Register</a>
                    </small>
                </div>
                
                <div class="text-center mt-4">
                    <a href="../index.php" class="text-decoration-none">
                        <i class="fas fa-home me-1"></i> Kembali ke Beranda
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password strength checker
        document.getElementById('password')?.addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('password-strength');
            
            if (!strengthBar) return;
            
            let strength = 'weak';
            let width = '30%';
            let color = '#e74c3c';
            
            if (password.length >= 8) {
                strength = 'medium';
                width = '60%';
                color = '#f39c12';
            }
            
            if (password.length >= 10 && /[A-Z]/.test(password) && /[0-9]/.test(password) && /[^A-Za-z0-9]/.test(password)) {
                strength = 'strong';
                width = '100%';
                color = '#27ae60';
            }
            
            strengthBar.className = 'password-strength ' + strength;
            strengthBar.style.backgroundColor = color;
            strengthBar.style.width = width;
        });
        
        // Password match checker
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('confirm_password');
        const matchText = document.getElementById('password-match');
        
        if (passwordInput && confirmInput && matchText) {
            function checkPasswordMatch() {
                if (passwordInput.value && confirmInput.value) {
                    if (passwordInput.value === confirmInput.value) {
                        matchText.innerHTML = '<span style="color: #27ae60;"><i class="fas fa-check me-1"></i> Password cocok</span>';
                    } else {
                        matchText.innerHTML = '<span style="color: #e74c3c;"><i class="fas fa-times me-1"></i> Password tidak cocok</span>';
                    }
                } else {
                    matchText.innerHTML = '';
                }
            }
            
            passwordInput.addEventListener('input', checkPasswordMatch);
            confirmInput.addEventListener('input', checkPasswordMatch);
        }
        
        // Form validation
        document.querySelector('form')?.addEventListener('submit', function(e) {
            if (document.getElementById('admin_terms') && !document.getElementById('admin_terms').checked) {
                e.preventDefault();
                alert('Anda harus menyetujui persyaratan untuk membuat akun admin!');
                return false;
            }
            
            const password = document.getElementById('password')?.value;
            const confirmPassword = document.getElementById('confirm_password')?.value;
            
            if (password && confirmPassword && password !== confirmPassword) {
                e.preventDefault();
                alert('Password tidak cocok!');
                return false;
            }
            
            return true;
        });
        
        // Auto focus pada input pertama
        document.addEventListener('DOMContentLoaded', function() {
            const firstInput = document.querySelector('input[type="text"], input[type="email"]');
            if (firstInput) firstInput.focus();
        });
    </script>
</body>
</html>