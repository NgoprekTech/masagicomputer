<?php
session_start();
include '../config/koneksi.php';
include '../templates/header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'konsumen') {
    header('Location: ../login.php');
    exit;
}

$produk = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY nama_produk ASC");
?>
<div class="page-shell">
    <div class="hero-card">
        <div>
            <h1>Belanja Produk</h1>
            <p>Pilih sparepart dan produk yang Anda butuhkan langsung dari toko Masagi.</p>
        </div>
    </div>

    <div class="grid-3" style="margin-top: 20px;">
        <?php while ($row = mysqli_fetch_assoc($produk)): ?>
            <div class="card">
                <h3><?php echo htmlspecialchars($row['nama_produk']); ?></h3>
                <p><?php echo htmlspecialchars($row['deskripsi'] ?? '-'); ?></p>
                <p><strong>Stok:</strong> <?php echo $row['stok']; ?></p>
                <p><strong>Harga:</strong> Rp <?php echo number_format($row['harga_jual'], 0, ',', '.'); ?></p>
            </div>
        <?php endwhile; ?>
    </div>
</div>
<?php include '../templates/footer.php'; ?>
