<?php
session_start();
include '../config/koneksi.php'; 

if (isset($_POST['submit_daftar'])) {
    $id_user = $_SESSION['id_user'];
    
    // Ambil data teks dari form
    $nama_lengkap  = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $tempat_lahir  = mysqli_real_escape_string($conn, $_POST['tempat_lahir']);
    $tanggal_lahir = mysqli_real_escape_string($conn, $_POST['tanggal_lahir']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $agama         = mysqli_real_escape_string($conn, $_POST['agama']);
    $alamat_jalan  = mysqli_real_escape_string($conn, $_POST['alamat_jalan']);
    $desa          = mysqli_real_escape_string($conn, $_POST['desa']);
    $kecamatan     = mysqli_real_escape_string($conn, $_POST['kecamatan']);
    $jarak_sekolah = mysqli_real_escape_string($conn, $_POST['jarak_sekolah']);
    $no_hp         = mysqli_real_escape_string($conn, $_POST['no_hp']);

    // Folder tujuan pendaratan file
    $target_dir = "../asset/berkas/";

    // Fungsi untuk memproses upload
    function handleUpload($input_name, $dir, $prefix) {
        if ($_FILES[$input_name]['error'] === 4) return null;

        $tmp_name = $_FILES[$input_name]['tmp_name'];
        $filename = $_FILES[$input_name]['name'];
        $ext      = pathinfo($filename, PATHINFO_EXTENSION);
        $new_name = $prefix . "_" . time() . "_" . rand(10, 99) . "." . $ext;

        // Inilah fungsi move_uploaded_file yang sesungguhnya
        if (move_uploaded_file($tmp_name, $dir . $new_name)) {
            return $new_name;
        }
        return false;
    }

    // Proses pindahkan file satu per satu
    $file_kk    = handleUpload('file_kk', $target_dir, 'KK');
    $file_ktp   = handleUpload('file_ktp_ortu', $target_dir, 'KTP');
    $file_akta  = handleUpload('file_akta_lahir', $target_dir, 'AKTA');
    $file_foto  = handleUpload('file_pas_foto', $target_dir, 'FOTO');
    $file_kip   = handleUpload('file_kip', $target_dir, 'KIP');
    $file_pkh   = handleUpload('file_pkh', $target_dir, 'PKH');

    // Cek apakah berkas wajib berhasil diupload
    if ($file_kk && $file_ktp && $file_akta && $file_foto) {
        $sql = "INSERT INTO pendaftaran (id_user, nama_lengkap, tempat_lahir, tanggal_lahir, jenis_kelamin, agama, alamat_jalan, desa, kecamatan, jarak_sekolah, no_hp, file_kk, file_ktp_ortu, file_akta_lahir, file_pas_foto, file_kip, file_pkh, status_verifikasi) 
                VALUES ('$id_user', '$nama_lengkap', '$tempat_lahir', '$tanggal_lahir', '$jenis_kelamin', '$agama', '$alamat_jalan', '$desa', '$kecamatan', '$jarak_sekolah', '$no_hp', '$file_kk', '$file_ktp', '$file_akta', '$file_foto', '$file_kip', '$file_pkh', 'Menunggu')";

        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Berhasil Daftar!'); window.location='index.php';</script>";
        } else {
            echo "Error Database: " . mysqli_error($conn);
        }
    } else {
        echo "<script>alert('Gagal! Periksa folder asset/berkas atau ukuran file Anda.'); window.history.back();</script>";
    }
}