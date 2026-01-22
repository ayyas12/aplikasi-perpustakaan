<?php 
require "../includes/auth.php";
require "../config/db.php";
$db = new db();
include "../includes/header.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data peminjaman
$t = $db->conn->query("
    SELECT p.*, a.nama AS nama_anggota
    FROM tbl_peminjaman p
    JOIN tbl_anggota a ON p.id_anggota = a.id_anggota
    WHERE p.id_peminjaman = $id
")->fetch_assoc();

if(!$t){
    echo "<div class='alert alert-danger'>Data tidak ditemukan</div>";
    echo "<a href='list.php' class='btn btn-secondary'>Kembali</a>";
    include "../includes/footer.php";
    exit;
}
?>

<div class="container mt-4">
    <h3>Konfirmasi Pengembalian</h3>

    <p><b>Anggota:</b> <?= htmlspecialchars($t['nama_anggota']); ?></p>
    <p><b>Tanggal Pinjam:</b> <?= $t['tgl_pinjam']; ?></p>
    <p><b>Tanggal Rencana Kembali:</b> <?= $t['tgl_kembali']; ?></p>

    <a href="process_return.php?id=<?= $id; ?>" class="btn btn-success">
        Proses Pengembalian
    </a>
    <a href="list.php" class="btn btn-secondary">Batal</a>
</div>

<?php include "../includes/footer.php"; ?>
