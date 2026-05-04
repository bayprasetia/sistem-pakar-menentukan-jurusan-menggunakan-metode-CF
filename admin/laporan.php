<?php 
include 'header.php'; 

// ==========================================
// LOGIKA HAPUS LAPORAN
// ==========================================
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $query = mysqli_query($conn, "DELETE FROM hasil_konsultasi WHERE id_hasil='$id'");
    if($query) {
        echo "<script>window.location='laporan.php'</script>";
    }
}
?>

<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Laporan Hasil Konsultasi</h1>
        <p class="text-slate-500 text-sm">Rekapitulasi hasil diagnosa minat bakat siswa SMK N 1 BRN.</p>
    </div>
    <button onclick="window.print()" class="bg-white border-2 border-blue-600 text-blue-600 px-6 py-3 rounded-xl font-bold shadow-sm hover:bg-blue-50 transition-all flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
        Cetak Laporan
    </button>
</div>

<div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden print:border-none print:shadow-none">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 text-slate-400 text-[10px] uppercase tracking-widest font-bold">
                <tr>
                    <th class="px-6 py-4 text-center">No</th>
                    <th class="px-6 py-4">Nama Siswa</th>
                    <th class="px-6 py-4">Hasil Rekomendasi</th>
                    <th class="px-6 py-4 text-center">Nilai Kepastian</th>
                    <th class="px-6 py-4 text-center">Tanggal Tes</th>
                    <th class="px-6 py-4 text-center print:hidden">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                <?php 
                $no = 1;
                // Query JOIN untuk mengambil nama user dan nama jurusan
                $sql = "SELECT h.*, u.nama_lengkap, j.nama_jurusan 
                        FROM hasil_konsultasi h
                        JOIN users u ON h.id_user = u.id_user
                        JOIN jurusan j ON h.id_jurusan = j.id_jurusan
                        ORDER BY h.tanggal DESC";
                $q = mysqli_query($conn, $sql);
                
                if(mysqli_num_rows($q) > 0) {
                    while($d = mysqli_fetch_array($q)) {
                        // Persentase CF
                        $persentase = round($d['nilai_cf'] * 100, 2);
                ?>
                <tr class="hover:bg-blue-50/30 transition-colors">
                    <td class="px-6 py-4 text-slate-400 font-medium text-center"><?php echo $no++; ?></td>
                    <td class="px-6 py-4 font-bold text-slate-700 uppercase"><?php echo $d['nama_lengkap']; ?></td>
                    <td class="px-6 py-4 font-bold text-blue-600"><?php echo $d['nama_jurusan']; ?></td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full font-black text-xs">
                            <?php echo $persentase; ?>%
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center text-slate-500">
                        <?php echo date('d/m/Y H:i', strtotime($d['tanggal'])); ?>
                    </td>
                    <td class="px-6 py-4 text-center print:hidden">
                        <a href="?hapus=<?php echo $d['id_hasil']; ?>" 
                           onclick="return confirm('Hapus record laporan ini?')" 
                           class="text-red-500 hover:text-white font-bold px-4 py-1.5 bg-red-50 hover:bg-red-500 rounded-lg transition-all text-xs inline-block">
                           Hapus
                        </a>
                    </td>
                </tr>
                <?php 
                    } 
                } else {
                    echo "<tr><td colspan='6' class='px-6 py-10 text-center text-slate-400 italic'>Belum ada riwayat konsultasi siswa.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<style>
    @media print {
        aside, nav, header, button, .print\:hidden {
            display: none !important;
        }
        main {
            padding: 0 !important;
            margin: 0 !important;
        }
        body {
            background-color: white !important;
        }
        .text-blue-600 {
            color: black !important;
        }
    }
</style>

<?php include 'footer.php'; ?>