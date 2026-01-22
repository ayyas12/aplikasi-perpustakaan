<?php
include "../includes/header.php";
require "../config/db.php";
require "../config/session.php";
$db = new db();
requireAdminOrPetugas();

$id = (int)$_GET['id'];
$d = $db->conn->query("SELECT * FROM tbl_buku WHERE id_buku=$id")->fetch_assoc();
if(!$d) {
    header("Location: list.php");
    exit;
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Edit Buku</h3>
    <a href="list.php" class="btn btn-secondary">Kembali</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="save.php" method="post">
            <input type="hidden" name="mode" value="edit">
            <input type="hidden" name="id_buku" value="<?= $d['id_buku'] ?>">

<div class="mb-3">
<label>ISBN</label>
<input type="text" class="form-control" name="isbn" value="<?= htmlspecialchars($d['isbn'] ?? '') ?>" placeholder="Optional">
</div>

<div class="mb-3">
<label>Judul <span class="text-danger">*</span></label>
<input type="text" class="form-control" name="judul" value="<?= htmlspecialchars($d['judul']) ?>" required>
</div>

<div class="mb-3">
<label>Pengarang</label>
<input type="text" class="form-control" name="pengarang" value="<?= htmlspecialchars($d['pengarang'] ?? '') ?>">
</div>

<div class="mb-3">
<label>Kategori</label>
<select name="id_kategori" class="form-control">
<option value="">-- Pilih Kategori --</option>
<?php
$q = $db->conn->query("SELECT * FROM tbl_kategori ORDER BY nama");
while($r = $q->fetch_assoc()): ?>
<option value="<?= $r['id_kategori'] ?>" <?= ($d['id_kategori'] == $r['id_kategori']) ? 'selected' : '' ?>>
<?= htmlspecialchars($r['nama']) ?>
</option>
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
<option value="<?= $r['id_penerbit'] ?>" <?= ($d['id_penerbit'] == $r['id_penerbit']) ? 'selected' : '' ?>>
<?= htmlspecialchars($r['nama']) ?>
</option>
<?php endwhile; ?>
</select>
</div>

<div class="mb-3">
<label>Tahun Terbit</label>
<input type="number" class="form-control" name="tahun_terbit" value="<?= $d['tahun_terbit'] ?? '' ?>" min="1900" max="<?= date('Y')+1 ?>" placeholder="YYYY">
</div>

<div class="mb-3">
<label>Jumlah</label>
<input type="number" class="form-control" name="jumlah" value="<?= $d['jumlah'] ?>" min="1" required>
</div>

<div class="mb-3">
<label>Deskripsi</label>
<textarea class="form-control" name="deskripsi" rows="3"><?= htmlspecialchars($d['deskripsi'] ?? '') ?></textarea>
</div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="list.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include "../includes/footer.php"; ?>