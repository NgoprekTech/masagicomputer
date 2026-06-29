<?php
session_start();
include '../config/koneksi.php';
include '../templates/header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'direktur') {
    header('Location: ../login.php');
    exit;
}

$total_service = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM service_perbaikan"));
$total_penjualan = ['total' => 0];
$cek_penjualan = mysqli_query($koneksi, "SHOW TABLES LIKE 'penjualan'");
if (mysqli_num_rows($cek_penjualan) > 0) {
    $hasil_penjualan = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM penjualan");
    $total_penjualan = mysqli_fetch_assoc($hasil_penjualan);
}
$total_stok = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COALESCE(SUM(stok), 0) AS total FROM produk"));
$belum_selesai = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM service_perbaikan WHERE status_service <> 'selesai'"));
$jumlah_user = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM users"));
?>
<div class="page-shell">
    <div class="page-header">
        <div>
            <h1 class="page-title">Dashboard Direktur</h1>
            <p class="page-subtitle">Ringkasan operasional toko, stok, dan layanan.</p>
        </div>
        <div class="quick-actions">
            <a href="manajemen_stok.php">Kelola Stok</a>
            <a href="manajemen_user.php" class="secondary">Kelola User</a>
        </div>
    </div>

    <div class="dir-nav">
        <a class="active" href="index.php">Dashboard</a>
        <a href="laporan_keuangan.php">Laporan Keuangan</a>
        <a href="manajemen_stok.php">Manajemen Stok</a>
        <a href="manajemen_user.php">Manajemen User</a>
    </div>

    <div class="hero-card">
        <div class="summary-grid">
            <div class="summary-card">
                <h3>Total Service</h3>
                <div class="value"><?php echo $total_service['total']; ?></div>
                <p>Jumlah seluruh service yang tercatat.</p>
            </div>
            <div class="summary-card">
                <h3>Belum Selesai</h3>
                <div class="value"><?php echo $belum_selesai['total']; ?></div>
                <p>Service yang masih dalam proses.</p>
            </div>
            <div class="summary-card">
                <h3>Total Penjualan</h3>
                <div class="value"><?php echo $total_penjualan['total']; ?></div>
                <p>Jumlah transaksi penjualan.</p>
            </div>
            <div class="summary-card">
                <h3>Stok Tersedia</h3>
                <div class="value"><?php echo $total_stok['total']; ?></div>
                <p>Jumlah barang dalam stok keseluruhan.</p>
            </div>
        </div>

        <div class="grid-2" style="margin-top: 20px;">
            <div class="panel">
                <h3>Aktivitas Cepat</h3>
                <p>Gunakan menu berikut untuk mengelola operasional toko.</p>
                <div class="quick-actions" style="margin-top: 14px;">
                    <a href="manajemen_stok.php">Tambah / Restock Barang</a>
                    <a href="manajemen_user.php" class="secondary">Atur User</a>
                </div>
            </div>
            <div class="panel">
                <h3>Informasi Sistem</h3>
                <p><strong>Jumlah akun:</strong> <?php echo $jumlah_user['total']; ?></p>
                <p><strong>Status:</strong> Sistem siap digunakan</p>
            </div>
        </div>
    </div>
</div>
<?php include '../templates/footer.php'; ?>
