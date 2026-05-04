<?php
include '../config/koneksi.php';
session_start();

// Proteksi Halaman Admin
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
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
        /* Menghilangkan scrollbar pada sidebar */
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
                <a href="index.php" class="flex items-center gap-3 p-3.5 hover:bg-blue-800 rounded-2xl transition-all group">
                    <i class="bi bi-speedometer2 text-lg opacity-70 group-hover:opacity-100"></i> 
                    <span class="font-medium">Dashboard</span>
                </a>
                <!-- PERUBAHAN: Link dan Teks diubah ke Minat & Bakat -->
                <a href="minatbakat.php" class="flex items-center gap-3 p-3.5 hover:bg-blue-800 rounded-2xl transition-all group">
                    <i class="bi bi-list-check text-lg opacity-70 group-hover:opacity-100"></i> 
                    <span class="font-medium">Data Minat & Bakat</span>
                </a>
                <a href="jurusan.php" class="flex items-center gap-3 p-3.5 hover:bg-blue-800 rounded-2xl transition-all group">
                    <i class="bi bi-mortarboard text-lg opacity-70 group-hover:opacity-100"></i> 
                    <span class="font-medium">Data Jurusan</span>
                </a>
                <a href="basis_pengetahuan.php" class="flex items-center gap-3 p-3.5 hover:bg-blue-800 rounded-2xl transition-all group">
                    <i class="bi bi-journal-text text-lg opacity-70 group-hover:opacity-100"></i> 
                    <span class="font-medium">Basis Pengetahuan</span>
                </a>
                <a href="laporan.php" class="flex items-center gap-3 p-3.5 hover:bg-blue-800 rounded-2xl transition-all group">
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
                
                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none mb-1">Logged in as</p>
                        <p class="text-sm font-black text-blue-600"><?php echo htmlspecialchars($_SESSION['username']); ?></p>
                    </div>
                    <div class="w-10 h-10 bg-gradient-to-tr from-blue-600 to-blue-400 text-white rounded-2xl flex items-center justify-center font-bold shadow-lg shadow-blue-200 border-2 border-white ring-1 ring-blue-100">
                        <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                    </div>
                </div>
            </header>

            <main class="p-4 md:p-8 lg:p-10 flex-1">