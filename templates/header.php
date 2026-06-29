<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$base_url = '/masagi';
if (!isset($title)) {
    $title = 'Masagi Computer';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $base_url; ?>/assets/css/style.css">
</head>
<body>
<header class="topbar">
    <div class="brand">
        <a href="<?php echo $base_url; ?>/index.php">
            <img src="<?php echo $base_url; ?>/assets/logo_masagi_computer.png" alt="Logo Masagi Computer" style="width: 42px; height: 42px; object-fit: contain; margin-right: 10px; vertical-align: middle;">
            <span style="color:#2563eb;">Masagi</span><span style="color:#0f172a;">Computer</span>
        </a>
    </div>
    <nav class="nav-links">
        <a href="<?php echo $base_url; ?>/index.php">Beranda</a>
        <a href="<?php echo $base_url; ?>/cek_service.php">Cek Service</a>
        <?php if (isset($_SESSION['role'])): ?>
            <?php if ($_SESSION['role'] === 'konsumen'): ?>
                <a href="<?php echo $base_url; ?>/konsumen/index.php">Konsumen</a>
            <?php elseif ($_SESSION['role'] === 'teknisi'): ?>
                <a href="<?php echo $base_url; ?>/teknisi/index.php">Teknisi</a>
            <?php elseif ($_SESSION['role'] === 'direktur'): ?>
                <a href="<?php echo $base_url; ?>/direktur/index.php">Direktur</a>
            <?php endif; ?>
        <?php endif; ?>
        <?php if (isset($_SESSION['nama_user'])): ?>
            <a href="<?php echo $base_url; ?>/logout.php">Keluar</a>
        <?php else: ?>
            <a href="<?php echo $base_url; ?>/login.php">Masuk</a>
            <a href="<?php echo $base_url; ?>/register.php" class="btn btn-small">Daftar</a>
        <?php endif; ?>
    </nav>
</header>
