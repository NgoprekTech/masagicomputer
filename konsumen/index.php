<?php
session_start();
include '../config/koneksi.php';
include '../templates/header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'konsumen') {
    header('Location: ../login.php');
    exit;
}

$konsumen_id = $_SESSION['id_user'];
$query = mysqli_query($koneksi, "SELECT * FROM service_perbaikan WHERE konsumen_id = $konsumen_id ORDER BY id DESC");
?>
<div class="page-shell">
    <div class="hero-card">
        <div>
            <h1>Halaman Konsumen</h1>
            <p>Pantau status service Anda, cek riwayat, dan lanjutkan proses perbaikan dengan mudah.</p>
        </div>
        <div class="panel">
            <h3>Informasi akun</h3>
            <p><strong>Nama:</strong> <?php echo htmlspecialchars($_SESSION['nama_user']); ?></p>
            <p><strong>Peran:</strong> Konsumen</p>
        </div>
    </div>

    <div class="panel" style="margin-top: 20px;">
        <h2>Riwayat Service</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Perangkat</th>
                    <th>Keluhan</th>
                    <th>Status</th>
                    <th>Biaya</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($query) > 0): ?>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row['nama_perangkat']); ?></td>
                            <td><?php echo htmlspecialchars($row['keluhan']); ?></td>
                            <td><?php echo htmlspecialchars($row['status_service']); ?></td>
                            <td>Rp <?php echo number_format($row['biaya_jasa'], 0, ',', '.'); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5">Belum ada data service.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include '../templates/footer.php'; ?>
