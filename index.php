<?php
include "includes/header.php";
require "config/db.php";
require "config/session.php";

$db = new db();
?>

<!-- Header Dashboard -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <img src="images/logo-unpam.png" alt="logo-unpam" style="width: 100px;">
    <h3 class="mb-0">Dashboard Perpustakaan</h3>
    <span class="text-muted">
        Selamat datang, <?= htmlspecialchars($_SESSION['nama'] ?? 'Pengguna') ?>!
    </span>
</div>

<?php if (isAdmin() || isPetugas()): ?>

<?php
    // === STATISTIK ADMIN / PETUGAS ===
    $stat_buku     = $db->conn->query("SELECT COUNT(*) total, SUM(tersedia) tersedia FROM tbl_buku")->fetch_assoc();
    $stat_anggota  = $db->conn->query("SELECT COUNT(*) total FROM tbl_anggota")->fetch_assoc();
    $stat_pinjam   = $db->conn->query("SELECT COUNT(*) total FROM tbl_peminjaman WHERE status='dipinjam'")->fetch_assoc();
    $stat_selesai  = $db->conn->query("SELECT COUNT(*) total FROM tbl_peminjaman WHERE status='selesai'")->fetch_assoc();
?>

<!-- Statistik Cards -->
<div class="row mb-4 g-3">

    <div class="col-md-3">
        <div class="card bg-primary text-white h-100">
            <div class="card-body">
                <h6>Total Buku</h6>
                <h2><?= $stat_buku['total'] ?></h2>
                <small>Tersedia: <?= $stat_buku['tersedia'] ?? 0 ?></small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success text-white h-100">
            <div class="card-body">
                <h6>Total Anggota</h6>
                <h2><?= $stat_anggota['total'] ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-warning text-white h-100">
            <div class="card-body">
                <h6>Dipinjam</h6>
                <h2><?= $stat_pinjam['total'] ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-info text-white h-100">
            <div class="card-body">
                <h6>Selesai</h6>
                <h2><?= $stat_selesai['total'] ?></h2>
            </div>
        </div>
    </div>

</div>

<!-- Menu Utama -->
<h4 class="mb-3">Menu Utama</h4>
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <h5>📚 Kelola Buku</h5>
                <p class="text-muted small">Tambah, edit, dan hapus data buku</p>
                <a href="buku/list.php" class="btn btn-primary w-100">Kelola Buku</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <h5>👥 Kelola Anggota</h5>
                <p class="text-muted small">Tambah, edit, dan hapus data anggota</p>
                <a href="anggota/list.php" class="btn btn-success w-100">Kelola Anggota</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <h5>📋 Transaksi</h5>
                <p class="text-muted small">Kelola peminjaman & pengembalian</p>
                <a href="transaksi/list.php" class="btn btn-info w-100">Transaksi</a>
            </div>
        </div>
    </div>

</div>

<?php if (isAdmin()): ?>

<h4 class="mb-3">Menu Admin</h4>
<div class="row g-3 mb-5">

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <h5>📁 Kategori</h5>
                <p class="text-muted small">Kelola kategori buku</p>
                <a href="kategori/list.php" class="btn btn-secondary w-100">Kelola Kategori</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <h5>🏢 Penerbit</h5>
                <p class="text-muted small">Kelola data penerbit</p>
                <a href="penerbit/list.php" class="btn btn-secondary w-100">Kelola Penerbit</a>
            </div>
        </div>
    </div>

</div>

<?php endif; ?>

<?php elseif ($_SESSION['role'] === 'mahasiswa'): ?>

<!-- MENU MAHASISWA -->
<h4 class="mb-3">Menu Mahasiswa</h4>
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <h5>📚 Daftar Buku</h5>
                <a href="buku/list.php" class="btn btn-primary w-100">Lihat Buku</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <h5>📖 Pinjam Buku</h5>
                <a href="transaksi/borrow.php" class="btn btn-success w-100">Pinjam Buku</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <h5>📋 Peminjaman Saya</h5>
                <a href="transaksi/my_loans.php" class="btn btn-info w-100">Peminjaman Saya</a>
            </div>
        </div>
    </div>

</div>

<?php
    // Ambil ID Anggota
    $id_anggota = $_SESSION['id_anggota'] ?? null;

    if (!$id_anggota && !empty($_SESSION['username'])) {
        $user = $db->conn->query("SELECT id_anggota FROM tbl_user 
                                  WHERE username='".$db->esc($_SESSION['username'])."' 
                                  LIMIT 1")->fetch_assoc();
        $id_anggota = $user['id_anggota'] ?? null;
    }

    if ($id_anggota):
        $aktif = $db->conn->query("SELECT COUNT(*) total FROM tbl_peminjaman 
                                   WHERE id_anggota=$id_anggota AND status='dipinjam'")
                                   ->fetch_assoc()['total'];

        $total = $db->conn->query("SELECT COUNT(*) total FROM tbl_peminjaman 
                                   WHERE id_anggota=$id_anggota")->fetch_assoc()['total'];
?>

<h4 class="mb-3">Statistik Peminjaman</h4>
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h6>Peminjaman Aktif</h6>
                <h2><?= $aktif ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h6>Total Peminjaman</h6>
                <h2><?= $total ?></h2>
            </div>
        </div>
    </div>
</div>

<?php else: ?>

<div class="alert alert-info mt-4">
    Akun Anda belum terhubung dengan data anggota.
    Silakan hubungi administrator.
</div>

<?php endif; endif; ?>

<?php include "includes/footer.php"; ?>
