<?php
session_start();
require "../config/db.php";
require "../config/session.php";
$db = new db();
requireAdminOrPetugas();

$id = (int)$_GET['id'];
$db->conn->query("DELETE FROM tbl_penerbit WHERE id_penerbit=$id");
$_SESSION['success'] = "Penerbit berhasil dihapus";
header("Location: list.php");
exit;
?>





