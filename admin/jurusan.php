<?php 
include 'header.php'; 

// ==========================================
// 1. LOGIKA TAMBAH DATA JURUSAN
// ==========================================
if(isset($_POST['tambah'])) {
    $kode = mysqli_real_escape_string($conn, $_POST['kode_jurusan']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_jurusan']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    
    $query = mysqli_query($conn, "INSERT INTO jurusan (kode_jurusan, nama_jurusan, deskripsi) VALUES ('$kode', '$nama', '$deskripsi')");
    if($query) {
        echo "<script>window.location='jurusan.php'</script>";
    }
}

// ==========================================
// 2. LOGIKA EDIT DATA JURUSAN
// ==========================================
if(isset($_POST['edit'])) {
    $id = $_POST['id_jurusan'];
    $kode = mysqli_real_escape_string($conn, $_POST['kode_jurusan']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_jurusan']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    
    $query = mysqli_query($conn, "UPDATE jurusan SET kode_jurusan='$kode', nama_jurusan='$nama', deskripsi='$deskripsi' WHERE id_jurusan='$id'");
    if($query) {
        echo "<script>window.location='jurusan.php'</script>";
    }
}

// ==========================================
// 3. LOGIKA HAPUS DATA JURUSAN
// ==========================================
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $query = mysqli_query($conn, "DELETE FROM jurusan WHERE id_jurusan='$id'");
    if($query) {
        echo "<script>window.location='jurusan.php'</script>";
    }
}
?>

<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Data Jurusan SMK</h1>
        <p class="text-slate-500 text-sm">Kelola daftar program keahlian di SMK N 1 BRN.</p>
    </div>
    <button onclick="bukaModalTambah()" class="bg-blue-600 text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-blue-600/30 hover:bg-blue-700 hover:-translate-y-0.5 transition-all">
        + Tambah Jurusan
    </button>
</div>

<div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 text-slate-400 text-[10px] uppercase tracking-widest font-bold">
                <tr>
                    <th class="px-6 py-4 text-center">No</th>
                    <th class="px-6 py-4">Kode</th>
                    <th class="px-6 py-4">Nama Jurusan</th>
                    <th class="px-6 py-4">Deskripsi</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                <?php 
                $no = 1;
                $q = mysqli_query($conn, "SELECT * FROM jurusan ORDER BY kode_jurusan ASC");
                if(mysqli_num_rows($q) > 0) {
                    while($d = mysqli_fetch_array($q)) {
                ?>
                <tr class="hover:bg-blue-50/30 transition-colors">
                    <td class="px-6 py-4 text-slate-400 font-medium text-center"><?php echo $no++; ?></td>
                    <td class="px-6 py-4 font-bold text-blue-600"><?php echo $d['kode_jurusan']; ?></td>
                    <td class="px-6 py-4 font-bold text-slate-700"><?php echo $d['nama_jurusan']; ?></td>
                    <td class="px-6 py-4 text-slate-500 italic truncate max-w-xs"><?php echo $d['deskripsi']; ?></td>
                    <td class="px-6 py-4 text-center flex justify-center gap-2">
                        <button 
                            onclick="bukaModalEdit('<?php echo $d['id_jurusan']; ?>', '<?php echo $d['kode_jurusan']; ?>', '<?php echo $d['nama_jurusan']; ?>', '<?php echo addslashes($d['deskripsi']); ?>')"
                            class="text-blue-600 hover:text-white font-bold px-4 py-1.5 bg-blue-50 hover:bg-blue-600 rounded-lg transition-all">
                            Edit
                        </button>
                        <a href="?hapus=<?php echo $d['id_jurusan']; ?>" 
                           onclick="return confirm('Yakin ingin menghapus jurusan ini?')" 
                           class="text-red-500 hover:text-white font-bold px-4 py-1.5 bg-red-50 hover:bg-red-500 rounded-lg transition-all">
                           Hapus
                        </a>
                    </td>
                </tr>
                <?php 
                    } 
                } else {
                    echo "<tr><td colspan='5' class='px-6 py-10 text-center text-slate-400 italic'>Belum ada data jurusan.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<div id="modalTambah" class="hidden fixed inset-0 z-[60] flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
    <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-blue-50/50">
            <h3 class="text-xl font-bold text-blue-900">Tambah Jurusan</h3>
            <button onclick="tutupModalTambah()" class="text-slate-400 hover:text-slate-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <form action="" method="POST" class="p-8 space-y-4">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Kode Jurusan</label>
                <input type="text" name="kode_jurusan" placeholder="J01" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-600 outline-none transition-all">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Nama Jurusan</label>
                <input type="text" name="nama_jurusan" placeholder="Teknik Jaringan Komputer" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-600 outline-none transition-all">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Deskripsi / Prospek</label>
                <textarea name="deskripsi" rows="4" placeholder="Jelaskan secara singkat..." class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-600 outline-none transition-all"></textarea>
            </div>
            <button type="submit" name="tambah" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-600/30 transition-all">Simpan Jurusan</button>
        </form>
    </div>
</div>

<div id="modalEdit" class="hidden fixed inset-0 z-[60] flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
    <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-amber-50/50">
            <h3 class="text-xl font-bold text-amber-900">Edit Data Jurusan</h3>
            <button onclick="tutupModalEdit()" class="text-slate-400 hover:text-slate-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <form action="" method="POST" class="p-8 space-y-4">
            <input type="hidden" name="id_jurusan" id="edit_id">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Kode Jurusan</label>
                <input type="text" name="kode_jurusan" id="edit_kode" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-600 outline-none transition-all">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Nama Jurusan</label>
                <input type="text" name="nama_jurusan" id="edit_nama" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-600 outline-none transition-all">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Deskripsi / Prospek</label>
                <textarea name="deskripsi" id="edit_deskripsi" rows="4" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-600 outline-none transition-all"></textarea>
            </div>
            <button type="submit" name="edit" class="w-full bg-amber-600 text-white font-bold py-4 rounded-xl hover:bg-amber-700 shadow-lg shadow-amber-600/30 transition-all">Update Jurusan</button>
        </form>
    </div>
</div>

<script>
    function bukaModalTambah() { document.getElementById('modalTambah').classList.remove('hidden'); }
    function tutupModalTambah() { document.getElementById('modalTambah').classList.add('hidden'); }

    function bukaModalEdit(id, kode, nama, deskripsi) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_kode').value = kode;
        document.getElementById('edit_nama').value = nama;
        document.getElementById('edit_deskripsi').value = deskripsi;
        document.getElementById('modalEdit').classList.remove('hidden');
    }
    function tutupModalEdit() { document.getElementById('modalEdit').classList.add('hidden'); }

    window.onclick = function(event) {
        if (event.target == document.getElementById('modalTambah')) tutupModalTambah();
        if (event.target == document.getElementById('modalEdit')) tutupModalEdit();
    }
</script>

<?php include 'footer.php'; ?>