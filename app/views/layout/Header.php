<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <!-- Judul halaman, diambil dari controller, default 'Dashboard' -->
    <title><?= $data['judul'] ?? 'Dashboard'; ?></title>

    <!-- Load CSS utama, pakai time() biar tidak ke-cache -->
    <link rel="stylesheet" href="<?= BASEURL; ?>/assets/style.css?v=<?= time(); ?>">
</head>
<body>

<!-- ===== NAVBAR ===== -->
<div class="navbar">

    <!-- Brand / Judul aplikasi -->
    <div class="navbar-brand">
        <h3>Peminjaman Peralatan Olahraga</h3>
    </div>
    
    <!-- Menu navigasi -->
    <nav class="navbar-nav">
        <?php
        // Ambil role dari session, ubah ke huruf kecil & hilangkan spasi
        $role = strtolower(trim($_SESSION['role'] ?? ''));
        
        // ===== MENU ADMIN =====
        if ($role === 'admin') : ?>
            <a href="<?= BASEURL; ?>/admin/dashboard" class="nav-link">🏠 Dashboard</a>
            <a href="<?= BASEURL; ?>/admin/pengguna" class="nav-link">👥 Pengguna</a>
            <a href="<?= BASEURL; ?>/admin/alat" class="nav-link">🏃‍♂️ Alat</a>
            <a href="<?= BASEURL; ?>/admin/kategori" class="nav-link">📂 Kategori</a>
            <a href="<?= BASEURL; ?>/admin/peminjaman" class="nav-link">📋 Peminjaman</a>
            <a href="<?= BASEURL; ?>/admin/logAktivitas" class="nav-link">📝 Log Aktivitas</a>

        <!-- ===== MENU PETUGAS ===== -->
        <?php elseif ($role === 'petugas') : ?>
            <a href="<?= BASEURL; ?>/petugas/dashboard" class="nav-link">🏠 Dashboard</a>
            <a href="<?= BASEURL; ?>/petugas/setujui" class="nav-link">✅ Setujui Peminjaman</a>
            <a href="<?= BASEURL; ?>/petugas/pantau" class="nav-link">👁️ Pantau Pengembalian</a>
            <a href="<?= BASEURL; ?>/petugas/riwayat" class="nav-link">📋 Riwayat Peminjaman</a>
            <a href="<?= BASEURL; ?>/petugas/daftarAlat" class="nav-link">🛠️ Daftar Alat</a>
            <a href="<?= BASEURL; ?>/petugas/cetak" class="nav-link">🖨️ Cetak Laporan</a>

        <!-- ===== MENU PEMINJAM ===== -->
        <?php elseif ($role === 'peminjam') : ?>
            <a href="<?= BASEURL; ?>/peminjam/dashboard" class="nav-link">🏠 Dashboard</a>
            <a href="<?= BASEURL; ?>/peminjam/daftar" class="nav-link">📋 Daftar Alat</a>
            <a href="<?= BASEURL; ?>/peminjam/riwayat" class="nav-link">📜 Riwayat Peminjaman</a>
        <?php endif; ?>
        
        <!-- Tombol logout (semua role) -->
        <a href="<?= BASEURL; ?>/auth/logout"
           onclick="return confirm('Yakin ingin keluar?')"
           class="nav-link logout">
            🚪 Logout
        </a>
    </nav>
    
    <!-- Info user di navbar -->
    <div class="navbar-user">
        <img src="<?= BASEURL; ?>/assets/profil.png" alt="Profile" class="profile-img">
        <span><?= $_SESSION['nama'] ?? 'User'; ?></span>
    </div>
</div>

<!-- ===== KONTEN UTAMA ===== -->
<div class="main-content">

    <!-- Header halaman -->
    <div class="header-bar">
        <h3><?= $data['judul'] ?? 'Dashboard'; ?></h3>
    </div>
    
    <!-- Isi halaman -->
    <div class="content">
