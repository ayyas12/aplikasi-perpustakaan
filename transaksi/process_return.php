<?php
session_start();
require "../config/db.php";
$db = new db();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil detail buku berdasarkan peminjaman
$q = $db->conn->query("
    SELECT pd.id_buku 
    FROM tbl_peminjaman_detail pd
    WHERE pd.id_peminjaman = $id
");

if ($q->num_rows == 0) {
    $_SESSION['error'] = "Data transaksi tidak ditemukan";
    header("Location: list.php");
    exit;
}

// Mulai transaksi
$db->conn->begin_transaction();

try {

    // Update status peminjaman
    $db->conn->query("
        UPDATE tbl_peminjaman 
        SET status='selesai', tgl_kembali = NOW()
        WHERE id_peminjaman = $id
    ");

    // Update stok buku
    while ($d = $q->fetch_assoc()) {
        $id_buku = (int)$d['id_buku'];

        $db->conn->query("
            UPDATE tbl_buku 
            SET tersedia = tersedia + 1 
            WHERE id_buku = $id_buku
        ");
    }

    $db->conn->commit();
    $_SESSION['success'] = "Pengembalian berhasil";

} catch (Exception $e) {
    $db->conn->rollback();
    $_SESSION['error'] = "Gagal mengembalikan buku";
}

header("Location: list.php");
exit;
