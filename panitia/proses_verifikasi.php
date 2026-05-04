<?php
session_start();
include '../config/koneksi.php';

if (isset($_POST['simpan_verifikasi'])) {
    
    $id = $_POST['id'];
    $status_verifikasi = $_POST['status_verifikasi'];
    $catatan_panitia = $_POST['catatan_panitia'];

    // Update data di database
    $query = "UPDATE pendaftaran SET 
                status_verifikasi = '$status_verifikasi', 
                catatan_panitia = '$catatan_panitia' 
              WHERE id = '$id'";

    $update = mysqli_query($conn, $query);

    if ($update) {
        echo "<script>
                alert('Status verifikasi berhasil disimpan!');
                window.location.href = 'dashboard_panitia.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menyimpan data!');
                window.history.back();
              </script>";
    }
} else {
    header("Location: dashboard_panitia.php");
}
?>