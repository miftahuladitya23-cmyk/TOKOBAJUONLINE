<?php
session_start();
require_once '../config/database.php';

// Jika sudah login, redirect ke home
if(isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

$errors = [];
$success = '';

// Proses register
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $nama_lengkap = sanitize($_POST['nama_lengkap']);
    
    // Validasi
    if(empty($username)) {
        $errors[] = 'Username wajib diisi';
    }
    
    if(empty($email)) {
        $errors[] = 'Email wajib diisi';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid';
    }
    
    if(empty($password)) {
        $errors[] = 'Password wajib diisi';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password minimal 6 karakter';
    }
    
    if($password !== $confirm_password) {
        $errors[] = 'Password tidak cocok';
    }
    
    if(empty($nama_lengkap)) {
        $errors[] = 'Nama lengkap wajib diisi';
    }
    
    // Cek username unique
    if(empty($errors)) {
        $check_user = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");
        if(mysqli_num_rows($check_user) > 0) {
            $errors[] = 'Username sudah digunakan!';
        }
        
        // Cek email unique
        $check_email = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
        if(mysqli_num_rows($check_email) > 0) {
            $errors[] = 'Email sudah digunakan!';
        }
    }
    
    // Jika tidak ada error, simpan ke database
    if(empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $query = "INSERT INTO users (username, email, password, nama_lengkap, role) 
                 VALUES ('$username', '$email', '$hashed_password', '$nama_lengkap', 'pelanggan')";
        
        if(mysqli_query($conn, $query)) {
            $success = 'Registrasi berhasil! Silakan login.';
            
            // Kosongkan form
            $_POST = array();
            
            // Redirect setelah 2 detik
            header("refresh:2;url=login.php");
        } else {
            $errors[] = 'Registrasi gagal: ' . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Baju Online - Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .register-container {
            min-height: calc(100vh - 150px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 0;
        }
        .register-card {
            width: 100%;
            max-width: 500px;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .form-label {
            font-weight: 500;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="../index.php">🏬 TokoBajuKu</a>
            <a href="../index.php" class="btn btn-outline-light btn-sm">Kembali ke Beranda</a>
        </div>
    </nav>
    
    <!-- Register Form -->
    <div class="container register-container">
        <div class="register-card bg-white">
            <div class="text-center mb-4">
                <h2>📝 Daftar Akun Baru</h2>
                <p class="text-muted">Isi data diri Anda untuk membuat akun</p>
            </div>
            
            <?php if($success): ?>
            <div class="alert alert-success">
                <?php echo $success; ?>
                <br><small>Anda akan dialihkan ke halaman login...</small>
            </div>
            <?php endif; ?>
            
            <?php if(!empty($errors)): ?>
            <div class="alert alert-danger">
                <h6>Terjadi kesalahan:</h6>
                <ul class="mb-0">
                    <?php foreach($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nama_lengkap" class="form-label">Nama Lengkap *</label>
                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" 
                               value="<?php echo isset($_POST['nama_lengkap']) ? htmlspecialchars($_POST['nama_lengkap']) : ''; ?>" 
                               placeholder="Masukkan nama lengkap" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="username" class="form-label">Username *</label>
                        <input type="text" class="form-control" id="username" name="username" 
                               value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" 
                               placeholder="Masukkan username" required>
                        <small class="text-muted">Minimal 3 karakter, tanpa spasi</small>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="email" class="form-label">Email *</label>
                    <input type="email" class="form-control" id="email" name="email" 
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                           placeholder="contoh@email.com" required>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label">Password *</label>
                        <input type="password" class="form-control" id="password" name="password" 
                               placeholder="Minimal 6 karakter" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="confirm_password" class="form-label">Konfirmasi Password *</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                               placeholder="Ulangi password" required>
                    </div>
                </div>
                
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="terms" required>
                    <label class="form-check-label" for="terms">
                        Saya setuju dengan <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">syarat dan ketentuan</a>
                    </label>
                </div>
                
                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary btn-lg">Daftar Sekarang</button>
                </div>
                
                <div class="text-center">
                    <p class="mb-0">Sudah punya akun? <a href="login.php">Login di sini</a></p>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Modal Syarat dan Ketentuan -->
    <div class="modal fade" id="termsModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Syarat dan Ketentuan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <h6>Ketentuan Pendaftaran:</h6>
                    <p>1. Data yang Anda berikan harus akurat dan valid</p>
                    <p>2. Username harus unik dan tidak mengandung karakter khusus</p>
                    <p>3. Email harus valid dan aktif</p>
                    <p>4. Password minimal 6 karakter dan aman</p>
                    <p>5. Anda bertanggung jawab atas keamanan akun</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container text-center">
            <p class="mb-0">© 2024 TokoBajuKu. All rights reserved.</p>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Password strength check
        document.getElementById('password').addEventListener('input', function() {
            var password = this.value;
            var strengthText = document.getElementById('password-strength');
            
            if (!strengthText) {
                strengthText = document.createElement('small');
                strengthText.id = 'password-strength';
                strengthText.className = 'form-text';
                this.parentNode.appendChild(strengthText);
            }
            
            if (password.length === 0) {
                strengthText.textContent = '';
                strengthText.className = 'form-text';
            } else if (password.length < 6) {
                strengthText.textContent = 'Password lemah (minimal 6 karakter)';
                strengthText.className = 'form-text text-danger';
            } else if (password.length < 8) {
                strengthText.textContent = 'Password cukup';
                strengthText.className = 'form-text text-warning';
            } else {
                strengthText.textContent = 'Password kuat';
                strengthText.className = 'form-text text-success';
            }
        });
    </script>
</body>
</html>