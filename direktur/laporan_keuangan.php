<?php
session_start();
include '../config/koneksi.php';
include '../templates/header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'direktur') {
    header('Location: ../login.php');
    exit;
}
?>
<div class="page-shell">
    <div class="page-header">
        <div>
            <h1 class="page-title">Laporan Keuangan</h1>
            <p class="page-subtitle">Pantau performa usaha dan ringkasan pendapatan toko.</p>
        </div>
    </div>

    <div class="dir-nav">
        <a href="index.php">Dashboard</a>
        <a class="active" href="laporan_keuangan.php">Laporan Keuangan</a>
        <a href="manajemen_stok.php">Manajemen Stok</a>
        <a href="manajemen_user.php">Manajemen User</a>
    </div>

    <div class="hero-card">
        <div class="summary-grid">
            <div class="summary-card">
                <h3>Pendapatan Service</h3>
                <div class="value">Rp 0</div>
                <p>Data akan diisi saat transaksi service tercatat.</p>
            </div>
            <div class="summary-card">
                <h3>Pendapatan Penjualan</h3>
                <div class="value">Rp 0</div>
                <p>Data akan diisi saat transaksi penjualan tercatat.</p>
            </div>
            <div class="summary-card">
                <h3>Laba Kotor</h3>
                <div class="value">Rp 0</div>
                <p>Ringkasan laba akan dikembangkan lebih lanjut.</p>
            </div>
            <div class="summary-card">
                <h3>Catatan</h3>
                <div class="value">Siap</div>
                <p>Halaman ini dapat dikembangkan lebih lanjut.</p>
            </div>
        </div>
    </div>
</div>
<?php include '../templates/footer.php'; ?>
