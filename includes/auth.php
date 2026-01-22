<?php
// Cek apakah sudah di root atau subfolder
$is_root = (strpos($_SERVER['PHP_SELF'], '/index.php') !== false || 
            strpos($_SERVER['PHP_SELF'], '/login.php') !== false ||
            basename($_SERVER['PHP_SELF']) == 'index.php' ||
            basename($_SERVER['PHP_SELF']) == 'login.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    $login_path = $is_root ? 'login.php' : '../login.php';
    header("Location: $login_path");
    exit;
}
?>
