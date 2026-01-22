<?php
session_start();
require "../config/db.php";
require "../config/session.php";
$db = new db();

// Cek apakah request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: borrow.php");
    exit;
}

$id_anggota = (int)$_POST['id_anggota'];
$id_buku = $_POST['id_buku'] ?? [];
$tgl_pinjam = $db->esc($_POST['tgl_pinjam'] ?? date('Y-m-d'));
$tgl_kembali = $db->esc($_POST['tgl_kembali'] ?? null);
$id_user = isset($_SESSION['id_user']) ? (int)$_SESSION['id_user'] : null;

// Validasi
if (!$id_anggota || empty($id_buku)) {
    $_SESSION['error'] = "Anggota dan buku harus dipilih";
    header("Location: borrow.php");
    exit;
}

// Pastikan id_buku adalah array
if (!is_array($id_buku)) {
    $id_buku = [$id_buku];
}

// Cek apakah semua buku tersedia
$buku_ids = array_map('intval', $id_buku);
$buku_list = implode(',', $buku_ids);
$q_check = $db->conn->query("SELECT id_buku, judul, tersedia FROM tbl_buku WHERE id_buku IN ($buku_list)");

$buku_tidak_tersedia = [];
while($b = $q_check->fetch_assoc()) {
    if ($b['tersedia'] <= 0) {
        $buku_tidak_tersedia[] = $b['judul'];
    }
}

if (!empty($buku_tidak_tersedia)) {
    $_SESSION['error'] = "Buku berikut tidak tersedia: " . implode(', ', $buku_tidak_tersedia);
    header("Location: borrow.php");
    exit;
}

// Mulai transaksi
$db->conn->begin_transaction();

try {
    // 1. Insert ke tbl_peminjaman
    $tgl_kembali_val = $tgl_kembali ? "'$tgl_kembali'" : 'NULL';
    $id_user_val = $id_user ? $id_user : 'NULL';
    
    $db->conn->query("
        INSERT INTO tbl_peminjaman(id_anggota, id_user, tgl_pinjam, tgl_kembali, status) 
        VALUES($id_anggota, $id_user_val, '$tgl_pinjam', $tgl_kembali_val, 'dipinjam')
    ");
    
    $id_peminjaman = $db->conn->insert_id;
    
    // 2. Insert detail untuk setiap buku
    foreach($buku_ids as $id_b) {
        $db->conn->query("
            INSERT INTO tbl_peminjaman_detail(id_peminjaman, id_buku, qty) 
            VALUES($id_peminjaman, $id_b, 1)
        ");
        
        // 3. Kurangi stok tersedia
        $db->conn->query("UPDATE tbl_buku SET tersedia = tersedia - 1 WHERE id_buku = $id_b");
    }
    
    // Commit transaksi
    $db->conn->commit();
    
    $_SESSION['success'] = "Peminjaman berhasil! Total " . count($buku_ids) . " buku dipinjam.";
    
    if (isMahasiswa()) {
        header("Location: my_loans.php");
    } else {
        header("Location: list.php");
    }
    exit;
    
} catch (Exception $e) {
    // Rollback jika error
    $db->conn->rollback();
    $_SESSION['error'] = "Error: " . $e->getMessage();
    header("Location: borrow.php");
    exit;
}
?>
