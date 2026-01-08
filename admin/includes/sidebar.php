<nav class="navbar navbar-dark bg-dark flex-column align-items-stretch p-3" style="min-height: 100vh;">
    <div class="navbar-brand mb-4">
        <h4><i class="fas fa-crown me-2"></i> Admin Panel</h4>
        <small class="text-muted"><?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></small>
    </div>
    
    <ul class="nav nav-pills flex-column mb-auto w-100">
        <li class="nav-item">
            <a href="index.php" class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="produk.php" class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'produk.php' ? 'active' : ''; ?>">
                <i class="fas fa-box me-2"></i> Kelola Produk
            </a>
        </li>
        <li class="nav-item">
            <a href="pesanan.php" class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'pesanan.php' ? 'active' : ''; ?>">
                <i class="fas fa-shopping-cart me-2"></i> Kelola Pesanan
            </a>
        </li>
        <li class="nav-item">
            <a href="users.php" class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
                <i class="fas fa-users me-2"></i> Kelola User
            </a>
        </li>
        <li class="nav-item">
            <a href="manage_admins.php" class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'manage_admins.php' ? 'active' : ''; ?>">
                <i class="fas fa-user-cog me-2"></i> Kelola Admin
            </a>
        </li>
    </ul>
    
    <hr class="text-white">
    
    <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" 
           data-bs-toggle="dropdown">
            <i class="fas fa-user-circle me-2" style="font-size: 24px;"></i>
            <div>
                <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
                <small class="d-block text-muted"><?php echo $_SESSION['role']; ?></small>
            </div>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark">
            <li><a class="dropdown-item" href="../index.php">
                <i class="fas fa-home me-2"></i> Ke Beranda
            </a></li>
            <li><a class="dropdown-item" href="profile.php">
                <i class="fas fa-user me-2"></i> Profile
            </a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="../auth/logout.php">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </a></li>
        </ul>
    </div>
</nav>