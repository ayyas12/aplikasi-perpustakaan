<?php
session_start();
require "../config/db.php";
require "../config/session.php";
$db = new db();
requireAdminOrPetugas();

$mode = $_POST['mode'] ?? '';
$isbn = $db->esc($_POST['isbn'] ?? '');
$judul = $db->esc($_POST['judul'] ?? '');
$pengarang = $db->esc($_POST['pengarang'] ?? '');
$id_kategori = !empty($_POST['id_kategori']) ? (int)$_POST['id_kategori'] : 'NULL';
$id_penerbit = !empty($_POST['id_penerbit']) ? (int)$_POST['id_penerbit'] : 'NULL';
$tahun_terbit = !empty($_POST['tahun_terbit']) ? (int)$_POST['tahun_terbit'] : 'NULL';
$jumlah = !empty($_POST['jumlah']) ? (int)$_POST['jumlah'] : 1;
$deskripsi = $db->esc($_POST['deskripsi'] ?? '');

if($mode == 'add'){
    $isbn_val = $isbn ? "'$isbn'" : 'NULL';
    $pengarang_val = $pengarang ? "'$pengarang'" : 'NULL';
    $deskripsi_val = $deskripsi ? "'$deskripsi'" : 'NULL';
    
    $db->conn->query("INSERT INTO tbl_buku(isbn, judul, pengarang, id_kategori, id_penerbit, tahun_terbit, jumlah, tersedia, deskripsi) 
                      VALUES($isbn_val, '$judul', $pengarang_val, $id_kategori, $id_penerbit, $tahun_terbit, $jumlah, $jumlah, $deskripsi_val)");
} else {
    $id = (int)$_POST['id_buku'];
    $isbn_val = $isbn ? "'$isbn'" : 'NULL';
    $pengarang_val = $pengarang ? "'$pengarang'" : 'NULL';
    $deskripsi_val = $deskripsi ? "'$deskripsi'" : 'NULL';
    
    // Hitung selisih jumlah untuk update tersedia
    $old = $db->conn->query("SELECT jumlah, tersedia FROM tbl_buku WHERE id_buku=$id")->fetch_assoc();
    $selisih = $jumlah - ($old['jumlah'] ?? 0);
    $tersedia_baru = max(0, ($old['tersedia'] ?? 0) + $selisih);
    
    $db->conn->query("UPDATE tbl_buku SET 
                      isbn=$isbn_val, 
                      judul='$judul', 
                      pengarang=$pengarang_val, 
                      id_kategori=$id_kategori, 
                      id_penerbit=$id_penerbit, 
                      tahun_terbit=$tahun_terbit, 
                      jumlah=$jumlah, 
                      tersedia=$tersedia_baru,
                      deskripsi=$deskripsi_val 
                      WHERE id_buku=$id");
}

$_SESSION['success'] = $mode == 'add' ? "Buku berhasil ditambahkan" : "Buku berhasil diupdate";
header("Location: list.php");
exit;
?>