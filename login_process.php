<?php
session_start();
require "config/db.php";
$db = new db();

// Cek apakah request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

// Ambil input form
$user = trim($db->esc($_POST['username'] ?? ""));
$pass = trim($_POST['password'] ?? "");

// Validasi input
if (empty($user) || empty($pass)) {
    $_SESSION['error'] = "Username dan password harus diisi";
    header("Location: login.php");
    exit;
}

// Query user dengan prepared statement untuk keamanan
$stmt = $db->conn->prepare("SELECT * FROM tbl_user WHERE username = ? LIMIT 1");
$stmt->bind_param("s", $user);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    
    // Cek password hash
    if (password_verify($pass, $row['password'])) {
        // Simpan session login
        $_SESSION['login'] = true;
        $_SESSION['nama'] = $row['nama'];
        $_SESSION['role'] = $row['role'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['id_user'] = $row['id_user'];
        $_SESSION['id_anggota'] = $row['id_anggota'] ?? null;
        
        header("Location: index.php");
        exit;
    } else {
        $_SESSION['error'] = "Password salah";
        header("Location: login.php");
        exit;
    }
} else {
    $_SESSION['error'] = "Username tidak ditemukan";
    header("Location: login.php");
    exit;
}

$stmt->close();
?>
