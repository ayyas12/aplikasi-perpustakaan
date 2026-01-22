<?php
require "config/db.php";
$db = new db();

/* =============================
   KONFIGURASI
============================= */
$password_baru = "admin123";
$hash = password_hash($password_baru, PASSWORD_DEFAULT);

/* =============================
   FUNGSI UPDATE PASSWORD
============================= */
function updatePassword($conn, $username, $hash) {
    $stmt = $conn->prepare("UPDATE tbl_user SET password = ? WHERE username = ?");
    $stmt->bind_param("ss", $hash, $username);
    $stmt->execute();
    $stmt->close();
}

/* =============================
   UPDATE USER ADMIN & PETUGAS
============================= */
updatePassword($db->conn, 'admin', $hash);
updatePassword($db->conn, 'petugas', $hash);

/* =============================
   CEK STRUKTUR DATABASE
============================= */
// Cek kolom id_anggota
$check_column = $db->conn->query("SHOW COLUMNS FROM tbl_user LIKE 'id_anggota'");
$has_id_anggota = $check_column->num_rows > 0;

// Cek apakah mahasiswa sudah ada
$q_mhs = $db->conn->query("SELECT id_user FROM tbl_user WHERE username = 'mahasiswa' LIMIT 1");
$mhs_exists = $q_mhs->num_rows > 0;

/* =============================
   PROSES USER MAHASISWA
============================= */
$status_mahasiswa = '';

if ($mhs_exists) {
    updatePassword($db->conn, 'mahasiswa', $hash);
    $status_mahasiswa = "Password berhasil diperbarui.";
} else {
    // Buat data anggota dummy
    $db->conn->query("
        INSERT INTO tbl_anggota (nama, alamat, email, no_hp)
        VALUES ('Laras Widya Tri Utami', 'Jl. Viktor', 'mahasiswa@example.com', '081234567890')
    ");
    $id_anggota = $db->conn->insert_id;

    // Insert user mahasiswa baru
    if ($has_id_anggota) {
        $stmt = $db->conn->prepare("
            INSERT INTO tbl_user (username, password, nama, role, id_anggota)
            VALUES (?, ?, ?, 'mahasiswa', ?)
        ");
        $username = 'mahasiswa';
        $nama = 'Laras Widya Tri Utami';
        $stmt->bind_param("sssi", $username, $hash, $nama, $id_anggota);
    } else {
        $stmt = $db->conn->prepare("
            INSERT INTO tbl_user (username, password, nama, role)
            VALUES (?, ?, ?, 'mahasiswa')
        ");
        $username = 'mahasiswa';
        $nama = 'Laras Widya Tri Utami';
        $stmt->bind_param("sss", $username, $hash, $nama);
    }

    $stmt->execute();
    $stmt->close();
    $status_mahasiswa = "User mahasiswa berhasil dibuat.";
}

/* =============================
   TAMPILAN HTML
============================= */
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card shadow p-4" style="max-width: 550px; width:100%;">
        <h3 class="text-center mb-4">✅ Reset Password Berhasil</h3>

        <div class="alert alert-success">
            <p><strong>Username:</strong> admin</p>
            <p><strong>Password:</strong> <?= $password_baru ?></p>
            <hr>
            <p><strong>Username:</strong> petugas</p>
            <p><strong>Password:</strong> <?= $password_baru ?></p>
            <hr>
            <p><strong>Username:</strong> mahasiswa</p>
            <p><strong>Password:</strong> <?= $password_baru ?></p>
            <small class="text-muted"><?= $status_mahasiswa ?></small>
        </div>

        <div class="d-flex justify-content-center gap-2">
            <a href="login.php" class="btn btn-primary">Login Sekarang</a>

            <?php if (!$has_id_anggota): ?>
                <a href="update_database.php" class="btn btn-warning">Update Database</a>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>
