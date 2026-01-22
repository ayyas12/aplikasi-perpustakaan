<?php
session_start();
require "../config/db.php";
require "../config/session.php";
$db = new db();
requireAdminOrPetugas();

$mode = $_POST['mode'] ?? '';
$nama = $db->esc($_POST['nama'] ?? '');
$alamat = $db->esc($_POST['alamat'] ?? '');
$email = $db->esc($_POST['email'] ?? '');
$no_hp = $db->esc($_POST['no_hp'] ?? '');
$tgl_daftar = $db->esc($_POST['tgl_daftar'] ?? date('Y-m-d'));

if($mode == 'add'){
    $alamat_val = $alamat ? "'$alamat'" : 'NULL';
    $email_val = $email ? "'$email'" : 'NULL';
    $no_hp_val = $no_hp ? "'$no_hp'" : 'NULL';
    
    $db->conn->query("INSERT INTO tbl_anggota(nama, alamat, email, no_hp, tgl_daftar) 
                      VALUES('$nama', $alamat_val, $email_val, $no_hp_val, '$tgl_daftar')");
} else {
    $id = (int)$_POST['id_anggota'];
    $alamat_val = $alamat ? "'$alamat'" : 'NULL';
    $email_val = $email ? "'$email'" : 'NULL';
    $no_hp_val = $no_hp ? "'$no_hp'" : 'NULL';
    
    $db->conn->query("UPDATE tbl_anggota SET 
                      nama='$nama', 
                      alamat=$alamat_val, 
                      email=$email_val, 
                      no_hp=$no_hp_val, 
                      tgl_daftar='$tgl_daftar' 
                      WHERE id_anggota=$id");
}

$_SESSION['success'] = $mode == 'add' ? "Anggota berhasil ditambahkan" : "Anggota berhasil diupdate";
header("Location: list.php");
exit;
?>