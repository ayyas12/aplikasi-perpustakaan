<?php 
include "../includes/header.php"; 
require "../config/session.php";
requireAdminOrPetugas();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Tambah Anggota</h3>
    <a href="list.php" class="btn btn-secondary">Kembali</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="save.php" method="post">
            <input type="hidden" name="mode" value="add">

<div class="mb-3">
<label>Nama <span class="text-danger">*</span></label>
<input type="text" class="form-control" name="nama" required>
</div>

<div class="mb-3">
<label>Alamat</label>
<textarea class="form-control" name="alamat" rows="3"></textarea>
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" class="form-control" name="email">
</div>

<div class="mb-3">
<label>No. HP</label>
<input type="text" class="form-control" name="no_hp" placeholder="08xxxxxxxxxx">
</div>

<div class="mb-3">
<label>Tanggal Daftar</label>
<input type="date" class="form-control" name="tgl_daftar" value="<?= date('Y-m-d') ?>">
</div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="list.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
