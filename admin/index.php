<?php
include '../config/koneksi.php';
session_start();

// Proteksi Halaman Admin
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Ambil data statistik dari database untuk ditampilkan di kartu dasbor
// PERBAIKAN: Mengganti tabel gejala menjadi minatbakat
$total_minatbakat = mysqli_num_rows(mysqli_query($conn, "SELECT id_minatbakat FROM minatbakat"));
$total_jurusan = mysqli_num_rows(mysqli_query($conn, "SELECT id_jurusan FROM jurusan"));
$total_rule = mysqli_num_rows(mysqli_query($conn, "SELECT id_rule FROM basis_pengetahuan"));
$total_laporan = mysqli_num_rows(mysqli_query($conn, "SELECT id_hasil FROM hasil_konsultasi"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Admin Panel | SMK N 1 BRN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; overflow-x: hidden; }
        #sidebar { transition: all 0.3s ease-in-out; }
        nav::-webkit-scrollbar { display: none; }
        nav { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <div id="overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-40 hidden md:hidden"></div>

    <div class="flex min-h-screen">
        
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-72 bg-blue-900 text-white transform -translate-x-full md:translate-x-0 md:static md:inset-0 shadow-2xl flex flex-col">
            <div class="p-6 flex items-center justify-between border-b border-blue-800/50">
                <div class="flex items-center gap-3">
                    <img src="../asset/logo.png" alt="Logo SMK" class="w-9 h-9 object-contain bg-white rounded-xl p-1 shadow-lg">
                    <span class="font-bold text-xl tracking-tight">Admin Panel</span>
                </div>
                <button onclick="toggleSidebar()" class="md:hidden p-2 hover:bg-blue-800 rounded-lg transition-colors">
                    <i class="bi bi-x-lg text-xl"></i>
                </button>
            </div>
            
            <nav class="flex-1 p-4 space-y-1.5 overflow-y-auto mt-2">
                <a href="index.php" class="flex items-center gap-3 p-3.5 bg-blue-800 text-white shadow-lg rounded-2xl transition-all group">
                    <i class="bi bi-speedometer2 text-lg opacity-100"></i> 
                    <span class="font-medium">Dashboard</span>
                </a>
                <a href="minatbakat.php" class="flex items-center gap-3 p-3.5 hover:bg-blue-800 text-slate-300 hover:text-white rounded-2xl transition-all group">
                    <i class="bi bi-list-check text-lg opacity-70 group-hover:opacity-100"></i> 
                    <span class="font-medium">Data Minat & Bakat</span>
                </a>
                <a href="jurusan.php" class="flex items-center gap-3 p-3.5 hover:bg-blue-800 text-slate-300 hover:text-white rounded-2xl transition-all group">
                    <i class="bi bi-mortarboard text-lg opacity-70 group-hover:opacity-100"></i> 
                    <span class="font-medium">Data Jurusan</span>
                </a>
                <a href="basis_pengetahuan.php" class="flex items-center gap-3 p-3.5 hover:bg-blue-800 text-slate-300 hover:text-white rounded-2xl transition-all group">
                    <i class="bi bi-journal-text text-lg opacity-70 group-hover:opacity-100"></i> 
                    <span class="font-medium">Basis Pengetahuan</span>
                </a>
                <a href="laporan.php" class="flex items-center gap-3 p-3.5 hover:bg-blue-800 text-slate-300 hover:text-white rounded-2xl transition-all group">
                    <i class="bi bi-file-earmark-bar-graph text-lg opacity-70 group-hover:opacity-100"></i> 
                    <span class="font-medium">Laporan Hasil</span>
                </a>
            </nav>

            <div class="p-4 border-t border-blue-800/50">
                <a href="../logout.php" class="flex items-center gap-3 p-3.5 bg-red-500/10 text-red-400 rounded-2xl hover:bg-red-500 hover:text-white transition-all font-bold">
                    <i class="bi bi-box-arrow-left text-lg"></i> Logout
                </a>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0 h-screen overflow-y-auto">
            
            <header class="bg-white/80 backdrop-blur-md border-b border-slate-200 px-4 md:px-8 py-3.5 flex items-center justify-between sticky top-0 z-30 shadow-sm">
                <div class="flex items-center gap-3">
                    <button onclick="toggleSidebar()" class="md:hidden p-2.5 text-blue-900 bg-blue-50 rounded-xl hover:bg-blue-100 active:scale-95 transition-all">
                        <i class="bi bi-list text-2xl"></i>
                    </button>
                    <div class="hidden sm:block">
                        <h2 class="text-xs font-bold text-slate-400 uppercase tracking-widest leading-none mb-1">Instansi</h2>
                        <h1 class="text-sm md:text-base font-extrabold text-slate-800 truncate">SMK N 1 BRN</h1>
                    </div>
                </div>
    
                <div class="flex items-center gap-2 md:gap-3">
                    <div class="text-right hidden sm:block">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none mb-1">Logged in as</p>
                        <p class="text-sm font-black text-blue-600"><?php echo htmlspecialchars($_SESSION['username']); ?></p>
                    </div>
                    
                    <div class="w-10 h-10 shrink-0 bg-gradient-to-tr from-blue-600 to-blue-400 text-white rounded-2xl flex items-center justify-center font-bold shadow-lg shadow-blue-200 border-2 border-white ring-1 ring-blue-100">
                        <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                    </div>

                    <a href="../logout.php" title="Logout" class="w-10 h-10 shrink-0 bg-red-50 text-red-500 rounded-2xl flex items-center justify-center font-bold border border-red-100 hover:bg-red-500 hover:text-white transition-all shadow-sm">
                        <i class="bi bi-box-arrow-right text-lg"></i>
                    </a>
                </div>
            </header>

            <main class="p-4 md:p-8 lg:p-10 flex-1">
                
                <div class="mb-8">
                    <h1 class="text-xl md:text-3xl font-black text-slate-900">Halo, Selamat Datang! 👋</h1>
                    <p class="text-sm md:text-base text-slate-500 mt-1">Berikut adalah ringkasan status sistem pakar penentuan jurusan hari ini.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-10">
                    <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm flex items-center gap-5 hover:border-blue-300 hover:shadow-md transition-all">
                        <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center shrink-0">
                            <i class="bi bi-list-check text-2xl"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate">Minat & Bakat</p>
                            <h3 class="text-xl md:text-2xl font-black text-slate-800"><?php echo $total_minatbakat; ?></h3>
                        </div>
                    </div>

                    <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm flex items-center gap-5 hover:border-emerald-300 hover:shadow-md transition-all">
                        <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center shrink-0">
                            <i class="bi bi-mortarboard text-2xl"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate">Total Jurusan</p>
                            <h3 class="text-xl md:text-2xl font-black text-slate-800"><?php echo $total_jurusan; ?></h3>
                        </div>
                    </div>

                    <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm flex items-center gap-5 hover:border-amber-300 hover:shadow-md transition-all">
                        <div class="w-14 h-14 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center shrink-0">
                            <i class="bi bi-journal-text text-2xl"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate">Basis Aturan</p>
                            <h3 class="text-xl md:text-2xl font-black text-slate-800"><?php echo $total_rule; ?></h3>
                        </div>
                    </div>

                    <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm flex items-center gap-5 hover:border-indigo-300 hover:shadow-md transition-all">
                        <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center shrink-0">
                            <i class="bi bi-people text-2xl"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate">Total Konsultasi</p>
                            <h3 class="text-xl md:text-2xl font-black text-slate-800"><?php echo $total_laporan; ?></h3>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <i class="bi bi-clock-history text-blue-600"></i> Laporan Tes Terbaru
                        </h3>
                        <a href="laporan.php" class="text-blue-600 text-xs font-bold hover:underline">Lihat Semua Data</a>
                    </div>
                    <div class="overflow-x-auto w-full">
                        <table class="w-full text-left whitespace-nowrap">
                            <thead class="bg-slate-50 text-slate-400 text-[10px] uppercase tracking-widest font-bold">
                                <tr>
                                    <th class="px-6 py-4">Nama Siswa</th>
                                    <th class="px-6 py-4">Rekomendasi Jurusan</th>
                                    <th class="px-6 py-4 text-center">Nilai CF</th>
                                    <th class="px-6 py-4">Tanggal Tes</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm">
                                <?php
                                $q_laporan = mysqli_query($conn, "SELECT h.*, u.nama_lengkap, j.nama_jurusan 
                                             FROM hasil_konsultasi h
                                             JOIN users u ON h.id_user = u.id_user
                                             JOIN jurusan j ON h.id_jurusan = j.id_jurusan
                                             ORDER BY h.tanggal DESC LIMIT 5");
                                
                                if(mysqli_num_rows($q_laporan) > 0) {
                                    while($row = mysqli_fetch_array($q_laporan)){
                                ?>
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="px-6 py-4 font-bold text-slate-700"><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                    <td class="px-6 py-4 text-blue-600 font-bold"><?php echo htmlspecialchars($row['nama_jurusan']); ?></td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-lg text-xs font-black">
                                            <?php echo round($row['nilai_cf'] * 100, 2); ?>%
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-slate-400 font-medium"><?php echo date('d M Y, H:i', strtotime($row['tanggal'])); ?></td>
                                </tr>
                                <?php 
                                    } 
                                } else { 
                                    echo "<tr><td colspan='4' class='p-10 text-center text-slate-400 italic'>Belum ada siswa yang melakukan tes.</td></tr>"; 
                                } 
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </main>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            
            sidebar.classList.toggle('-translate-x-full');
            
            if (sidebar.classList.contains('-translate-x-full')) {
                overlay.classList.add('hidden');
                document.body.style.overflow = 'auto';
            } else {
                overlay.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        }
    </script>
</body>
</html>