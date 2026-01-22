<?php 
include "../includes/header.php"; 
require "../config/db.php";
require "../config/session.php";
$db = new db();
requireAdminOrPetugas();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Tambah Buku</h3>
    <a href="list.php" class="btn btn-secondary">Kembali</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="save.php" method="post">
            <input type="hidden" name="mode" value="add">

<div class="mb-3">
<label>ISBN</label>
<input type="text" class="form-control" name="isbn" placeholder="Optional">
</div>

<div class="mb-3">
<label>Judul <span class="text-danger">*</span></label>
<input type="text" class="form-control" name="judul" required>
</div>

<div class="mb-3">
<label>Pengarang</label>
<input type="text" class="form-control" name="pengarang">
</div>

<div class="mb-3">
<label>Kategori</label>
<select name="id_kategori" class="form-control">
<option value="">-- Pilih Kategori --</option>
<?php
$q = $db->conn->query("SELECT * FROM tbl_kategori ORDER BY nama");
while($r = $q->fetch_assoc()): ?>
<option value="<?= $r['id_kategori'] ?>"><?= htmlspecialchars($r['nama']) ?></option>
<?php endwhile; ?>
</select>
</div>

<div class="mb-3">
<label>Penerbit</label>
<select name="id_penerbit" class="form-control">
<option value="">-- Pilih Penerbit --</option>
<?php
$q = $db->conn->query("SELECT * FROM tbl_penerbit ORDER BY nama");
while($r = $q->fetch_assoc()): ?>
<option value="<?= $r['id_penerbit'] ?>"><?= htmlspecialchars($r['nama']) ?></option>
<?php endwhile; ?>
</select>
</div>

<div class="mb-3">
<label>Tahun Terbit</label>
<input type="number" class="form-control" name="tahun_terbit" min="1900" max="<?= date('Y')+1 ?>" placeholder="YYYY">
</div>

<div class="mb-3">
<label>Jumlah</label>
<input type="number" class="form-control" name="jumlah" value="1" min="1" required>
</div>

<div class="mb-3">
<label>Deskripsi</label>
<textarea class="form-control" name="deskripsi" rows="3"></textarea>
</div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="list.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include "../includes/footer.php"; ?>