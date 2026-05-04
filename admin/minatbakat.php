<?php 
include 'header.php'; 

// ==========================================
// 1. LOGIKA TAMBAH DATA
// ==========================================
if(isset($_POST['tambah'])) {
    $kode = mysqli_real_escape_string($conn, $_POST['kode_minatbakat']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_minatbakat']);
    
    $query = mysqli_query($conn, "INSERT INTO minatbakat (kode_minatbakat, nama_minatbakat) VALUES ('$kode', '$nama')");
    if($query) {
        echo "<script>window.location='minatbakat.php'</script>";
    }
}

// ==========================================
// 2. LOGIKA EDIT DATA
// ==========================================
if(isset($_POST['edit'])) {
    $id = $_POST['id_minatbakat'];
    $kode = mysqli_real_escape_string($conn, $_POST['kode_minatbakat']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_minatbakat']);
    
    $query = mysqli_query($conn, "UPDATE minatbakat SET kode_minatbakat='$kode', nama_minatbakat='$nama' WHERE id_minatbakat='$id'");
    if($query) {
        echo "<script>window.location='minatbakat.php'</script>";
    }
}

// ==========================================
// 3. LOGIKA HAPUS DATA
// ==========================================
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $query = mysqli_query($conn, "DELETE FROM minatbakat WHERE id_minatbakat='$id'");
    if($query) {
        echo "<script>window.location='minatbakat.php'</script>";
    }
}
?>

<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Data Minat dan Bakat</h1>
        <p class="text-slate-500 text-sm">Kelola daftar kriteria untuk perhitungan Certainty Factor.</p>
    </div>
    <button onclick="bukaModalTambah()" class="bg-blue-600 text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-blue-600/30 hover:bg-blue-700 hover:-translate-y-0.5 transition-all">
        + Tambah Minat/Bakat
    </button>
</div>

<div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 text-slate-400 text-[10px] uppercase tracking-widest font-bold">
                <tr>
                    <th class="px-6 py-4">No</th>
                    <th class="px-6 py-4">Kode</th>
                    <th class="px-6 py-4">Deskripsi Minat / Bakat</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                <?php 
                $no = 1;
                $q = mysqli_query($conn, "SELECT * FROM minatbakat ORDER BY kode_minatbakat ASC");
                if(mysqli_num_rows($q) > 0) {
                    while($d = mysqli_fetch_array($q)) {
                ?>
                <tr class="hover:bg-blue-50/30 transition-colors">
                    <td class="px-6 py-4 text-slate-400 font-medium"><?php echo $no++; ?></td>
                    <td class="px-6 py-4 font-bold text-blue-600"><?php echo $d['kode_minatbakat']; ?></td>
                    <td class="px-6 py-4 font-medium text-slate-700"><?php echo $d['nama_minatbakat']; ?></td>
                    <td class="px-6 py-4 text-center flex justify-center gap-2">
                        <button 
                            onclick="bukaModalEdit('<?php echo $d['id_minatbakat']; ?>', '<?php echo $d['kode_minatbakat']; ?>', '<?php echo htmlspecialchars($d['nama_minatbakat'], ENT_QUOTES); ?>')"
                            class="text-blue-600 hover:text-white font-bold px-4 py-1.5 bg-blue-50 hover:bg-blue-600 rounded-lg transition-all">
                            Edit
                        </button>
                        <a href="?hapus=<?php echo $d['id_minatbakat']; ?>" 
                           onclick="return confirm('Yakin ingin menghapus data ini?')" 
                           class="text-red-500 hover:text-white font-bold px-4 py-1.5 bg-red-50 hover:bg-red-500 rounded-lg transition-all">
                           Hapus
                        </a>
                    </td>
                </tr>
                <?php 
                    } 
                } else {
                    echo "<tr><td colspan='4' class='px-6 py-10 text-center text-slate-400 italic'>Belum ada data minat/bakat. Silakan tambah data baru.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL TAMBAH -->
<div id="modalTambah" class="hidden fixed inset-0 z-[60] flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
    <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden scale-up">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-blue-50/50">
            <h3 class="text-xl font-bold text-blue-900">Tambah Minat/Bakat Baru</h3>
            <button onclick="tutupModalTambah()" class="text-slate-400 hover:text-slate-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <form action="" method="POST" class="p-8 space-y-5">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Kode Minat/Bakat</label>
                <input type="text" name="kode_minatbakat" placeholder="Contoh: MB01" required 
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-600 outline-none transition-all">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi Minat / Bakat</label>
                <textarea name="nama_minatbakat" required rows="3" placeholder="Masukkan deskripsi minat/bakat..."
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-600 outline-none transition-all"></textarea>
            </div>
            <button type="submit" name="tambah" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-600/30 transition-all">Simpan Data</button>
        </form>
    </div>
</div>

<!-- MODAL EDIT -->
<div id="modalEdit" class="hidden fixed inset-0 z-[60] flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
    <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-amber-50/50">
            <h3 class="text-xl font-bold text-amber-900">Edit Data Minat/Bakat</h3>
            <button onclick="tutupModalEdit()" class="text-slate-400 hover:text-slate-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <form action="" method="POST" class="p-8 space-y-5">
            <input type="hidden" name="id_minatbakat" id="edit_id">
            
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Kode Minat/Bakat</label>
                <input type="text" name="kode_minatbakat" id="edit_kode" required 
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-600 outline-none transition-all">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Deskripsi Minat / Bakat</label>
                <textarea name="nama_minatbakat" id="edit_nama" required rows="3"
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-600 outline-none transition-all"></textarea>
            </div>
            <button type="submit" name="edit" class="w-full bg-amber-600 text-white font-bold py-4 rounded-xl hover:bg-amber-700 shadow-lg shadow-amber-600/30 transition-all">Update Data</button>
        </form>
    </div>
</div>

<script>
    // Fungsi Modal Tambah
    function bukaModalTambah() {
        document.getElementById('modalTambah').classList.remove('hidden');
    }
    function tutupModalTambah() {
        document.getElementById('modalTambah').classList.add('hidden');
    }

    // Fungsi Modal Edit
    function bukaModalEdit(id, kode, nama) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_kode').value = kode;
        document.getElementById('edit_nama').value = nama;
        document.getElementById('modalEdit').classList.remove('hidden');
    }
    function tutupModalEdit() {
        document.getElementById('modalEdit').classList.add('hidden');
    }

    // Tutup modal jika user klik di luar area box modal
    window.onclick = function(event) {
        if (event.target == document.getElementById('modalTambah')) tutupModalTambah();
        if (event.target == document.getElementById('modalEdit')) tutupModalEdit();
    }
</script>

<?php include 'footer.php'; ?>