<?php
session_start();
include '../config/koneksi.php';
include '../templates/header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'direktur') {
    header('Location: ../login.php');
    exit;
}

$message = '';
$edit_user = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_user'])) {
    $nama = mysqli_real_escape_string($koneksi, trim($_POST['nama']));
    $email = mysqli_real_escape_string($koneksi, trim($_POST['email']));
    $password = mysqli_real_escape_string($koneksi, trim($_POST['password']));
    $role = mysqli_real_escape_string($koneksi, trim($_POST['role']));

    if ($nama !== '' && $email !== '' && $password !== '' && $role !== '') {
        $cek = mysqli_query($koneksi, "SELECT id FROM users WHERE email = '$email'");
        if (mysqli_num_rows($cek) > 0) {
            $message = '<div class="alert alert-error">Email sudah digunakan.</div>';
        } else {
            $insert = mysqli_query($koneksi, "INSERT INTO users (nama, email, password, role) VALUES ('$nama', '$email', '$password', '$role')");
            if ($insert) {
                $message = '<div class="alert alert-success">User berhasil ditambahkan.</div>';
            } else {
                $message = '<div class="alert alert-error">Gagal menambahkan user.</div>';
            }
        }
    } else {
        $message = '<div class="alert alert-error">Semua field wajib diisi.</div>';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_edit'])) {
    $id = (int)$_POST['user_id'];
    $nama = mysqli_real_escape_string($koneksi, trim($_POST['nama']));
    $email = mysqli_real_escape_string($koneksi, trim($_POST['email']));
    $password = mysqli_real_escape_string($koneksi, trim($_POST['password']));
    $role = mysqli_real_escape_string($koneksi, trim($_POST['role']));

    if ($id > 0 && $nama !== '' && $email !== '' && $role !== '') {
        $query = "UPDATE users SET nama = '$nama', email = '$email', role = '$role'";
        if ($password !== '') {
            $query .= ", password = '$password'";
        }
        $query .= " WHERE id = $id";
        $update = mysqli_query($koneksi, $query);
        if ($update) {
            $message = '<div class="alert alert-success">User berhasil diubah.</div>';
        } else {
            $message = '<div class="alert alert-error">Gagal mengubah user.</div>';
        }
    } else {
        $message = '<div class="alert alert-error">Data edit tidak lengkap.</div>';
    }
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    if ($id > 0) {
        $delete = mysqli_query($koneksi, "DELETE FROM users WHERE id = $id");
        if ($delete) {
            $message = '<div class="alert alert-success">User berhasil dihapus.</div>';
        } else {
            $message = '<div class="alert alert-error">Gagal menghapus user.</div>';
        }
    }
}

if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $cek_edit = mysqli_query($koneksi, "SELECT * FROM users WHERE id = $id");
    if (mysqli_num_rows($cek_edit) > 0) {
        $edit_user = mysqli_fetch_assoc($cek_edit);
    }
}

$users = mysqli_query($koneksi, "SELECT * FROM users ORDER BY nama ASC");
?>
<div class="page-shell">
    <div class="page-header">
        <div>
            <h1 class="page-title">Manajemen User</h1>
            <p class="page-subtitle">Kelola akun teknisi, konsumen, dan akses user sistem.</p>
        </div>
    </div>

    <div class="dir-nav">
        <a href="index.php">Dashboard</a>
        <a href="laporan_keuangan.php">Laporan Keuangan</a>
        <a href="manajemen_stok.php">Manajemen Stok</a>
        <a class="active" href="manajemen_user.php">Manajemen User</a>
    </div>

    <div class="panel">
        <?php echo $message; ?>

        <div class="grid-2" style="margin-top: 16px;">
            <div class="panel" style="padding: 18px;">
                <h3><?php echo $edit_user ? 'Edit User' : 'Tambah User Baru'; ?></h3>
                <form method="post">
                    <?php if ($edit_user): ?>
                        <input type="hidden" name="user_id" value="<?php echo $edit_user['id']; ?>">
                    <?php endif; ?>
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" value="<?php echo htmlspecialchars($edit_user['nama'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($edit_user['email'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Isi jika ingin ganti password">
                    </div>
                    <div class="form-group">
                        <label>Role</label>
                        <select name="role" required>
                            <option value="">-- Pilih role --</option>
                            <option value="konsumen" <?php echo (($edit_user['role'] ?? '') === 'konsumen') ? 'selected' : ''; ?>>Konsumen</option>
                            <option value="teknisi" <?php echo (($edit_user['role'] ?? '') === 'teknisi') ? 'selected' : ''; ?>>Teknisi</option>
                            <option value="direktur" <?php echo (($edit_user['role'] ?? '') === 'direktur') ? 'selected' : ''; ?>>Direktur</option>
                        </select>
                    </div>
                    <?php if ($edit_user): ?>
                        <button type="submit" name="simpan_edit" class="btn">Simpan Perubahan</button>
                    <?php else: ?>
                        <button type="submit" name="tambah_user" class="btn">Tambah User</button>
                    <?php endif; ?>
                </form>
            </div>

            <div class="panel" style="padding: 18px;">
                <h3>Daftar User</h3>
                <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($users)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['nama']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['role']); ?></td>
                        <td>
                            <a class="btn btn-small" href="manajemen_user.php?edit=<?php echo $row['id']; ?>">Edit</a>
                            <a class="btn btn-small" style="background:#ef4444;" href="manajemen_user.php?hapus=<?php echo $row['id']; ?>" onclick="return confirm('Hapus user ini?');">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include '../templates/footer.php'; ?>
