<?php 
include "../includes/header.php"; 
require "../config/db.php";
require "../config/session.php";
$db = new db();
requireAdminOrPetugas();

$id = (int)$_GET['id'];
$d = $db->conn->query("SELECT * FROM tbl_penerbit WHERE id_penerbit=$id")->fetch_assoc();

if(!$d) {
    header("Location: list.php");
    exit;
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Edit Penerbit</h3>
    <a href="list.php" class="btn btn-secondary">Kembali</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="save.php" method="post">
            <input type="hidden" name="mode" value="edit">
            <input type="hidden" name="id_penerbit" value="<?= $d['id_penerbit'] ?>">
            
            <div class="mb-3">
                <label class="form-label">Nama Penerbit <span class="text-danger">*</span></label>
                <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($d['nama']) ?>" required autofocus>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3"><?= htmlspecialchars($d['alamat'] ?? '') ?></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="list.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php include "../includes/footer.php"; ?>





