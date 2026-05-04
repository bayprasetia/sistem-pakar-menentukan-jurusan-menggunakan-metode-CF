<?php
// Mencegah Browser Menyimpan Cache Halaman Ini
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'user') {
    header("Location: ../login.php");
    exit();
}

// PERUBAHAN: Ubah nama tabel dari 'gejala' menjadi 'minatbakat'
// TAMBAHAN: Menggunakan ORDER BY RAND() untuk mengacak soal
// Kita ambil data secara normal dari database
$q_minatbakat = mysqli_query($conn, "SELECT * FROM minatbakat");
$minatbakat_list = [];
while ($row = mysqli_fetch_assoc($q_minatbakat)) {
    $minatbakat_list[] = $row;
}

// CARA AMPUH: Kita acak urutan array-nya secara paksa menggunakan PHP
shuffle($minatbakat_list);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konsultasi Minat Bakat | SMK N 1 BRN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .step-active { display: block; animation: fadeIn 0.4s ease-out; }
        .step-hidden { display: none; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <nav class="bg-white/80 backdrop-blur-md border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-3xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="index.php" class="text-slate-500 hover:text-blue-600 transition-colors flex items-center gap-2 text-sm font-bold">
                <i class="bi bi-chevron-left"></i> Kembali
            </a>
            <span class="font-black text-slate-900 tracking-tight">Tes Minat Bakat</span>
            <div class="w-10"></div> </div>
    </nav>

    <main class="max-w-3xl mx-auto px-4 py-8 md:py-12">
        <div class="mb-10">
            <div class="flex justify-between mb-2 px-1">
                <span class="text-[10px] font-black text-blue-600 uppercase tracking-widest">Progress Pengisian</span>
                <span id="progress-text" class="text-[10px] font-black text-slate-400 uppercase tracking-widest">0%</span>
            </div>
            <div class="h-2 w-full bg-slate-200 rounded-full overflow-hidden">
                <div id="progress-bar" class="h-full bg-blue-600 transition-all duration-500" style="width: 0%"></div>
            </div>
        </div>

        <form action="proses_hitung.php" method="POST" id="formKonsultasi">
            <?php foreach ($minatbakat_list as $index => $minatbakat): ?>
            <div class="konsultasi-step <?php echo $index === 0 ? 'step-active' : 'step-hidden'; ?>" id="step-<?php echo $index; ?>">
                <div class="bg-white border border-slate-200 rounded-[2.5rem] p-8 md:p-12 shadow-xl shadow-slate-200/50">
                    <span class="inline-block px-4 py-1 bg-blue-50 text-blue-600 rounded-full text-[10px] font-black uppercase tracking-widest mb-6">
                        Pertanyaan <?php echo $index + 1; ?> dari <?php echo count($minatbakat_list); ?> 
                    </span>
                    <h2 class="text-xl md:text-2xl font-bold text-slate-800 leading-relaxed mb-10">
                        Apakah Anda <?php echo strtolower($minatbakat['nama_minatbakat']); ?>?
                    </h2>

                    <div class="space-y-3">
                        <?php 
                        $opsi = [
                            ['val' => '1.0', 'text' => 'Sangat Yakin (1.0)', 'color' => 'peer-checked:bg-blue-600 peer-checked:border-blue-600'],
                            ['val' => '0.8', 'text' => 'Yakin (0.8)', 'color' => 'peer-checked:bg-blue-500 peer-checked:border-blue-500'],
                            ['val' => '0.6', 'text' => 'Cukup Yakin (0.6)', 'color' => 'peer-checked:bg-blue-400 peer-checked:border-blue-400'],
                            ['val' => '0.4', 'text' => 'Sedikit Yakin (0.4)', 'color' => 'peer-checked:bg-slate-500 peer-checked:border-slate-500'],
                            ['val' => '0.2', 'text' => 'Tidak Tahu (0.2)', 'color' => 'peer-checked:bg-slate-400 peer-checked:border-slate-400'],
                            ['val' => '0', 'text' => 'Tidak (0)', 'color' => 'peer-checked:bg-red-500 peer-checked:border-red-500'],
                        ];
                        foreach ($opsi as $o):
                        ?>
                        <label class="relative block group cursor-pointer">
                            <input type="radio" name="minatbakat[<?php echo $minatbakat['id_minatbakat']; ?>]" value="<?php echo $o['val']; ?>" class="peer sr-only" required onchange="nextStep(<?php echo $index; ?>)">
                            <div class="p-5 border-2 border-slate-100 rounded-2xl transition-all flex items-center justify-between group-hover:border-blue-100 group-hover:bg-blue-50/30 <?php echo $o['color']; ?> peer-checked:text-white shadow-sm">
                                <span class="font-bold text-sm md:text-base"><?php echo $o['text']; ?></span>
                                <i class="bi bi-check-circle-fill opacity-0 peer-checked:opacity-100 transition-opacity"></i>
                            </div>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="mt-8 flex justify-between items-center px-4">
                    <?php if ($index > 0): ?>
                    <button type="button" onclick="prevStep(<?php echo $index; ?>)" class="text-slate-400 font-bold text-sm hover:text-slate-600">
                        <i class="bi bi-arrow-left"></i> Pertanyaan Sebelumnya
                    </button>
                    <?php else: ?>
                    <div></div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>

            <div id="submit-section" class="step-hidden text-center py-10">
                <div class="bg-emerald-50 border border-emerald-100 rounded-[2.5rem] p-10 mb-8">
                    <i class="bi bi-check-all text-6xl text-emerald-500 mb-4 block"></i>
                    <h3 class="text-2xl font-black text-emerald-900 mb-2">Semua Terjawab!</h3>
                    <p class="text-emerald-700 text-sm opacity-80">Klik tombol di bawah untuk melihat hasil rekomendasi jurusan Anda.</p>
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white py-5 rounded-2xl font-black shadow-xl shadow-blue-200 hover:bg-blue-700 transition-all active:scale-95 uppercase tracking-widest">
                    Lihat Hasil Rekomendasi
                </button>
            </div>
        </form>
    </main>

    <script>
        const totalSteps = <?php echo count($minatbakat_list); ?>;

        function updateProgress(current) {
            const percent = Math.round(((current + 1) / totalSteps) * 100);
            document.getElementById('progress-bar').style.width = percent + '%';
            document.getElementById('progress-text').innerText = percent + '%';
        }

        function nextStep(current) {
            updateProgress(current);
            setTimeout(() => {
                document.getElementById('step-' + current).classList.replace('step-active', 'step-hidden');
                if (current + 1 < totalSteps) {
                    document.getElementById('step-' + (current + 1)).classList.replace('step-hidden', 'step-active');
                    window.scrollTo(0,0);
                } else {
                    document.getElementById('submit-section').classList.replace('step-hidden', 'step-active');
                    window.scrollTo(0,document.body.scrollHeight);
                }
            }, 300);
        }

        function prevStep(current) {
            document.getElementById('step-' + current).classList.replace('step-active', 'step-hidden');
            document.getElementById('step-' + (current - 1)).classList.replace('step-hidden', 'step-active');
            updateProgress(current - 2);
        }
    </script>
</body>
</html>