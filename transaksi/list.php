<?php 
include "../includes/header.php"; 
require "../config/db.php";
require "../config/session.php";

$db = new db();
requireAdminOrPetugas();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Transaksi Peminjaman</h3>
    <a href="borrow.php" class="btn btn-primary">Peminjaman Baru</a>
</div>

<?php if(isset($_SESSION['success'])): ?>
<div class="alert alert-success alert-dismissible fade show">
    <?= $_SESSION['success']; unset($_SESSION['success']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="card">
<div class="card-body">
<div class="table-responsive">

<table class="table table-bordered table-striped table-hover">
<thead class="table-dark">
<tr>
    <th width="50">No</th>
    <th>ID</th>
    <th>Anggota</th>
    <th>Buku</th>
    <th>Tgl Pinjam</th>
    <th>Tgl Kembali</th>
    <th>Status</th>
    <th width="220">Aksi</th>
</tr>
</thead>
<tbody>

<?php
$q = $db->conn->query("
    SELECT 
        p.*, 
        a.nama AS nama_anggota 
    FROM tbl_peminjaman p
    JOIN tbl_anggota a ON p.id_anggota = a.id_anggota
    ORDER BY p.created_at DESC
");

if($q->num_rows > 0):
    $no=1;
    while($r=$q->fetch_assoc()):
?>
<tr>
    <td><?= $no++ ?></td>
    <td>#<?= $r['id_peminjaman']; ?></td>
    <td><?= htmlspecialchars($r['nama_anggota']); ?></td>

    <!-- Daftar buku -->
    <td>
        <ul style="padding-left:15px; margin:0;">
        <?php
        $qd = $db->conn->query("
            SELECT b.judul 
            FROM tbl_peminjaman_detail d
            JOIN tbl_buku b ON d.id_buku = b.id_buku
            WHERE d.id_peminjaman = ".$r['id_peminjaman']."
        ");
        while($b=$qd->fetch_assoc()):
        ?>
            <li><?= htmlspecialchars($b['judul']); ?></li>
        <?php endwhile; ?>
        </ul>
    </td>

    <td><?= date('d/m/Y', strtotime($r['tgl_pinjam'])); ?></td>
    <td><?= $r['tgl_kembali'] ? date('d/m/Y', strtotime($r['tgl_kembali'])) : '-'; ?></td>

    <td>
        <?php
        $badge = [
            'dipinjam'=>'warning',
            'selesai'=>'success',
            'terlambat'=>'danger'
        ];
        ?>
        <span class="badge bg-<?= $badge[$r['status']] ?>">
            <?= strtoupper($r['status']); ?>
        </span>
    </td>

    <td>
        <?php if($r['status']=='dipinjam'): ?>
            <a href="return.php?id=<?= $r['id_peminjaman']; ?>" class="btn btn-success btn-sm">
                Kembalikan
            </a>
        <?php endif; ?>

        <a href="detail.php?id=<?= $r['id_peminjaman']; ?>" class="btn btn-info btn-sm">
            Detail
        </a>

        <a href="print_report.php?id=<?= $r['id_peminjaman']; ?>" target="_blank" class="btn btn-dark btn-sm">
            Cetak
        </a>
    </td>
</tr>

<?php 
    endwhile; 
else:
?>
<tr>
    <td colspan="8" class="text-center text-muted">Belum ada data transaksi</td>
</tr>
<?php endif; ?>

</tbody>
</table>
</div>
</div>
</div>

<a href="../index.php" class="btn btn-secondary mt-3">Kembali</a>

<?php include "../includes/footer.php"; ?>
