<?php
/**
 * Script untuk update database yang sudah ada
 * Menambahkan role 'mahasiswa' dan kolom id_anggota di tbl_user
 * 
 * JALANKAN FILE INI SEKALI SAJA untuk update database yang sudah ada
 */

require "config/db.php";
$db = new db();

$errors = [];
$success = [];

try {
    // 1. Update enum role untuk menambahkan 'mahasiswa'
    $db->conn->query("ALTER TABLE tbl_user MODIFY COLUMN role ENUM('admin','petugas','mahasiswa') DEFAULT 'petugas'");
    $success[] = "Role 'mahasiswa' berhasil ditambahkan";
} catch (Exception $e) {
    $errors[] = "Error update role: " . $e->getMessage();
}

try {
    // 2. Tambahkan kolom id_anggota jika belum ada
    $check = $db->conn->query("SHOW COLUMNS FROM tbl_user LIKE 'id_anggota'");
    if ($check->num_rows == 0) {
        $db->conn->query("ALTER TABLE tbl_user ADD COLUMN id_anggota INT(11) DEFAULT NULL AFTER role");
        $db->conn->query("ALTER TABLE tbl_user ADD KEY id_anggota (id_anggota)");
        $db->conn->query("ALTER TABLE tbl_user ADD CONSTRAINT tbl_user_ibfk_1 FOREIGN KEY (id_anggota) REFERENCES tbl_anggota(id_anggota) ON DELETE SET NULL ON UPDATE CASCADE");
        $success[] = "Kolom id_anggota berhasil ditambahkan";
    } else {
        $success[] = "Kolom id_anggota sudah ada";
    }
} catch (Exception $e) {
    $errors[] = "Error tambah kolom id_anggota: " . $e->getMessage();
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Database</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="asset/css/custom.css">
</head>
<body class="bg-light">
<div class="container" style="max-width: 600px; margin-top: 50px;">
    <div class="card shadow p-4">
        <h3 class="text-center mb-4">Update Database</h3>
        
        <?php if (!empty($success)): ?>
        <div class="alert alert-success">
            <h5>Berhasil:</h5>
            <ul class="mb-0">
                <?php foreach($success as $msg): ?>
                <li><?= htmlspecialchars($msg) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>
        
        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <h5>Error:</h5>
            <ul class="mb-0">
                <?php foreach($errors as $msg): ?>
                <li><?= htmlspecialchars($msg) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>
        
        <?php if (empty($errors)): ?>
        <div class="alert alert-info">
            <strong>Database berhasil diupdate!</strong><br>
            Sekarang Anda bisa menggunakan role 'mahasiswa' untuk login.
        </div>
        <?php endif; ?>
        
        <div class="text-center">
            <a href="login.php" class="btn btn-primary">Kembali ke Login</a>
            <a href="reset_password.php" class="btn btn-secondary">Reset Password</a>
        </div>
    </div>
</div>
</body>
</html>





