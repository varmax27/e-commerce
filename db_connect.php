<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "ecommerce_db";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// pastikan charset utf8mb4 agar penyimpanan teks aman
$conn->set_charset('utf8mb4');
