<?php 
include "../includes/header.php"; 
require "../config/db.php";
require "../config/session.php";
$db = new db();
requireAdminOrPetugas();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Kategori</h3>
    <a href="add.php" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Kategori
    </a>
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
                        <th>Nama Kategori</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q = $db->conn->query("SELECT * FROM tbl_kategori ORDER BY nama");
                    if($q->num_rows > 0):
                        $no = 1;
                        while($r = $q->fetch_assoc()): 
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($r['nama']) ?></td>
                        <td>
                            <a href="edit.php?id=<?= $r['id_kategori'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a onclick="return confirm('Yakin hapus kategori ini?')" href="delete.php?id=<?= $r['id_kategori'] ?>" class="btn btn-danger btn-sm">Hapus</a>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    else:
                    ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted">Belum ada data kategori</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<a href="../index.php" class="btn btn-secondary mt-3">Kembali</a>

<?php include "../includes/footer.php"; ?>





