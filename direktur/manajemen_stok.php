<?php
session_start();
include '../config/koneksi.php';
include '../templates/header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'direktur') {
    header('Location: ../login.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_barang'])) {
    $nama_produk = mysqli_real_escape_string($koneksi, trim($_POST['nama_produk']));
    $kategori = mysqli_real_escape_string($koneksi, trim($_POST['kategori']));
    $stok = (int)$_POST['stok'];
    $harga_jual = (int)$_POST['harga_jual'];
    $deskripsi = mysqli_real_escape_string($koneksi, trim($_POST['deskripsi']));

    if ($nama_produk !== '' && $kategori !== '') {
        $insert = mysqli_query($koneksi, "INSERT INTO produk (nama_produk, kategori, stok, harga_jual, deskripsi) VALUES ('$nama_produk', '$kategori', $stok, $harga_jual, '$deskripsi')");
        if ($insert) {
            $message = '<div class="alert alert-success">Barang berhasil ditambahkan.</div>';
        } else {
            $message = '<div class="alert alert-error">Gagal menambahkan barang.</div>';
        }
    } else {
        $message = '<div class="alert alert-error">Nama produk dan kategori wajib diisi.</div>';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['restock'])) {
    $produk_id = (int)$_POST['produk_id'];
    $jumlah = (int)$_POST['jumlah'];

    if ($produk_id > 0 && $jumlah > 0) {
        $update = mysqli_query($koneksi, "UPDATE produk SET stok = stok + $jumlah WHERE id = $produk_id");
        if ($update) {
            $message = '<div class="alert alert-success">Stok berhasil ditambah.</div>';
        } else {
            $message = '<div class="alert alert-error">Gagal menambah stok.</div>';
        }
    } else {
        $message = '<div class="alert alert-error">Pilih barang dan isi jumlah restock.</div>';
    }
}

$produk = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY nama_produk ASC");
?>
<div class="page-shell">
    <div class="page-header">
        <div>
            <h1 class="page-title">Manajemen Stok</h1>
            <p class="page-subtitle">Tambah item barang baru, restock, dan pantau jumlah stok.</p>
        </div>
    </div>

    <div class="dir-nav">
        <a href="index.php">Dashboard</a>
        <a href="laporan_keuangan.php">Laporan Keuangan</a>
        <a class="active" href="manajemen_stok.php">Manajemen Stok</a>
        <a href="manajemen_user.php">Manajemen User</a>
    </div>

    <div class="panel">
        <?php echo $message; ?>

        <div class="grid-2" style="margin-top: 16px;">
            <div class="panel" style="padding: 18px;">
                <h3>Tambah Barang Baru</h3>
                <form method="post">
                    <div class="form-group">
                        <label>Nama Produk</label>
                        <input type="text" name="nama_produk" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <input type="text" name="kategori" placeholder="contoh: sparepart_service" required>
                    </div>
                    <div class="form-group">
                        <label>Stok Awal</label>
                        <input type="number" name="stok" min="0" value="0" required>
                    </div>
                    <div class="form-group">
                        <label>Harga Jual</label>
                        <input type="number" name="harga_jual" min="0" value="0" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" rows="3"></textarea>
                    </div>
                    <button type="submit" name="tambah_barang" class="btn">Tambah Barang</button>
                </form>
            </div>

            <div class="panel" style="padding: 18px;">
                <h3>Restock Barang</h3>
                <form method="post">
                    <div class="form-group">
                        <label>Pilih Barang</label>
                        <select name="produk_id" required>
                            <option value="">-- Pilih barang --</option>
                            <?php
                            $daftar_barang = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY nama_produk ASC");
                            while ($item = mysqli_fetch_assoc($daftar_barang)) {
                                echo '<option value="' . $item['id'] . '">' . htmlspecialchars($item['nama_produk']) . ' (Stok: ' . $item['stok'] . ')</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Jumlah Restock</label>
                        <input type="number" name="jumlah" min="1" value="1" required>
                    </div>
                    <button type="submit" name="restock" class="btn">Tambah Stok</button>
                </form>
            </div>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Harga Jual</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($produk)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['nama_produk']); ?></td>
                        <td><?php echo htmlspecialchars($row['kategori']); ?></td>
                        <td><?php echo $row['stok']; ?></td>
                        <td>Rp <?php echo number_format($row['harga_jual'], 0, ',', '.'); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include '../templates/footer.php'; ?>
