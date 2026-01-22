<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include __DIR__ . "/auth.php";

$base_url = "/app_perpustakaan/";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Perpustakaan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { background-color: #f8f9fa; }
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0; left: 0;
            background: #1f2937;
            color: #fff;
            padding-top: 20px;
        }
        .sidebar h4 { text-align: center; margin-bottom: 30px; font-weight: bold; }
        .sidebar a {
            display:block; padding:12px 20px;
            color:#cbd5f5; text-decoration:none;
            font-size:15px;
        }
        .sidebar a:hover {
            background:#374151;
            color:#fff;
        }
        .content {
            margin-left:260px;
            padding:30px;
        }
        .footer {
            background:#212529;
            color:#fff;
            text-align:center;
            padding:15px;
            margin-left:250px;
        }
    </style>
</head>
<body>

<body>

<!-- TOP NAVBAR -->
<div class="topbar d-flex justify-content-between align-items-center px-4 py-2" 
     style="background:#111827; color:#fff; margin-left:250px;">
    <div>
        <h5 class="mb-0">Dashboard Perpustakaan</h5>
    </div>
    <div>
        <span class="me-3">Halo, <b><?= $_SESSION['username'] ?></b></span>
        <a href="<?= $base_url ?>logout.php" class="btn btn-sm btn-warning">Logout</a>
    </div>
</div>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4>📚 Perpustakaan</h4>

    <a href="<?= $base_url ?>index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="<?= $base_url ?>buku/list.php"><i class="bi bi-book"></i> Kelola Buku</a>
    <a href="<?= $base_url ?>anggota/list.php"><i class="bi bi-people"></i> Kelola Anggota</a>
    <a href="<?= $base_url ?>transaksi/list.php"><i class="bi bi-arrow-left-right"></i> Transaksi</a>
    <a href="<?= $base_url ?>kategori/list.php"><i class="bi bi-tags"></i> Kategori</a>
    <a href="<?= $base_url ?>penerbit/list.php"><i class="bi bi-building"></i> Penerbit</a>
</div>

<!-- KONTEN -->
<div class="content" style="padding-top:70px;">



