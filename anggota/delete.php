<?php
session_start();
require "../config/db.php";
require "../config/session.php";
$db = new db();
requireAdminOrPetugas();

$id = (int)$_GET['id'];
$db->conn->query("DELETE FROM tbl_anggota WHERE id_anggota=$id");
$_SESSION['success'] = "Anggota berhasil dihapus";
header("Location: list.php");
exit;
?>
