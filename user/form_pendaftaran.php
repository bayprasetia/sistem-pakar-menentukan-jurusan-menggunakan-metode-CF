<?php
// Memulai sesi untuk mengakses data pengguna yang sedang login
session_start();

// Memanggil file koneksi database agar bisa berinteraksi dengan database
include '../config/koneksi.php';

// Proteksi Halaman: Mengecek apakah pengguna memiliki akses.
// Jika sesi level belum ada atau levelnya bukan 'user' (siswa biasa), 
// maka paksa pengguna kembali ke halaman login.
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'user') {
    header("Location: ../login.php");
    exit();
}

// Mengambil nama lengkap dari data sesi untuk diisikan otomatis (pre-fill) ke dalam form
$nama_user = $_SESSION['nama_lengkap'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran & Upload Berkas | SMK N 1 BRN</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-slate-50 text-slate-800 pb-12">

    <nav class="bg-white/80 backdrop-blur-md border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-4xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="index.php" class="text-slate-500 hover:text-blue-600 transition-colors flex items-center gap-2 font-semibold text-sm md:text-base">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <span class="font-bold text-slate-900 tracking-tight text-sm md:text-base">Formulir PPDB</span>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 mt-8">
        <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 overflow-hidden border border-slate-100">
            
            <div class="bg-blue-600 p-6 md:p-8 text-white text-center">
                <h2 class="text-2xl md:text-3xl font-black mb-2">Lengkapi Data Pendaftaran</h2>
                <p class="text-blue-100 text-sm">Sesuai persyaratan pendaftaran SMK N 1 BRN</p>
            </div>

            <form action="proses_pendaftaran.php" method="POST" enctype="multipart/form-data" class="p-6 md:p-10 space-y-8">
                
                <div>
                    <h3 class="text-lg font-bold text-slate-800 mb-4 border-b pb-2 flex items-center gap-2">
                        <i class="bi bi-card-text text-blue-500"></i> 1. Isian Data
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                        
                        <div class="space-y-1">
                            <label class="text-sm font-semibold text-slate-600">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_lengkap" value="<?= $nama_user ?>" class="w-full bg-slate-50 border border-slate-200 px-4 py-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" required>
                        </div>

                        <div class="space-y-1">
                            <label class="text-sm font-semibold text-slate-600">Tempat Lahir <span class="text-red-500">*</span></label>
                            <input type="text" name="tempat_lahir" placeholder="Contoh: Lampung Tengah" class="w-full bg-slate-50 border border-slate-200 px-4 py-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" required>
                        </div>

                        <div class="space-y-1">
                            <label class="text-sm font-semibold text-slate-600">Tanggal Lahir <span class="text-red-500">*</span></label>
                            <input type="date" name="tanggal_lahir" class="w-full bg-slate-50 border border-slate-200 px-4 py-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" required>
                        </div>

                        <div class="space-y-1">
                            <label class="text-sm font-semibold text-slate-600">Jenis Kelamin <span class="text-red-500">*</span></label>
                            <select name="jenis_kelamin" class="w-full bg-slate-50 border border-slate-200 px-4 py-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" required>
                                <option value="">-- Pilih --</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>

                        <div class="space-y-1">
                            <label class="text-sm font-semibold text-slate-600">Agama <span class="text-red-500">*</span></label>
                            <select name="agama" class="w-full bg-slate-50 border border-slate-200 px-4 py-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" required>
                                <option value="">-- Pilih Agama --</option>
                                <option value="Islam">Islam</option>
                                <option value="Kristen">Kristen</option>
                                <option value="Katolik">Katolik</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Buddha">Buddha</option>
                            </select>
                        </div>

                        <div class="space-y-1 md:col-span-2">
                            <label class="text-sm font-semibold text-slate-600">Alamat Siswa <span class="text-red-500">*</span></label>
                            <input type="text" name="alamat_jalan" placeholder="Jalan/Dusun/RT/RW" class="w-full bg-slate-50 border border-slate-200 px-4 py-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" required>
                        </div>

                        <div class="space-y-1">
                            <label class="text-sm font-semibold text-slate-600">Desa/Kelurahan</label>
                            <input type="text" name="desa" placeholder="Nama Desa" class="w-full bg-slate-50 border border-slate-200 px-4 py-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>

                        <div class="space-y-1">
                            <label class="text-sm font-semibold text-slate-600">Kecamatan <span class="text-red-500">*</span></label>
                            <input type="text" name="kecamatan" placeholder="Nama Kecamatan" class="w-full bg-slate-50 border border-slate-200 px-4 py-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" required>
                        </div>

                        <div class="space-y-1">
                            <label class="text-sm font-semibold text-slate-600">Jarak tempat tinggal ke sekolah</label>
                            <input type="text" name="jarak_sekolah" placeholder="Contoh: 2 KM" class="w-full bg-slate-50 border border-slate-200 px-4 py-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>

                        <div class="space-y-1">
                            <label class="text-sm font-semibold text-slate-600">Nomor Telepon / WhatsApp <span class="text-red-500">*</span></label>
                            <input type="number" name="no_hp" placeholder="Contoh: 08123456789" class="w-full bg-slate-50 border border-slate-200 px-4 py-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" required>
                        </div>

                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-bold text-slate-800 mb-4 border-b pb-2 flex items-center gap-2 mt-8">
                        <i class="bi bi-cloud-arrow-up text-blue-500"></i> 2. Upload Syarat Pendaftaran
                    </h3>
                    <p class="text-sm text-slate-500 mb-4">Format: JPG, PNG, atau PDF. Pastikan gambar terbaca dengan jelas.</p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        
                        <div class="border-2 border-slate-200 rounded-2xl p-4 bg-slate-50">
                            <label class="block text-sm font-bold text-slate-700 mb-2">1. Foto Kartu Keluarga (KK) <span class="text-red-500">*</span></label>
                            <input type="file" name="file_kk" accept=".jpg, .jpeg, .png, .pdf" class="text-xs w-full" required>
                        </div>

                        <div class="border-2 border-slate-200 rounded-2xl p-4 bg-slate-50">
                            <label class="block text-sm font-bold text-slate-700 mb-2">2. Foto KTP Kedua Orang Tua <span class="text-red-500">*</span></label>
                            <input type="file" name="file_ktp_ortu" accept=".jpg, .jpeg, .png, .pdf" class="text-xs w-full" required>
                        </div>

                        <div class="border-2 border-slate-200 rounded-2xl p-4 bg-slate-50">
                            <label class="block text-sm font-bold text-slate-700 mb-2">3. Foto Akte Kelahiran <span class="text-red-500">*</span></label>
                            <input type="file" name="file_akta_lahir" accept=".jpg, .jpeg, .png, .pdf" class="text-xs w-full" required>
                        </div>

                        <div class="border-2 border-slate-200 rounded-2xl p-4 bg-slate-50">
                            <label class="block text-sm font-bold text-slate-700 mb-2">4. Foto 3x4  <span class="text-red-500">*</span></label>
                            <span class="text-[10px] text-slate-500 block mb-2 leading-tight">Jadikan 1 file foto/scan</span>
                            <input type="file" name="file_pas_foto" accept=".jpg, .jpeg, .png" class="text-xs w-full" required>
                        </div>

                        <div class="border-2 border-dashed border-amber-300 rounded-2xl p-4 bg-amber-50">
                            <label class="block text-sm font-bold text-amber-800 mb-2">5. Foto KIP <span class="font-normal text-amber-600">(Jika Ada)</span></label>
                            <input type="file" name="file_kip" accept=".jpg, .jpeg, .png, .pdf" class="text-xs w-full">
                        </div>

                        <div class="border-2 border-dashed border-amber-300 rounded-2xl p-4 bg-amber-50">
                            <label class="block text-sm font-bold text-amber-800 mb-2">6. Foto PKH <span class="font-normal text-amber-600">(Jika Ada)</span></label>
                            <input type="file" name="file_pkh" accept=".jpg, .jpeg, .png, .pdf" class="text-xs w-full">
                        </div>

                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit" name="submit_daftar" class="w-full bg-blue-600 text-white font-bold text-lg py-4 rounded-2xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-200">
                        <i class="bi bi-send-check me-2"></i> Kirim Pendaftaran
                    </button>
                </div>

            </form>
        </div>
    </main>
</body>
</html>