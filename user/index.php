<?php
session_start();
include '../config/koneksi.php';

// Proteksi: Cek apakah yang login adalah user/siswa
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'user') {
    header("Location: ../login.php");
    exit();
}

$id_user = $_SESSION['id_user'];
$nama_user = $_SESSION['nama_lengkap'];

// Ambil riwayat konsultasi terakhir user
$q_riwayat = mysqli_query($conn, "SELECT h.*, j.nama_jurusan 
             FROM hasil_konsultasi h 
             JOIN jurusan j ON h.id_jurusan = j.id_jurusan 
             WHERE h.id_user = '$id_user' 
             ORDER BY h.tanggal DESC LIMIT 1");
$data_terakhir = mysqli_fetch_array($q_riwayat);

// TAMBAHAN: Cek status pendaftaran / upload berkas PPDB siswa ini
// Pastikan tabel pendaftaran menggunakan 'id' sebagai primary key sesuai perancangan Anda
$q_daftar = mysqli_query($conn, "SELECT * FROM pendaftaran WHERE id_user = '$id_user'");
$data_daftar = mysqli_fetch_array($q_daftar);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Dashboard Siswa | SMK N 1 BRN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; -webkit-tap-highlight-color: transparent; }
        .scale-in { animation: scaleIn 0.3s ease-out; }
        @keyframes scaleIn { from { transform: scale(0.95); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <nav class="bg-white/80 backdrop-blur-md border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-2">
                    <img src="../asset/logo.png" alt="Logo SMK" class="w-6 h-7 md:w-7 md:h-7">
                    <span class="font-bold text-slate-900 text-sm md:text-base tracking-tight">SMK N 1 BRN</span>
                </div>
                <div class="flex items-center gap-3">
                    <a href="../logout.php" class="bg-red-50 text-red-500 px-4 py-2 rounded-xl font-bold text-xs md:text-sm hover:bg-red-500 hover:text-white transition-all flex items-center gap-2 shadow-sm">
                        <i class="bi bi-box-arrow-left"></i> <span class="hidden md:block">Logout</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 md:py-10">
        
        <div class="bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-600 rounded-[2.5rem] p-8 md:p-16 text-white shadow-2xl shadow-blue-200 mb-8 relative overflow-hidden">
            <div class="relative z-10">
                <span class="bg-blue-400/30 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-widest mb-4 inline-block backdrop-blur-sm">Sistem Pakar Jurusan</span>
                <h1 class="text-3xl md:text-5xl font-black mb-4 leading-tight">Halo, <?php echo explode(' ', $nama_user)[0]; ?>! 👋</h1>
                <p class="text-blue-100 max-w-xl text-base md:text-lg leading-relaxed mb-8 opacity-90">
                    Gunakan Sistem Pakar kami untuk membantu menentukan masa depanmu berdasarkan minat dan bakat di SMK N 1 BRN.
                </p>
                <a href="konsultasi.php" class="inline-flex items-center gap-3 bg-white text-blue-700 px-8 py-4 rounded-2xl font-bold shadow-xl hover:shadow-2xl hover:-translate-y-1 transition-all active:scale-95 w-full md:w-auto justify-center text-center">
                    Mulai Konsultasi <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <i class="bi bi-mortarboard absolute -bottom-10 -right-10 text-[12rem] md:text-[20rem] text-white/10 rotate-12 pointer-events-none"></i>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 md:gap-10">
            
            <div class="lg:col-span-2 space-y-6">
                <h2 class="text-xl font-black text-slate-900 flex items-center gap-2 px-2">
                    <i class="bi bi-clock-history text-blue-600"></i> Riwayat Konsultasi
                </h2>
                
                <?php if($data_terakhir): ?>
                <a href="riwayat.php" class="block group">
                    <div class="bg-white border border-slate-200 rounded-[2.5rem] p-6 md:p-8 shadow-sm flex flex-col md:flex-row items-center gap-6 group-hover:shadow-md group-hover:border-blue-300 transition-all duration-300">
                        <div class="w-20 h-20 bg-blue-50 text-blue-600 rounded-3xl flex items-center justify-center text-4xl shrink-0 group-hover:scale-105 transition-transform">
                            <i class="bi bi-patch-check-fill shadow-sm"></i>
                        </div>
                        <div class="flex-1 text-center md:text-left">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Hasil Terakhir</p>
                            <h3 class="text-2xl font-black text-slate-800 mb-1 group-hover:text-blue-600 transition-colors"><?php echo $data_terakhir['nama_jurusan']; ?></h3>
                            <p class="text-slate-400 text-sm">Tes pada: <span class="font-medium"><?php echo date('d M Y', strtotime($data_terakhir['tanggal'])); ?></span></p>
                        </div>
                        <div class="bg-slate-50 px-6 py-4 rounded-2xl text-center min-w-[100px] group-hover:bg-blue-600 group-hover:text-white transition-all">
                            <div class="text-2xl font-black text-blue-600 group-hover:text-white"><?php echo round($data_terakhir['nilai_cf'] * 100, 1); ?>%</div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase group-hover:text-blue-100">Akurasi</p>
                        </div>
                    </div>
                </a>
                <?php else: ?>
                <div class="bg-white border-2 border-dashed border-slate-200 rounded-[2.5rem] p-12 text-center">
                    <i class="bi bi-clipboard2-x text-4xl text-slate-200 mb-3 block"></i>
                    <p class="text-slate-400 font-medium text-sm">Belum ada riwayat konsultasi.</p>
                </div>
                <?php endif; ?>

                <h2 class="text-xl font-black text-slate-900 flex items-center gap-2 px-2 mt-8">
                    <i class="bi bi-folder-check text-blue-600"></i> Pendaftaran & Berkas PPDB
                </h2>

                <?php if(!$data_daftar): ?>
                <a href="form_pendaftaran.php" class="block group">
                    <div class="bg-white border border-slate-200 rounded-[2.5rem] p-6 md:p-8 shadow-sm flex flex-col md:flex-row items-center gap-6 group-hover:shadow-md group-hover:border-blue-300 transition-all duration-300">
                        <div class="w-20 h-20 bg-amber-50 text-amber-500 rounded-3xl flex items-center justify-center text-4xl shrink-0 group-hover:scale-105 transition-transform">
                            <i class="bi bi-cloud-arrow-up-fill shadow-sm"></i>
                        </div>
                        <div class="flex-1 text-center md:text-left">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Tindakan Diperlukan</p>
                            <h3 class="text-2xl font-black text-slate-800 mb-1 group-hover:text-blue-600 transition-colors">Lengkapi Formulir & Berkas</h3>
                            <p class="text-slate-500 text-sm">Anda belum mengunggah berkas persyaratan (KK, KTP, dll).</p>
                        </div>
                        <div class="bg-blue-600 px-6 py-4 rounded-2xl text-center text-white min-w-[120px] shadow-md group-hover:bg-blue-700 transition-all">
                            <span class="font-bold text-sm">Upload Sekarang</span>
                        </div>
                    </div>
                </a>
                <?php else: ?>
                <div class="bg-white border border-slate-200 rounded-[2.5rem] p-6 md:p-8 shadow-sm flex flex-col md:flex-row items-center gap-6 relative overflow-hidden">
                    
                    <?php 
                        // Mengatur warna dan ikon berdasarkan status dari panitia
                        $status = $data_daftar['status_verifikasi'];
                        if($status == 'Valid') {
                            $color_bg = 'bg-emerald-50'; $color_text = 'text-emerald-600'; $icon = 'bi-check-circle-fill';
                        } elseif($status == 'Tidak Valid') {
                            $color_bg = 'bg-red-50'; $color_text = 'text-red-500'; $icon = 'bi-x-circle-fill';
                        } else {
                            $color_bg = 'bg-blue-50'; $color_text = 'text-blue-600'; $icon = 'bi-hourglass-split';
                        }
                    ?>
                    
                    <div class="w-20 h-20 <?= $color_bg ?> <?= $color_text ?> rounded-3xl flex items-center justify-center text-4xl shrink-0">
                        <i class="bi <?= $icon ?> shadow-sm"></i>
                    </div>
                    <div class="flex-1 text-center md:text-left">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Status Berkas</p>
                        <h3 class="text-2xl font-black text-slate-800 mb-1"><?= $status ?></h3>
                        
                        <?php if($status == 'Menunggu'): ?>
                            <p class="text-slate-500 text-sm">Berkas Anda sedang dalam antrean pengecekan oleh Panitia PPDB.</p>
                        <?php elseif($status == 'Tidak Valid'): ?>
                            <p class="text-red-500 text-sm font-medium">Berkas ditolak. Catatan: <?= $data_daftar['catatan_panitia']; ?></p>
                        <?php else: ?>
                            <p class="text-emerald-600 text-sm font-medium">Pendaftaran Berhasil! Berkas Anda telah disetujui.</p>
                        <?php endif; ?>
                    </div>
                    
                    <?php if($status == 'Tidak Valid'): ?>
                    <a href="form_pendaftaran.php?edit=true" class="bg-slate-100 px-4 py-3 rounded-xl text-center text-slate-600 hover:bg-slate-200 transition-all text-sm font-bold">
                        Perbaiki Data
                    </a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>

            <div class="space-y-6">
                <h2 class="text-xl font-black text-slate-900 px-2">Informasi</h2>
                
                <div class="bg-blue-600 rounded-[2rem] p-6 shadow-xl shadow-blue-200 text-white relative overflow-hidden group">
                    <div class="relative z-10">
                        <h4 class="font-black text-lg mb-2 flex items-center gap-2 uppercase tracking-tight">
                            <i class="bi bi-megaphone-fill"></i> PPDB 2026
                        </h4>
                        <p class="text-sm text-blue-100 mb-6 leading-relaxed">
                            Pendaftaran segera dibuka. Cek persyaratan berkas untuk masuk ke SMK N 1 BRN.
                        </p>
                        <button onclick="openPersyaratan()" class="w-full bg-white text-blue-600 py-3.5 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-blue-50 transition-all shadow-lg">
                            Cek Syarat Daftar
                        </button>
                    </div>
                    <i class="bi bi-file-earmark-text absolute -bottom-4 -right-4 text-8xl text-white/10 group-hover:rotate-12 transition-transform"></i>
                </div>

                <div class="bg-emerald-500 rounded-[2rem] p-6 shadow-xl shadow-emerald-200 text-white relative overflow-hidden group">
                    <div class="relative z-10">
                        <h4 class="font-black text-lg mb-2 flex items-center gap-2 uppercase tracking-tight">
                            <i class="bi bi-whatsapp"></i> Chat Admin
                        </h4>
                        <p class="text-sm text-emerald-50 mb-6 leading-relaxed">
                            Butuh bantuan atau ingin bertanya? Hubungi admin sekolah via WhatsApp.
                        </p>
                        <a href="https://wa.me/6285783617747" 
                           target="_blank" 
                           class="w-full bg-white text-emerald-600 py-3.5 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-emerald-50 transition-all shadow-lg flex justify-center items-center gap-2">
                            Hubungi Admin
                        </a>
                    </div>
                    <i class="bi bi-headset absolute -bottom-4 -right-4 text-8xl text-white/10 group-hover:rotate-12 transition-transform"></i>
                </div>
            </div>
        </div>
    </main>

    <footer class="max-w-7xl mx-auto px-4 py-10 text-center border-t border-slate-100 mt-10">
        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.3em]">&copy; 2026 SMK N 1 Bumi Ratu Nuban</p>
    </footer>

    <div id="modalPersyaratan" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/60 backdrop-blur-md p-4">
        <div class="bg-white w-full max-w-2xl rounded-[3rem] shadow-2xl overflow-hidden max-h-[90vh] flex flex-col scale-in">
            <div class="p-8 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <h3 class="text-xl md:text-2xl font-black text-slate-800 flex items-center gap-3">
                    <i class="bi bi-info-circle-fill text-blue-600"></i> Persyaratan
                </h3>
                <button onclick="closePersyaratan()" class="w-10 h-10 bg-slate-100 text-slate-500 rounded-full flex items-center justify-center hover:bg-red-50 hover:text-red-500 transition-all">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            
            <div class="p-8 md:p-10 overflow-y-auto space-y-8">
                <div>
                    <h4 class="font-black text-blue-700 mb-4 uppercase tracking-widest text-xs">01. Dokumen Umum (Upload)</h4>
                    <ul class="grid grid-cols-1 md:grid-cols-2 gap-3 text-slate-600">
                        <li class="flex items-center gap-2 text-sm"><i class="bi bi-check2 text-emerald-500 font-bold"></i> Ijazah SMP / SKHU</li>
                        <li class="flex items-center gap-2 text-sm"><i class="bi bi-check2 text-emerald-500 font-bold"></i> Kartu Keluarga (KK)</li>
                        <li class="flex items-center gap-2 text-sm"><i class="bi bi-check2 text-emerald-500 font-bold"></i> Akta Kelahiran</li>
                        <li class="flex items-center gap-2 text-sm"><i class="bi bi-check2 text-emerald-500 font-bold"></i> KTP Orang Tua (Ayah & Ibu)</li>
                        <li class="flex items-center gap-2 text-sm"><i class="bi bi-check2 text-emerald-500 font-bold"></i> Pas Foto Ukuran 3x4</li>
                        <li class="flex items-center gap-2 text-sm"><i class="bi bi-check2 text-emerald-500 font-bold"></i> Kartu KIP (jika ada)</li>
                        <li class="flex items-center gap-2 text-sm"><i class="bi bi-check2 text-emerald-500 font-bold"></i> Kartu PKH (jika Ada)</li>
                    </ul>
                </div>

                <div class="bg-blue-50 p-8 rounded-[2rem] border border-blue-100 text-xs md:text-sm text-slate-600">
                    <h4 class="font-black text-blue-700 mb-4 uppercase tracking-widest text-xs">Ketentuan Khusus</h4>
                    <p class="mb-2"><b>Sehat & Tidak Buta Warna:</b> Wajib untuk TJKT & Otomotif.</p>
                    <p><b>Fisik:</b> Tidak bertato dan tidak bertindik (Laki-laki).</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openPersyaratan() {
            document.getElementById('modalPersyaratan').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        function closePersyaratan() {
            document.getElementById('modalPersyaratan').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
        window.onclick = function(event) {
            const modal = document.getElementById('modalPersyaratan');
            if (event.target == modal) closePersyaratan();
        }
    </script>
</body>
</html>