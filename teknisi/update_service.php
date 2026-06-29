<?php
session_start();

// Proteksi Hak Akses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teknisi') {
    header("Location: ../login.php");
    exit;
}

// Panggil file koneksi dari folder config
include '../config/koneksi.php';

// 1. Ambil ID Service dari URL
$id_service = $_GET['id'];

// 2. Ambil data service yang sedang diproses
$query_service = "SELECT s.*, u.nama AS nama_konsumen FROM service_perbaikan s 
                  LEFT JOIN users u ON s.konsumen_id = u.id WHERE s.id = '$id_service'";
$result_service = mysqli_query($koneksi, $query_service);
$data_service = mysqli_fetch_assoc($result_service);

// 3. Ambil daftar sparepart yang tersedia untuk pilihan di form
$query_produk = "SELECT * FROM produk WHERE kategori = 'sparepart_service' AND stok > 0";
$result_produk = mysqli_query($koneksi, $query_produk);

// 4. Proses Form ketika tombol "Simpan Perubahan" diklik
if (isset($_POST['update_status'])) {
    $status_baru = $_POST['status_service'];
    $biaya_jasa  = $_POST['biaya_jasa'];
    $sparepart_id = $_POST['sparepart_id'];

    // Update Status & Biaya Jasa di tabel service
    $query_update = "UPDATE service_perbaikan SET 
                     status_service = '$status_baru', 
                     biaya_jasa = '$biaya_jasa' 
                     WHERE id = '$id_service'";
    mysqli_query($koneksi, $query_update);

    // LOGIKA POTONG STOK: Jika teknisi memilih sparepart
    if (!empty($sparepart_id)) {
        // Masukkan relasi ke tabel detail_sparepart_service
        $query_detail = "INSERT INTO detail_sparepart_service (service_id, produk_id, jumlah_dipakai) 
                         VALUES ('$id_service', '$sparepart_id', 1)";
        mysqli_query($koneksi, $query_detail);

        // Kurangi stok barang di tabel produk secara otomatis
        $query_potong_stok = "UPDATE produk SET stok = stok - 1 WHERE id = '$sparepart_id'";
        mysqli_query($koneksi, $query_potong_stok);
    }

    // Alihkan kembali ke halaman utama antrean teknisi
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Proses Service #00<?php echo $id_service; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background-color: #f8fafc; color: #1e293b; padding: 40px; display: flex; justify-content: center; }
        .form-container { background: white; padding: 35px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); width: 100%; max-width: 600px; border: 1px solid #e2e8f0; }
        h1 { font-size: 22px; margin-bottom: 25px; color: #0f172a; }
        .info-box { background-color: #f1f5f9; padding: 15px; border-radius: 6px; margin-bottom: 20px; font-size: 15px; }
        .info-box p { margin-bottom: 5px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-size: 14px; font-weight: 500; margin-bottom: 8px; color: #334155; }
        select, input[type="number"] { width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 15px; background-color: #f8fafc; }
        select:focus, input:focus { outline: none; border-color: #2563eb; background-color: white; }
        .btn-group { display: flex; gap: 10px; margin-top: 25px; }
        .btn-save { background-color: #2563eb; color: white; border: none; padding: 12px 20px; border-radius: 6px; font-weight: 600; cursor: pointer; flex: 1; }
        .btn-cancel { background-color: #e2e8f0; color: #475569; text-decoration: none; padding: 12px 20px; border-radius: 6px; font-weight: 600; text-align: center; }
    </style>
</head>
<body>

<div class="form-container">
    <h1>Proses Perbaikan Unit #00<?php echo $id_service; ?></h1>
    
    <!-- Informasi Perangkat Konsumen -->
    <div class="info-box">
        <p><strong>Nama Pelanggan:</strong> <?php echo $data_service['nama_konsumen']; ?></p>
        <p><strong>Perangkat:</strong> <?php echo $data_service['nama_perangkat']; ?></p>
        <p><strong>Keluhan Awal:</strong> <span style="color: #ef4444;"><?php echo $data_service['keluhan']; ?></span></p>
    </div>

    <!-- Form Update -->
    <form action="" method="POST">
        <div class="form-group">
            <label for="status_service">Ubah Status Perbaikan</label>
            <select name="status_service" id="status_service">
                <option value="antrean" <?php if($data_service['status_service']=='antrean') echo 'selected'; ?>>Antrean (Belum Dikerjakan)</option>
                <option value="dicek" <?php if($data_service['status_service']=='dicek') echo 'selected'; ?>>Sedang Dicek Hardware</option>
                <option value="diproses" <?php if($data_service['status_service']=='diproses') echo 'selected'; ?>>Dalam Proses Perbaikan</option>
                <option value="selesai" <?php if($data_service['status_service']=='selesai') echo 'selected'; ?>>Selesai Sempurna</option>
            </select>
        </div>

        <div class="form-group">
            <label for="sparepart_id">Gunakan Sparepart Toko (Opsional)</label>
            <select name="sparepart_id" id="sparepart_id">
                <option value="">-- Tidak Membutuhkan Sparepart Baru --</option>
                <?php while($produk = mysqli_fetch_assoc($result_produk)): ?>
                    <option value="<?php echo $produk['id']; ?>">
                        <?php echo $produk['nama_produk']; ?> (Sisa Stok: <?php echo $produk['stok']; ?>) - Rp<?php echo number_format($produk['harga_jual'], 0, ',', '.'); ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <small style="color: #64748b; font-size: 12px; display:block; margin-top: 5px;">*Memilih sparepart akan otomatis memotong 1 jumlah stok di gudang Masagi.</small>
        </div>

        <div class="form-group">
            <label for="biaya_jasa">Biaya Jasa Teknisi (Rp)</label>
            <input type="number" id="biaya_jasa" name="biaya_jasa" value="<?php echo $data_service['biaya_jasa']; ?>" required>
        </div>

        <div class="btn-group">
            <a href="index.php" class="btn-cancel">Batal</a>
            <button type="submit" name="update_status" class="btn-save">Simpan Perubahan</button>
        </div>
    </form>
</div>

</body>
</html>