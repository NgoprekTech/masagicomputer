<?php
session_start();
include '../config/koneksi.php';
include '../templates/header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teknisi') {
    header('Location: ../login.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_stok'])) {
    $id_produk = (int)$_POST['produk_id'];
    $stok_baru = (int)$_POST['stok_baru'];

    if ($id_produk > 0) {
        $update = mysqli_query($koneksi, "UPDATE produk SET stok = $stok_baru WHERE id = $id_produk AND kategori = 'sparepart_service'");
        if ($update) {
            $message = '<div class="alert alert-success">Stok berhasil diperbarui.</div>';
        } else {
            $message = '<div class="alert alert-error">Gagal memperbarui stok.</div>';
        }
    } else {
        $message = '<div class="alert alert-error">Pilih sparepart terlebih dahulu.</div>';
    }
}

$stok = mysqli_query($koneksi, "SELECT * FROM produk WHERE kategori = 'sparepart_service' ORDER BY nama_produk ASC");
?>
<div class="page-shell">
    <div class="panel">
        <h2>Data Stok Sparepart</h2>
        <p>Teknisi dapat melakukan stock opname dan memperbarui jumlah stok sparepart secara langsung.</p>
        <?php echo $message; ?>
        <form method="post" style="margin-top: 16px;">
            <div class="grid-2">
                <div class="form-group">
                    <label for="produk_id">Pilih Sparepart</label>
                    <select id="produk_id" name="produk_id" required>
                        <option value="">-- Pilih sparepart --</option>
                        <?php
                        $opsi = mysqli_query($koneksi, "SELECT * FROM produk WHERE kategori = 'sparepart_service' ORDER BY nama_produk ASC");
                        while ($row = mysqli_fetch_assoc($opsi)) {
                            echo '<option value="' . $row['id'] . '">' . htmlspecialchars($row['nama_produk']) . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="stok_baru">Jumlah Stok Baru</label>
                    <input type="number" id="stok_baru" name="stok_baru" min="0" required>
                </div>
            </div>
            <button type="submit" name="update_stok" class="btn">Simpan Stock Opname</button>
        </form>
        <table class="table">
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Stok</th>
                    <th>Harga Jual</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($stok)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['nama_produk']); ?></td>
                        <td><?php echo $row['stok']; ?></td>
                        <td>Rp <?php echo number_format($row['harga_jual'], 0, ',', '.'); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include '../templates/footer.php'; ?>
