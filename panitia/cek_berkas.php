<?php
session_start();
include '../config/koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: dashboard_panitia.php");
    exit();
}

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM pendaftaran WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data tidak ditemukan!");
}

// Fungsi bantu untuk menampilkan tombol lihat berkas
function tampilTombolBerkas($nama_file, $label) {
    if (!empty($nama_file) && $nama_file != NULL) {
        $url = "../asset/berkas/" . $nama_file;
        return "<a href='$url' target='_blank' class='flex items-center justify-between p-4 bg-blue-50 border border-blue-200 rounded-xl text-blue-700 hover:bg-blue-100 transition-colors font-bold text-sm mb-3 group'>
                    <span class='flex items-center gap-2'><i class='bi bi-file-earmark-check text-lg'></i> $label</span>
                    <i class='bi bi-box-arrow-up-right opacity-50 group-hover:opacity-100'></i>
                </a>";
    } else {
        return "<div class='flex items-center gap-2 p-4 bg-slate-50 border border-slate-200 rounded-xl text-slate-400 font-medium text-sm mb-3'>
                    <i class='bi bi-x-circle'></i> $label (Tidak dilampirkan)
                </div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Berkas | SMK N 1 BRN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-slate-100 text-slate-800 pb-12">

    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="dashboard_panitia.php" class="text-slate-500 hover:text-blue-600 transition-colors flex items-center gap-2 font-semibold">
                <i class="bi bi-arrow-left"></i> Kembali ke Data Pendaftar
            </a>
            <span class="font-bold text-slate-900">Verifikasi Berkas</span>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 mt-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white p-8 rounded-[2rem] border border-slate-200 shadow-sm">
                    <div class="flex justify-between items-start mb-6 border-b border-slate-100 pb-4">
                        <div>
                            <h2 class="text-2xl font-black text-slate-800"><?= $data['nama_lengkap'] ?></h2>
                            <p class="text-slate-500 mt-1"><i class="bi bi-geo-alt-fill text-blue-500"></i> <?= $data['alamat_jalan'] ?>, Kec. <?= $data['kecamatan'] ?></p>
                        </div>
                        <span class="bg-slate-100 text-slate-600 px-4 py-2 rounded-xl font-bold text-sm">ID: #<?= $data['id'] ?></span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-8 text-sm">
                        <div>
                            <p class="text-slate-400 font-bold mb-1 uppercase tracking-wider text-[10px]">Tempat, Tanggal Lahir</p>
                            <p class="font-semibold text-slate-800"><?= $data['tempat_lahir'] ?>, <?= date('d M Y', strtotime($data['tanggal_lahir'])) ?></p>
                        </div>
                        <div>
                            <p class="text-slate-400 font-bold mb-1 uppercase tracking-wider text-[10px]">Jenis Kelamin</p>
                            <p class="font-semibold text-slate-800"><?= $data['jenis_kelamin'] ?></p>
                        </div>
                        <div>
                            <p class="text-slate-400 font-bold mb-1 uppercase tracking-wider text-[10px]">Agama</p>
                            <p class="font-semibold text-slate-800"><?= $data['agama'] ?></p>
                        </div>
                        <div>
                            <p class="text-slate-400 font-bold mb-1 uppercase tracking-wider text-[10px]">No WhatsApp</p>
                            <p class="font-semibold text-slate-800"><a href="https://wa.me/<?= $data['no_hp'] ?>" target="_blank" class="text-emerald-600 hover:underline"><i class="bi bi-whatsapp"></i> <?= $data['no_hp'] ?></a></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-[2rem] border border-slate-200 shadow-sm">
                    <h3 class="text-lg font-bold text-slate-800 mb-4 border-b border-slate-100 pb-2"><i class="bi bi-folder2-open text-blue-500 me-2"></i> Dokumen Persyaratan</h3>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <?= tampilTombolBerkas($data['file_kk'], "Kartu Keluarga (KK)"); ?>
                        <?= tampilTombolBerkas($data['file_ktp_ortu'], "KTP Orang Tua"); ?>
                        <?= tampilTombolBerkas($data['file_akta_lahir'], "Akta Kelahiran"); ?>
                        <?= tampilTombolBerkas($data['file_pas_foto'], "Pas Foto 3x4"); ?>
                        <?= tampilTombolBerkas($data['file_kip'], "Kartu KIP"); ?>
                        <?= tampilTombolBerkas($data['file_pkh'], "Kartu PKH"); ?>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-[2rem] border border-slate-200 shadow-sm h-fit sticky top-24">
                <h3 class="text-lg font-black text-slate-800 mb-4"><i class="bi bi-shield-check text-blue-500 me-2"></i>Keputusan Panitia</h3>
                
                <form action="proses_verifikasi.php" method="POST">
                    <input type="hidden" name="id" value="<?= $data['id'] ?>">
                    
                    <div class="space-y-3 mb-6">
                        <label class="relative flex cursor-pointer rounded-xl border border-slate-200 bg-slate-50 p-4 hover:border-emerald-500 has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50 transition-all">
                            <input type="radio" name="status_verifikasi" value="Valid" class="peer sr-only" <?= ($data['status_verifikasi'] == 'Valid') ? 'checked' : '' ?> required>
                            <div class="flex items-center gap-3">
                                <i class="bi bi-check-circle-fill text-emerald-500 text-xl peer-checked:block"></i>
                                <div>
                                    <p class="font-bold text-slate-800">Berkas Valid</p>
                                    <p class="text-xs text-slate-500">Semua dokumen lengkap dan sesuai.</p>
                                </div>
                            </div>
                        </label>

                        <label class="relative flex cursor-pointer rounded-xl border border-slate-200 bg-slate-50 p-4 hover:border-red-500 has-[:checked]:border-red-500 has-[:checked]:bg-red-50 transition-all">
                            <input type="radio" name="status_verifikasi" value="Tidak Valid" class="peer sr-only" <?= ($data['status_verifikasi'] == 'Tidak Valid') ? 'checked' : '' ?> required>
                            <div class="flex items-center gap-3">
                                <i class="bi bi-x-circle-fill text-red-500 text-xl peer-checked:block"></i>
                                <div>
                                    <p class="font-bold text-slate-800">Tidak Valid / Ditolak</p>
                                    <p class="text-xs text-slate-500">Ada dokumen yang buram/salah.</p>
                                </div>
                            </div>
                        </label>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Catatan untuk Siswa (Opsional)</label>
                        <textarea name="catatan_panitia" rows="3" placeholder="Contoh: Foto KK kurang jelas, mohon foto ulang..." class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"><?= $data['catatan_panitia'] ?></textarea>
                    </div>

                    <button type="submit" name="simpan_verifikasi" class="w-full bg-blue-600 text-white font-bold py-3.5 rounded-xl hover:bg-blue-700 transition-all shadow-md">
                        Simpan Keputusan
                    </button>
                </form>
            </div>

        </div>
    </main>
</body>
</html>