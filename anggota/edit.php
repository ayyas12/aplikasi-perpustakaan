<?php
include "../includes/header.php";
require "../config/db.php";
require "../config/session.php";
$db = new db();
requireAdminOrPetugas();

$id = (int)$_GET['id'];
$d = $db->conn->query("SELECT * FROM tbl_anggota WHERE id_anggota=$id")->fetch_assoc();
if(!$d) {
    header("Location: list.php");
    exit;
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Edit Anggota</h3>
    <a href="list.php" class="btn btn-secondary">Kembali</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="save.php" method="post">
            <input type="hidden" name="mode" value="edit">
            <input type="hidden" name="id_anggota" value="<?= $d['id_anggota'] ?>">

<div class="mb-3">
<label>Nama <span class="text-danger">*</span></label>
<input type="text" class="form-control" name="nama" value="<?= htmlspecialchars($d['nama']) ?>" required>
</div>

<div class="mb-3">
<label>Alamat</label>
<textarea class="form-control" name="alamat" rows="3"><?= htmlspecialchars($d['alamat'] ?? '') ?></textarea>
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" class="form-control" name="email" value="<?= htmlspecialchars($d['email'] ?? '') ?>">
</div>

<div class="mb-3">
<label>No. HP</label>
<input type="text" class="form-control" name="no_hp" value="<?= htmlspecialchars($d['no_hp'] ?? '') ?>" placeholder="08xxxxxxxxxx">
</div>

<div class="mb-3">
<label>Tanggal Daftar</label>
<input type="date" class="form-control" name="tgl_daftar" value="<?= $d['tgl_daftar'] ?? date('Y-m-d') ?>">
</div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="list.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
