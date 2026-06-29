<?php
session_start();

// Keamanan: Cek apakah yang masuk benar-after seorang teknisi
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teknisi') {
    // Jika bukan teknisi, lempar paksa ke halaman login
    header("Location: ../login.php");
    exit;
}

// Panggil koneksi database (keluar satu folder dulu dengan '../' lalu masuk ke config)
include '../config/koneksi.php';

// Ambil data service gabungan dengan nama konsumen dari tabel users
$query = "SELECT s.*, u.nama AS nama_konsumen 
          FROM service_perbaikan s 
          LEFT JOIN users u ON s.konsumen_id = u.id 
          ORDER BY s.tanggal_masuk DESC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Teknisi - Masagi Computer</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background-color: #f8fafc; color: #1e293b; display: flex; min-height: 100vh; }

        /* Sidebar Kiri */
        .sidebar { width: 260px; background-color: #0f172a; color: white; padding: 30px 20px; }
        .sidebar h2 { font-size: 20px; font-weight: 700; color: #38bdf8; margin-bottom: 40px; text-align: center; }
        .sidebar h2 span { color: white; }
        .sidebar ul { list-style: none; }
        .sidebar ul li { margin-bottom: 15px; }
        .sidebar ul li a { text-decoration: none; color: #94a3b8; display: block; padding: 12px 15px; border-radius: 6px; font-weight: 500; transition: all 0.3s; }
        .sidebar ul li a:hover, .sidebar ul li a.active { background-color: #1e293b; color: white; }
        .btn-logout { background-color: #ef4444 !important; color: white !important; margin-top: 50px; text-align: center; }

        /* Konten Utama */
        .main-content { flex: 1; padding: 40px; }
        .header-dash { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .header-dash h1 { font-size: 24px; font-weight: 700; color: #0f172a; }
        .user-info { font-weight: 500; color: #64748b; }

        /* Styling Tabel Ringan ala Masagi */
        .table-container { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); border: 1px solid #e2e8f0; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { padding: 16px; background-color: #f1f5f9; color: #475569; font-weight: 600; font-size: 14px; border-bottom: 2px solid #e2e8f0; }
        td { padding: 16px; border-bottom: 1px solid #e2e8f0; color: #334155; font-size: 15px; }
        
        /* Badges untuk Status Service */
        .badge { padding: 6px 12px; border-radius: 50px; font-size: 12px; font-weight: 600; text-transform: uppercase; display: inline-block; }
        .badge-antrean { background-color: #fef3c7; color: #d97706; }
        .badge-dicek { background-color: #e0f2fe; color: #0369a1; }
        .badge-diproses { background-color: #e0e7ff; color: #4338ca; }
        .badge-selesai { background-color: #dcfce7; color: #15803d; }
        .badge-diambil { background-color: #f1f5f9; color: #475569; }

        /* Tombol Aksi */
        .btn-action { text-decoration: none; background-color: #2563eb; color: white; padding: 8px 14px; border-radius: 6px; font-size: 13px; font-weight: 600; transition: background 0.3s; }
        .btn-action:hover { background-color: #1d4ed8; }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>Masagi<span>Computer</span></h2>
        <ul>
            <li><a href="index.php" class="active">🛠️ Antrean Service</a></li>
            <li><a href="data_stok.php">📦 Data Stok Sparepart</a></li>
            <li><a href="../logout.php" class="btn-logout">Keluar</a></li>
        </ul>
    </div>

    <!-- KONTEN UTAMA -->
    <div class="main-content">
        <div class="header-dash">
            <div>
                <h1>Daftar Antrean Perbaikan</h1>
                <p style="color: #64748b; margin-top: 5px;">Kelola dan update status perbaikan unit konsumen di sini.</p>
            </div>
            <div class="user-info">
                Teknisi: <strong><?php echo $_SESSION['nama_user']; ?></strong>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No. Nota</th>
                        <th>Pelanggan</th>
                        <th>Perangkat</th>
                        <th>Keluhan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><strong>#00<?php echo $row['id']; ?></strong></td>
                        <td><?php echo $row['nama_konsumen']; ?></td>
                        <td><?php echo $row['nama_perangkat']; ?></td>
                        <td><?php echo $row['keluhan']; ?></td>
                        <td>
                            <!-- Pewarnaan dinamis berdasarkan status perbaikan -->
                            <span class="badge badge-<?php echo $row['status_service']; ?>">
                                <?php echo $row['status_service']; ?>
                            </span>
                        </td>
                        <td>
                            <!-- Tombol yang nantinya mengarah ke form update status dan potong stok -->
                            <a href="update_service.php?id=<?php echo $row['id']; ?>" class="btn-action">Proses</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>