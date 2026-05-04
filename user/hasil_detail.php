<?php
session_start();
include '../config/koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: riwayat.php");
    exit();
}

$id_hasil = $_GET['id'];
$id_user = $_SESSION['id_user'];

$sql = "SELECT h.*, j.nama_jurusan, j.deskripsi 
        FROM hasil_konsultasi h 
        JOIN jurusan j ON h.id_jurusan = j.id_jurusan 
        WHERE h.id_hasil = '$id_hasil' AND h.id_user = '$id_user'";
$q = mysqli_query($conn, $sql);
$d = mysqli_fetch_array($q);

if (!$d) { echo "Data tidak ditemukan."; exit(); }
?>

<script>window.onload = function() { window.print(); }</script>