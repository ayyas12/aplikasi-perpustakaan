<?php 
include "../includes/header.php"; 
require "../config/session.php";
requireAdminOrPetugas();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Tambah Penerbit</h3>
    <a href="list.php" class="btn btn-secondary">Kembali</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="save.php" method="post">
            <input type="hidden" name="mode" value="add">
            
            <div class="mb-3">
                <label class="form-label">Nama Penerbit <span class="text-danger">*</span></label>
                <input type="text" name="nama" class="form-control" required autofocus>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3"></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="list.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php include "../includes/footer.php"; ?>





