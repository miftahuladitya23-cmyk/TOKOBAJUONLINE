<?php
require_once '../includes/header.php';
require_once '../includes/functions.php';
check_admin();

// Ambil semua pesanan
$query = "SELECT o.*, u.nama_lengkap, u.email 
          FROM orders o 
          JOIN users u ON o.user_id = u.id 
          ORDER BY o.created_at DESC";
$result = mysqli_query($conn, $query);
?>

<h2>Kelola Pesanan</h2>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>Kode Pesanan</th>
                <th>Pelanggan</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Metode Bayar</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while($order = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $order['order_code']; ?></td>
                <td>
                    <?php echo $order['nama_lengkap']; ?><br>
                    <small><?php echo $order['email']; ?></small>
                </td>
                <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                <td><?php echo format_rupiah($order['total_harga']); ?></td>
                <td><?php echo ucfirst(str_replace('_', ' ', $order['metode_pembayaran'])); ?></td>
                <td>
                    <form action="update_status.php" method="POST" class="d-inline">
                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="diproses" <?php echo $order['status'] == 'diproses' ? 'selected' : ''; ?>>Diproses</option>
                            <option value="dikirim" <?php echo $order['status'] == 'dikirim' ? 'selected' : ''; ?>>Dikirim</option>
                            <option value="selesai" <?php echo $order['status'] == 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                            <option value="dibatalkan" <?php echo $order['status'] == 'dibatalkan' ? 'selected' : ''; ?>>Dibatalkan</option>
                        </select>
                    </form>
                </td>
                <td>
                    <a href="detail_pesanan.php?id=<?php echo $order['id']; ?>" class="btn btn-info btn-sm">Detail</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>