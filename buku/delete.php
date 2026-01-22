<?php
session_start();
require "../config/db.php";
require "../config/session.php";
$db = new db();
requireAdminOrPetugas();

$id = (int)$_GET['id'];
$db->conn->query("DELETE FROM tbl_buku WHERE id_buku=$id");
$_SESSION['success'] = "Buku berhasil dihapus";
header("Location: list.php");
exit;
?>