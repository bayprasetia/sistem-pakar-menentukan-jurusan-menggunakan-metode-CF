<?php
session_start();
include '../config/koneksi.php';

// PERUBAHAN: Mengecek $_POST['minatbakat'] dari form sebelumnya
if (!isset($_POST['minatbakat'])) {
    header("Location: konsultasi.php");
    exit();
}

$id_user = $_SESSION['id_user'];
// PERUBAHAN: Menangkap array input menjadi $input_minatbakat
$input_minatbakat = $_POST['minatbakat']; // Array [id_minatbakat => nilai_cf_user]

// 1. Ambil data jurusan
$q_jurusan = mysqli_query($conn, "SELECT * FROM jurusan");
$hasil_akhir = [];

while ($jurusan = mysqli_fetch_assoc($q_jurusan)) {
    $id_jurusan = $jurusan['id_jurusan'];
    $cf_list = [];

    // 2. Cari minatbakat yang berhubungan dengan jurusan ini di basis_pengetahuan
    $q_bp = mysqli_query($conn, "SELECT * FROM basis_pengetahuan WHERE id_jurusan = '$id_jurusan'");
    
    while ($bp = mysqli_fetch_assoc($q_bp)) {
        // PERUBAHAN: Memanggil kolom id_minatbakat
        $id_minatbakat = $bp['id_minatbakat'];
        
        // Jika user menjawab minat/bakat ini
        if (isset($input_minatbakat[$id_minatbakat])) {
            $cf_user = $input_minatbakat[$id_minatbakat];
            $cf_pakar = $bp['mb'] - $bp['md'];
            
            // Hitung CF Gejala/Minatbakat (E)
            $cf_e = $cf_user * $cf_pakar;
            $cf_list[] = $cf_e;
        }
    }

    // 3. Hitung CF Combine jika ada minatbakat yang terpilih
    if (count($cf_list) > 0) {
        $cf_total = $cf_list[0];
        
        for ($i = 1; $i < count($cf_list); $i++) {
            // Rumus CF Combine: CFold + CFnew * (1 - CFold)
            $cf_total = $cf_total + ($cf_list[$i] * (1 - $cf_total));
        }
        
        $hasil_akhir[] = [
            'id_jurusan' => $id_jurusan,
            'nama_jurusan' => $jurusan['nama_jurusan'],
            'deskripsi' => $jurusan['deskripsi'],
            'nilai' => $cf_total
        ];
    }
}

// 4. Urutkan hasil dari yang tertinggi
usort($hasil_akhir, function($a, $b) {
    return $b['nilai'] <=> $a['nilai'];
});

// 5. Simpan hasil tertinggi ke database
if (count($hasil_akhir) > 0) {
    $id_jurusan_top = $hasil_akhir[0]['id_jurusan'];
    $nilai_top = $hasil_akhir[0]['nilai'];
    $tgl = date('Y-m-d H:i:s');
    
    mysqli_query($conn, "INSERT INTO hasil_konsultasi (id_user, id_jurusan, nilai_cf, tanggal) 
                        VALUES ('$id_user', '$id_jurusan_top', '$nilai_top', '$tgl')");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Diagnosa | SMK N 1 BRN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        @media print {
            .print-hidden { display: none !important; }
            body { background-color: white !important; }
            main { padding: 0 !important; max-width: 100% !important; }
            .bg-white { border: none !important; box-shadow: none !important; }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">
    <main class="max-w-3xl mx-auto px-4 py-10">
        <div class="text-center mb-10 print-hidden">
            <h1 class="text-3xl font-black text-slate-900 mb-2">Hasil Rekomendasi</h1>
            <p class="text-slate-500 text-sm">Berdasarkan kuesioner minat dan bakat yang Anda isi.</p>
        </div>

        <?php if (count($hasil_akhir) > 0): 
            $top = $hasil_akhir[0];
        ?>
        <div class="bg-white border-4 border-blue-600 rounded-[3rem] p-8 md:p-12 shadow-2xl shadow-blue-100 mb-10 text-center relative overflow-hidden">
            <div class="relative z-10">
                <div class="w-20 h-20 bg-blue-600 text-white rounded-3xl flex items-center justify-center text-4xl mx-auto mb-6 shadow-lg">
                    <i class="bi bi-trophy-fill"></i>
                </div>
                <p class="text-sm font-bold text-blue-600 uppercase tracking-[0.3em] mb-2">Jurusan Paling Cocok</p>
                <h2 class="text-3xl md:text-5xl font-black text-slate-900 mb-6"><?php echo $top['nama_jurusan']; ?></h2>
                
                <div class="inline-block bg-slate-100 px-8 py-4 rounded-2xl mb-8">
                    <span class="text-4xl font-black text-blue-600"><?php echo round($top['nilai'] * 100, 2); ?>%</span>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Tingkat Keyakinan</p>
                </div>

                <p class="text-slate-600 leading-relaxed mb-10 italic">"<?php echo $top['deskripsi']; ?>"</p>
                
                <div class="flex flex-col md:flex-row gap-4 justify-center print-hidden">
                    <button onclick="window.print()" class="bg-slate-900 text-white px-8 py-4 rounded-2xl font-bold flex items-center justify-center gap-2 hover:bg-slate-800 transition-all shadow-lg">
                        <i class="bi bi-printer"></i> Cetak Hasil
                    </button>
                    <a href="index.php" class="bg-blue-50 text-blue-600 px-8 py-4 rounded-2xl font-bold hover:bg-blue-100 transition-all text-center">
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
            <i class="bi bi-patch-check absolute -bottom-10 -left-10 text-[15rem] text-slate-50 rotate-12 pointer-events-none"></i>
        </div>

        <div class="space-y-4 print-hidden">
            <h3 class="font-bold text-slate-800 px-4">Kemungkinan Jurusan Lain:</h3>
            <?php for ($i = 1; $i < count($hasil_akhir); $i++): ?>
            <div class="bg-white border border-slate-200 p-6 rounded-3xl flex items-center justify-between hover:shadow-md transition-shadow">
                <span class="font-bold text-slate-700"><?php echo $hasil_akhir[$i]['nama_jurusan']; ?></span>
                <span class="font-black text-blue-600/50"><?php echo round($hasil_akhir[$i]['nilai'] * 100, 1); ?>%</span>
            </div>
            <?php endfor; ?>
        </div>

        <?php else: ?>
        <div class="bg-white p-12 rounded-[3rem] text-center border-2 border-dashed border-slate-200">
            <i class="bi bi-exclamation-triangle text-4xl text-amber-500 mb-4 block"></i>
            <p class="text-slate-500 font-bold mb-4">Maaf, sistem tidak menemukan hasil yang sesuai.</p>
            <a href="konsultasi.php" class="text-blue-600 font-bold underline">Ulangi Konsultasi</a>
        </div>
        <?php endif; ?>

        <div class="hidden print:block mt-20 text-center border-t border-slate-200 pt-10">
            <p class="text-xs text-slate-400 uppercase tracking-widest font-bold">Laporan Diagnosa Sistem Pakar SMK N 1 BRN</p>
            <p class="text-[10px] text-slate-300">Dicetak pada: <?php echo date('d M Y, H:i'); ?></p>
        </div>
    </main>
</body>
</html>