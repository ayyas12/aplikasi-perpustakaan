<?php
/**
 * Script untuk test login dan debug session
 * Hapus file ini setelah selesai testing
 */

session_start();
require "config/db.php";
$db = new db();

echo "<h3>Test Login & Session</h3>";
echo "<hr>";

// Test koneksi database
echo "<h4>1. Test Database Connection:</h4>";
if ($db->conn) {
    echo "✅ Database connected<br>";
} else {
    echo "❌ Database connection failed<br>";
}

// Test user di database
echo "<h4>2. Test Users di Database:</h4>";
$q = $db->conn->query("SELECT id_user, username, nama, role FROM tbl_user");
if ($q->num_rows > 0) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Username</th><th>Nama</th><th>Role</th></tr>";
    while($r = $q->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $r['id_user'] . "</td>";
        echo "<td>" . htmlspecialchars($r['username']) . "</td>";
        echo "<td>" . htmlspecialchars($r['nama']) . "</td>";
        echo "<td>" . htmlspecialchars($r['role']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "❌ Tidak ada user di database<br>";
}

// Test session
echo "<h4>3. Test Session:</h4>";
echo "Session ID: " . session_id() . "<br>";
echo "Session Status: " . (session_status() === PHP_SESSION_ACTIVE ? "Active" : "Not Active") . "<br>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// Test password
echo "<h4>4. Test Password Hash:</h4>";
$test_pass = "admin123";
$q = $db->conn->query("SELECT username, password FROM tbl_user WHERE username = 'admin' LIMIT 1");
if ($q->num_rows > 0) {
    $row = $q->fetch_assoc();
    $verify = password_verify($test_pass, $row['password']);
    echo "Username: " . htmlspecialchars($row['username']) . "<br>";
    echo "Password 'admin123' verify: " . ($verify ? "✅ TRUE" : "❌ FALSE") . "<br>";
    echo "Hash length: " . strlen($row['password']) . "<br>";
}

echo "<hr>";
echo "<a href='login.php'>Ke Halaman Login</a> | ";
echo "<a href='reset_password.php'>Reset Password</a>";
?>





