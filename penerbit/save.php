<?php
session_start();
require "../config/db.php";
require "../config/session.php";
$db = new db();
requireAdminOrPetugas();

$mode = $_POST['mode'] ?? '';
$nama = trim($db->esc($_POST['nama'] ?? ''));
$alamat = trim($db->esc($_POST['alamat'] ?? ''));

if(empty($nama)) {
    $_SESSION['error'] = "Nama penerbit harus diisi";
    header("Location: " . ($mode == 'add' ? 'add.php' : 'edit.php?id='.$_POST['id_penerbit']));
    exit;
}

$alamat_val = $alamat ? "'$alamat'" : 'NULL';

if($mode == 'add') {
    $db->conn->query("INSERT INTO tbl_penerbit(nama, alamat) VALUES('$nama', $alamat_val)");
    $_SESSION['success'] = "Penerbit berhasil ditambahkan";
} else {
    $id = (int)$_POST['id_penerbit'];
    $db->conn->query("UPDATE tbl_penerbit SET nama='$nama', alamat=$alamat_val WHERE id_penerbit=$id");
    $_SESSION['success'] = "Penerbit berhasil diupdate";
}

header("Location: list.php");
exit;
?>





