<?php
// Session Management
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fungsi untuk cek apakah user sudah login
function isLoggedIn() {
    return isset($_SESSION['login']) && $_SESSION['login'] === true;
}

// Fungsi untuk cek role user
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function isPetugas() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'petugas';
}

function isMahasiswa() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'mahasiswa';
}

// Fungsi untuk redirect jika belum login
function requireLogin() {
    if (!isLoggedIn()) {
        // Deteksi path (root atau subfolder)
        $is_root = (strpos($_SERVER['PHP_SELF'], '/index.php') !== false || 
                    strpos($_SERVER['PHP_SELF'], '/login.php') !== false ||
                    basename($_SERVER['PHP_SELF']) == 'index.php');
        $login_path = $is_root ? 'login.php' : '../login.php';
        header('Location: ' . $login_path);
        exit();
    }
}

// Fungsi untuk redirect jika bukan Admin
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: ../index.php');
        exit();
    }
}

// Fungsi untuk redirect jika bukan Admin atau Petugas
function requireAdminOrPetugas() {
    requireLogin();
    if (!isAdmin() && !isPetugas()) {
        header('Location: ../index.php');
        exit();
    }
}

// Fungsi untuk redirect jika bukan Mahasiswa
function requireMahasiswa() {
    requireLogin();
    if (!isMahasiswa()) {
        header('Location: ../index.php');
        exit();
    }
}

// Fungsi untuk logout
function logout() {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit();
}
?>

