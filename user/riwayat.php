<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'user') {
    header("Location: ../login.php");
    exit();
}

$id_user = $_SESSION['id_user'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Konsultasi | SMK N 1 BRN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-slate-50 text-slate-800">

    <nav class="bg-white/80 backdrop-blur-md border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-5xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="index.php" class="text-slate-500 hover:text-blue-600 transition-colors flex items-center gap-2 text-sm font-bold">
                <i class="bi bi-arrow-left"></i> Dashboard
            </a>
            <span class="font-black text-slate-900 tracking-tight">Riwayat Tes</span>
            <div class="w-10"></div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 py-8 md:py-12">
        <div class="mb-8">
            <h1 class="text-2xl md:text-3xl font-black text-slate-900 mb-2">Riwayat Konsultasi Anda</h1>
            <p class="text-slate-500 text-sm md:text-base">Daftar hasil diagnosa pemilihan jurusan yang telah Anda lakukan.</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-[2.5rem] shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left whitespace-nowrap">
                    <thead class="bg-slate-50 text-slate-400 text-[10px] uppercase tracking-widest font-bold">
                        <tr>
                            <th class="px-8 py-5 text-center">No</th>
                            <th class="px-8 py-5">Rekomendasi Jurusan</th>
                            <th class="px-8 py-5 text-center">Nilai Keyakinan</th>
                            <th class="px-8 py-5 text-center">Tanggal Tes</th>
                            <th class="px-8 py-5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        <?php
                        $no = 1;
                        $sql = "SELECT h.*, j.nama_jurusan 
                                FROM hasil_konsultasi h 
                                JOIN jurusan j ON h.id_jurusan = j.id_jurusan 
                                WHERE h.id_user = '$id_user' 
                                ORDER BY h.tanggal DESC";
                        $q = mysqli_query($conn, $sql);

                        if(mysqli_num_rows($q) > 0) {
                            while($d = mysqli_fetch_array($q)) {
                        ?>
                        <tr class="hover:bg-blue-50/30 transition-colors">
                            <td class="px-8 py-5 text-slate-400 font-medium text-center"><?php echo $no++; ?></td>
                            <td class="px-8 py-5 font-black text-slate-800 uppercase tracking-tight">
                                <?php echo $d['nama_jurusan']; ?>
                            </td>
                            <td class="px-8 py-5 text-center">
                                <span class="px-3 py-1.5 bg-blue-100 text-blue-700 rounded-xl font-black text-xs">
                                    <?php echo round($d['nilai_cf'] * 100, 2); ?>%
                                </span>
                            </td>
                            <td class="px-8 py-5 text-center text-slate-500 font-medium">
                                <?php echo date('d M Y, H:i', strtotime($d['tanggal'])); ?>
                            </td>
                            <td class="px-8 py-5 text-center">
                                <button onclick="cetakHasil(<?php echo $d['id_hasil']; ?>)" class="text-blue-600 hover:text-white font-bold px-4 py-2 bg-blue-50 hover:bg-blue-600 rounded-xl transition-all inline-flex items-center gap-2 text-xs">
                                    <i class="bi bi-printer"></i> Cetak
                                </button>
                            </td>
                        </tr>
                        <?php 
                            } 
                        } else {
                            echo "<tr><td colspan='5' class='px-8 py-20 text-center text-slate-400 italic font-medium'>Anda belum memiliki riwayat konsultasi.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        function cetakHasil(id) {
        // Kita arahkan ke file cetak_hasil.php yang akan kita buat di bawah
        window.location.href = 'cetak_hasil.php?id=' + id;
    }
    </script>
</body>
</html>