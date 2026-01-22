<?php
require "../config/db.php";
require "../config/session.php";
$db = new db();
requireAdminOrPetugas();

$id = (int)($_GET['id'] ?? 0);

// Ambil data header
$p = $db->conn->query("
    SELECT 
        p.*, 
        a.nama AS nama_anggota,
        u.nama AS nama_petugas
    FROM tbl_peminjaman p
    JOIN tbl_anggota a ON p.id_anggota = a.id_anggota
    LEFT JOIN tbl_user u ON p.id_user = u.id_user
    WHERE p.id_peminjaman = $id
")->fetch_assoc();

if(!$p){
    echo "Data tidak ditemukan";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Peminjaman</title>
    <style>
        body { font-family: Arial; }
        table { border-collapse: collapse; width: 100%; margin-top:10px;}
        th, td { border:1px solid #000; padding:6px; font-size:12px;}
    </style>
</head>
<body onload="window.print()">

<h3>Laporan Peminjaman Perpustakaan</h3>
<hr>

<p>
    <b>ID Transaksi:</b> <?= $p['id_peminjaman'] ?><br>
    <b>Nama Anggota:</b> <?= htmlspecialchars($p['nama_anggota']) ?><br>
    <b>Petugas:</b> <?= $p['nama_petugas'] ?? '-' ?><br>
    <b>Tanggal Pinjam:</b> <?= $p['tgl_pinjam'] ?><br>
    <b>Tanggal Kembali:</b> <?= $p['tgl_kembali'] ?? '-' ?><br>
    <b>Status:</b> <?= strtoupper($p['status']) ?>
</p>

<table>
<tr>
    <th>No</th>
    <th>Judul Buku</th>
    <th>Qty</th>
    <th>Denda</th>
</tr>

<?php
$no=1;
$q = $db->conn->query("
    SELECT pd.*, b.judul
    FROM tbl_peminjaman_detail pd
    JOIN tbl_buku b ON pd.id_buku = b.id_buku
    WHERE pd.id_peminjaman = $id
");

while($d=$q->fetch_assoc()):
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($d['judul']) ?></td>
    <td><?= $d['qty'] ?></td>
    <td><?= number_format($d['denda'],0,',','.') ?></td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>
