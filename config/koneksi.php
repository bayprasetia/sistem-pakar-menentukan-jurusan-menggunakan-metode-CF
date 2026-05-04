<?php
// Sesuaikan nama database dengan yang ada di phpMyAdmin kamu
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sistem_pakar_jurusan"; // Ganti jika nama databasemu berbeda

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>