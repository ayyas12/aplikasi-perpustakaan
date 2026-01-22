<?php 
include "../includes/header.php"; 
require "../config/db.php";
require "../config/session.php";
$db = new db();
requireAdminOrPetugas();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Anggota</h3>
    <a href="add.php" class="btn btn-primary">Tambah Anggota</a>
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
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Tanggal Daftar</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q = $db->conn->query("SELECT * FROM tbl_anggota ORDER BY id_anggota DESC");
                    if($q->num_rows > 0):
                        $no = 1;
                        while($r = $q->fetch_assoc()): 
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><strong><?= htmlspecialchars($r['nama']) ?></strong></td>
                        <td><?= htmlspecialchars($r['alamat'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($r['email'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($r['no_hp'] ?? '-') ?></td>
                        <td><?= $r['tgl_daftar'] ? date('d/m/Y', strtotime($r['tgl_daftar'])) : '-' ?></td>
                        <td>
                            <a href="edit.php?id=<?= $r['id_anggota'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a onclick="return confirm('Yakin hapus anggota ini?')" href="delete.php?id=<?= $r['id_anggota'] ?>" class="btn btn-danger btn-sm">Hapus</a>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    else:
                    ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada data anggota</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<a href="../index.php" class="btn btn-secondary mt-3">Kembali</a>

<?php include "../includes/footer.php"; ?>

