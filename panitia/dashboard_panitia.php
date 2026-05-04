<?php
session_start();
include '../config/koneksi.php';

// Pastikan yang login adalah panitia (sesuaikan dengan nama level/role di sistem Anda)
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'panitia') {
    header("Location: ../login.php");
    exit();
}

$nama_panitia = isset($_SESSION['nama_lengkap']) ? $_SESSION['nama_lengkap'] : 'Panitia PPDB';

// Mengambil data statistik
$tot_pendaftar = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) as jml FROM pendaftaran"))['jml'];
$tot_tunggu    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) as jml FROM pendaftaran WHERE status_verifikasi='Menunggu'"))['jml'];
$tot_valid     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) as jml FROM pendaftaran WHERE status_verifikasi='Valid'"))['jml'];
$tot_tolak     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) as jml FROM pendaftaran WHERE status_verifikasi='Tidak Valid'"))['jml'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Panitia PPDB | SMK N 1 BRN</title>
    //Tailwind CSS
    <script src="https://cdn.tailwindcss.com"></script>
    //Google Fonts
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            
            <div class="flex items-center gap-3">
                <img src="../asset/logo.png" alt="Logo SMK" class="w-10 h-7 md:w-8 md:h-10 object-contain">
                
                <div>
                    <span class="font-bold text-slate-900 block leading-tight">Panel Panitia</span>
                    <span class="text-xs text-slate-500 font-medium">SMK N 1 BRN</span>
                </div>
            </div>

            <a href="../logout.php" class="bg-red-50 text-red-500 px-4 py-2 rounded-xl font-bold text-sm hover:bg-red-500 hover:text-white transition-all flex items-center gap-2">
                <i class="bi bi-box-arrow-left"></i> <span class="hidden md:inline">Logout</span>
            </a>
            
        </div>
    </div>
</nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <h1 class="text-2xl font-black text-slate-900">Selamat datang, <?= $nama_panitia ?>!</h1>
            <p class="text-slate-500 text-sm mt-1">Berikut adalah rekapitulasi data pendaftaran PPDB.</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-center">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Total Masuk</p>
                <h3 class="text-3xl font-black text-slate-800"><?= $tot_pendaftar ?></h3>
            </div>
            <div class="bg-amber-50 p-6 rounded-2xl border border-amber-100 shadow-sm flex flex-col justify-center">
                <p class="text-xs font-bold text-amber-500 uppercase tracking-widest mb-1">Menunggu</p>
                <h3 class="text-3xl font-black text-amber-600"><?= $tot_tunggu ?></h3>
            </div>
            <div class="bg-emerald-50 p-6 rounded-2xl border border-emerald-100 shadow-sm flex flex-col justify-center">
                <p class="text-xs font-bold text-emerald-500 uppercase tracking-widest mb-1">Valid</p>
                <h3 class="text-3xl font-black text-emerald-600"><?= $tot_valid ?></h3>
            </div>
            <div class="bg-red-50 p-6 rounded-2xl border border-red-100 shadow-sm flex flex-col justify-center">
                <p class="text-xs font-bold text-red-500 uppercase tracking-widest mb-1">Ditolak</p>
                <h3 class="text-3xl font-black text-red-600"><?= $tot_tolak ?></h3>
            </div>
        </div>

        <div class="bg-white rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50">
                <h2 class="text-lg font-bold text-slate-800"><i class="bi bi-table text-blue-600 me-2"></i>Daftar Pendaftar</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                            <th class="p-4 font-bold border-b border-slate-200">ID</th>
                            <th class="p-4 font-bold border-b border-slate-200">Nama Lengkap</th>
                            <th class="p-4 font-bold border-b border-slate-200">Kontak (WA)</th>
                            <th class="p-4 font-bold border-b border-slate-200 text-center">Status</th>
                            <th class="p-4 font-bold border-b border-slate-200 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <?php
                        $query = mysqli_query($conn, "SELECT * FROM pendaftaran ORDER BY id DESC");
                        while($row = mysqli_fetch_assoc($query)):
                            if($row['status_verifikasi'] == 'Valid') {
                                $badge = "bg-emerald-100 text-emerald-700";
                            } elseif($row['status_verifikasi'] == 'Tidak Valid') {
                                $badge = "bg-red-100 text-red-700";
                            } else {
                                $badge = "bg-amber-100 text-amber-700";
                            }
                        ?>
                        <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                            <td class="p-4 font-medium text-slate-500">#<?= $row['id'] ?></td>
                            <td class="p-4 font-bold text-slate-800">
                                <?= $row['nama_lengkap'] ?>
                                <span class="block text-xs text-slate-500 font-normal"><?= $row['nama_sekolah_asal'] ?? 'Asal Sekolah' ?></span>
                            </td>
                            <td class="p-4 text-slate-600"><?= $row['no_hp'] ?></td>
                            <td class="p-4 text-center">
                                <span class="px-3 py-1 rounded-full text-xs font-bold <?= $badge ?>">
                                    <?= $row['status_verifikasi'] ?>
                                </span>
                            </td>
                            <td class="p-4 text-center">
                                <a href="cek_berkas.php?id=<?= $row['id'] ?>" class="inline-flex items-center gap-1 bg-blue-600 text-white px-4 py-2 rounded-xl text-xs font-bold hover:bg-blue-700 transition-colors shadow-sm shadow-blue-200">
                                    <i class="bi bi-search"></i> Cek Berkas
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>