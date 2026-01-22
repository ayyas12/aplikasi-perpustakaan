<?php
session_start();
require "../config/db.php";
require "../config/session.php";
$db = new db();
requireAdminOrPetugas();

$mode = $_POST['mode'] ?? '';
$nama = trim($db->esc($_POST['nama'] ?? ''));

if(empty($nama)) {
    $_SESSION['error'] = "Nama kategori harus diisi";
    header("Location: " . ($mode == 'add' ? 'add.php' : 'edit.php?id='.$_POST['id_kategori']));
    exit;
}

if($mode == 'add') {
    $db->conn->query("INSERT INTO tbl_kategori(nama) VALUES('$nama')");
    $_SESSION['success'] = "Kategori berhasil ditambahkan";
} else {
    $id = (int)$_POST['id_kategori'];
    $db->conn->query("UPDATE tbl_kategori SET nama='$nama' WHERE id_kategori=$id");
    $_SESSION['success'] = "Kategori berhasil diupdate";
}

header("Location: list.php");
exit;
?>





