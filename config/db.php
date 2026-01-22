<?php
// config/db.php
class db {
    public $conn;

    function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "db_perpustakaan");

        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }

        // set karakter biar aman
        $this->conn->set_charset("utf8mb4");
    }

    // fungsi untuk mengamankan input
    function esc($str) {
        return $this->conn->real_escape_string($str);
    }
}
?>
