<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'user' || !isset($_GET['id'])) {
    header("Location: riwayat.php");
    exit();
}

$id_hasil = $_GET['id'];
$id_user = $_SESSION['id_user'];

// Ambil data hasil berdasarkan ID dan pastikan milik user yang login
$query = mysqli_query($conn, "SELECT h.*, j.nama_jurusan, j.deskripsi 
                              FROM hasil_konsultasi h 
                              JOIN jurusan j ON h.id_jurusan = j.id_jurusan 
                              WHERE h.id_hasil = '$id_hasil' AND h.id_user = '$id_user'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='riwayat.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Hasil Rekomendasi | SMK N 1 BRN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        @media print {
            .print-hidden { display: none !important; }
            body { background-color: white; }
        }
    </style>
</head>
<body class="bg-slate-50 p-6">
    <div class="max-w-2xl mx-auto bg-white border-4 border-blue-600 rounded-[3rem] p-10 shadow-xl text-center relative overflow-hidden">
        
        <div class="print-hidden mb-6 flex justify-between">
            <a href="riwayat.php" class="text-slate-500 font-bold text-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
            <button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded-xl text-xs font-bold"><i class="bi bi-printer"></i> Cetak Sekarang</button>
        </div>

        <div class="w-16 h-16 bg-blue-600 text-white rounded-2xl flex items-center justify-center text-3xl mx-auto mb-4">
            <i class="bi bi-trophy-fill"></i>
        </div>
        
        <p class="text-[10px] font-bold text-blue-600 uppercase tracking-[0.2em] mb-1">Hasil Rekomendasi Jurusan</p>
        <h2 class="text-3xl font-black text-slate-900 mb-4"><?php echo $data['nama_jurusan']; ?></h2>
        
        <div class="inline-block bg-slate-50 px-6 py-3 rounded-2xl mb-6">
            <span class="text-3xl font-black text-blue-600"><?php echo round($data['nilai_cf'] * 100, 2); ?>%</span>
            <p class="text-[10px] font-bold text-slate-400 uppercase">Tingkat Keyakinan</p>
        </div>

        <p class="text-slate-600 text-sm italic mb-8">"<?php echo $data['deskripsi']; ?>"</p>

        <div class="border-t border-dashed border-slate-200 pt-6">
            <p class="text-[10px] text-slate-400 uppercase font-bold tracking-widest">SMK N 1 BUMI RATU NUBAN</p>
            <p class="text-[9px] text-slate-400">Dicetak pada: <?php echo date('d/m/Y H:i', strtotime($data['tanggal'])); ?></p>
        </div>
    </div>

    <script>
        // Otomatis buka jendela print saat halaman dimuat (opsional)
        // window.print();
    </script>
</body>
</html>