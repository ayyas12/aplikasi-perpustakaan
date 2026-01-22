<?php
session_start();
require "../config/db.php";
require "../config/session.php";
$db = new db();
requireAdminOrPetugas();

$id = (int)$_GET['id'];
$db->conn->query("DELETE FROM tbl_kategori WHERE id_kategori=$id");
$_SESSION['success'] = "Kategori berhasil dihapus";
header("Location: list.php");
exit;
?>





