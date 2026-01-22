<?php 
include "../includes/header.php"; 
require "../config/db.php";
require "../config/session.php";
$db = new db();
requireAdminOrPetugas();

$id = (int)$_GET['id'];
$d = $db->conn->query("SELECT * FROM tbl_kategori WHERE id_kategori=$id")->fetch_assoc();

if(!$d) {
    header("Location: list.php");
    exit;
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Edit Kategori</h3>
    <a href="list.php" class="btn btn-secondary">Kembali</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="save.php" method="post">
            <input type="hidden" name="mode" value="edit">
            <input type="hidden" name="id_kategori" value="<?= $d['id_kategori'] ?>">
            
            <div class="mb-3">
                <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($d['nama']) ?>" required autofocus>
            </div>
            
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="list.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php include "../includes/footer.php"; ?>





