<?php
include "../includes/header.php";
require "../config/db.php";
require "../config/session.php";
$db = new db();
requireAdminOrPetugas();

$id = (int)$_GET['id'];

$p = $db->conn->query("
    SELECT 
        p.*,
        a.nama AS nama_anggota,
        u.nama AS nama_petugas
    FROM tbl_peminjaman p
    JOIN tbl_anggota a ON p.id_anggota = a.id_anggota
    LEFT JOIN tbl_user u ON p.id_user = u.id_user
    WHERE p.id_peminjaman = $id
")->fetch_assoc();

if(!$p){
    header("Location: list.php");
    exit;
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Detail Transaksi #<?= $p['id_peminjaman'] ?></h3>
    <div>
        <a href="list.php" class="btn btn-secondary">Kembali</a>
        <a href="print_report.php?id=<?= $p['id_peminjaman'] ?>" target="_blank" class="btn btn-dark">🖨️ Cetak</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-borderless">
            <tr><th>Nama Anggota</th><td><?= htmlspecialchars($p['nama_anggota']) ?></td></tr>
            <tr><th>Petugas</th><td><?= $p['nama_petugas'] ?? '-' ?></td></tr>
            <tr><th>Tanggal Pinjam</th><td><?= $p['tgl_pinjam'] ?></td></tr>
            <tr><th>Tanggal Kembali</th><td><?= $p['tgl_kembali'] ?? '-' ?></td></tr>
            <tr>
                <th>Status</th>
                <td>
                    <span class="badge bg-<?= $p['status']=='dipinjam'?'warning':'success' ?>">
                        <?= strtoupper($p['status']) ?>
                    </span>
                </td>
            </tr>
        </table>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header bg-info text-white">Daftar Buku</div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr><th>No</th><th>Judul</th><th>Qty</th><th>Denda</th></tr>
            </thead>
            <tbody>
            <?php
            $q = $db->conn->query("
                SELECT pd.*, b.judul
                FROM tbl_peminjaman_detail pd
                JOIN tbl_buku b ON pd.id_buku = b.id_buku
                WHERE pd.id_peminjaman = $id
            ");
            $no=1;
            while($d=$q->fetch_assoc()):
            ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($d['judul']) ?></td>
                    <td><?= $d['qty'] ?></td>
                    <td><?= $d['denda'] ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "../includes/footer.php"; ?>

