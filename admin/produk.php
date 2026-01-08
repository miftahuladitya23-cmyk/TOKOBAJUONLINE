<?php
require_once '../includes/header.php';
require_once '../includes/functions.php';
check_admin();

// Ambil semua produk
$query = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<h2>Kelola Produk</h2>

<div class="mb-3">
    <a href="tambah_produk.php" class="btn btn-success">
        <i class="bi bi-plus"></i> Tambah Produk Baru
    </a>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Gambar</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while($product = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $product['id']; ?></td>
                <td>
                    <img src="../images/<?php echo $product['gambar'] ?: 'default.jpg'; ?>" 
                         alt="<?php echo $product['nama']; ?>" 
                         style="width: 80px; height: 80px; object-fit: cover;">
                </td>
                <td><?php echo $product['nama']; ?></td>
                <td><?php echo $product['kategori']; ?></td>
                <td><?php echo format_rupiah($product['harga']); ?></td>
                <td><?php echo $product['stok']; ?></td>
                <td><?php echo date('d/m/Y', strtotime($product['created_at'])); ?></td>
                <td>
                    <a href="edit_produk.php?id=<?php echo $product['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="hapus_produk.php?id=<?php echo $product['id']; ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Hapus produk ini?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>