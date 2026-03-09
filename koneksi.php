<?php
// File: koneksi.php
$host = 'localhost';
$user = 'root';      // default Laragon
$password = '';      // default Laragon (kosong)
$database = 'lab_uniska';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Set charset ke UTF-8
$conn->set_charset("utf8");
?>