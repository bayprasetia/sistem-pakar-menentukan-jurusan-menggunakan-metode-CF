<?php 
include 'header.php'; 

// ==========================================
// 1. LOGIKA TAMBAH RULE
// ==========================================
if(isset($_POST['tambah'])) {
    $id_minatbakat = $_POST['id_minatbakat'];
    $id_jurusan = $_POST['id_jurusan'];
    $mb = $_POST['mb'];
    $md = $_POST['md'];
    
    $query = mysqli_query($conn, "INSERT INTO basis_pengetahuan (id_minatbakat, id_jurusan, mb, md) VALUES ('$id_minatbakat', '$id_jurusan', '$mb', '$md')");
    if($query) echo "<script>window.location='basis_pengetahuan.php'</script>";
}

// ==========================================
// 2. LOGIKA EDIT RULE
// ==========================================
if(isset($_POST['edit'])) {
    $id = $_POST['id_rule'];
    $id_minatbakat = $_POST['id_minatbakat'];
    $id_jurusan = $_POST['id_jurusan'];
    $mb = $_POST['mb'];
    $md = $_POST['md'];
    
    $query = mysqli_query($conn, "UPDATE basis_pengetahuan SET id_minatbakat='$id_minatbakat', id_jurusan='$id_jurusan', mb='$mb', md='$md' WHERE id_rule='$id'");
    if($query) echo "<script>window.location='basis_pengetahuan.php'</script>";
}

// ==========================================
// 3. LOGIKA HAPUS RULE
// ==========================================
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $query = mysqli_query($conn, "DELETE FROM basis_pengetahuan WHERE id_rule='$id'");
    if($query) echo "<script>window.location='basis_pengetahuan.php'</script>";
}
?>

<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Basis Pengetahuan (MB & MD)</h1>
        <p class="text-slate-500 text-sm">Tentukan nilai kepastian pakar untuk setiap minat/bakat terhadap jurusan.</p>
    </div>
    <button onclick="bukaModalTambah()" class="bg-blue-600 text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-blue-600/30 hover:bg-blue-700 transition-all">
        + Tambah Rule
    </button>
</div>

<div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 text-slate-400 text-[10px] uppercase tracking-widest font-bold">
                <tr>
                    <th class="px-6 py-4 text-center">No</th>
                    <th class="px-6 py-4">Minat / Bakat</th>
                    <th class="px-6 py-4">Jurusan</th>
                    <th class="px-6 py-4 text-center">MB</th>
                    <th class="px-6 py-4 text-center">MD</th>
                    <th class="px-6 py-4 text-center">CF PAKAR</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                <?php 
                $no = 1;
                // Pastikan SELECT memanggil kolom mb dan md serta tabel minatbakat
                $sql = "SELECT bp.*, m.nama_minatbakat, m.kode_minatbakat, j.nama_jurusan 
                        FROM basis_pengetahuan bp
                        JOIN minatbakat m ON bp.id_minatbakat = m.id_minatbakat
                        JOIN jurusan j ON bp.id_jurusan = j.id_jurusan
                        ORDER BY m.kode_minatbakat ASC";
                $q = mysqli_query($conn, $sql);
                while($d = mysqli_fetch_array($q)) {
                    // Cek jika md belum ada di array untuk menghindari warning
                    $val_mb = isset($d['mb']) ? $d['mb'] : 0;
                    $val_md = isset($d['md']) ? $d['md'] : 0;
                    $cf_pakar = $val_mb - $val_md;
                ?>
                <tr class="hover:bg-blue-50/30 transition-colors">
                    <td class="px-6 py-4 text-slate-400 text-center"><?php echo $no++; ?></td>
                    <td class="px-6 py-4">
                        <span class="text-blue-600 font-bold block">[<?php echo $d['kode_minatbakat']; ?>]</span>
                        <span class="text-slate-700 font-medium"><?php echo $d['nama_minatbakat']; ?></span>
                    </td>
                    <td class="px-6 py-4 font-bold text-slate-700"><?php echo $d['nama_jurusan']; ?></td>
                    <td class="px-6 py-4 text-center text-emerald-600 font-bold"><?php echo $val_mb; ?></td>
                    <td class="px-6 py-4 text-center text-red-500 font-bold"><?php echo $val_md; ?></td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-3 py-1 bg-blue-600 text-white rounded-lg font-black text-xs">
                            <?php echo $cf_pakar; ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center gap-2">
                            <button onclick="bukaModalEdit('<?php echo $d['id_rule']; ?>', '<?php echo $d['id_minatbakat']; ?>', '<?php echo $d['id_jurusan']; ?>', '<?php echo $val_mb; ?>', '<?php echo $val_md; ?>')" class="text-blue-600 font-bold px-3 py-1.5 bg-blue-50 hover:bg-blue-600 hover:text-white rounded-lg transition-all text-xs">Edit</button>
                            <a href="?hapus=<?php echo $d['id_rule']; ?>" onclick="return confirm('Hapus?')" class="text-red-500 font-bold px-3 py-1.5 bg-red-50 hover:bg-red-500 hover:text-white rounded-lg transition-all text-xs">Hapus</a>
                        </div>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<div id="modalTambah" class="hidden fixed inset-0 z-[60] flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
    <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-blue-50/50">
            <h3 class="text-xl font-bold text-blue-900">Tambah Rule Baru</h3>
            <button onclick="tutupModalTambah()" class="text-slate-400 hover:text-slate-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
        </div>
        <form action="" method="POST" class="p-8 space-y-4 text-left">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Minat / Bakat</label>
                <select name="id_minatbakat" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:ring-2 focus:ring-blue-600">
                    <option value="">-- Pilih Minat/Bakat --</option>
                    <?php 
                    $minat = mysqli_query($conn, "SELECT * FROM minatbakat ORDER BY kode_minatbakat ASC");
                    while($rm = mysqli_fetch_array($minat)) echo "<option value='$rm[id_minatbakat]'>$rm[kode_minatbakat] - $rm[nama_minatbakat]</option>";
                    ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Jurusan</label>
                <select name="id_jurusan" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:ring-2 focus:ring-blue-600">
                    <option value="">-- Pilih Jurusan --</option>
                    <?php 
                    $jur = mysqli_query($conn, "SELECT * FROM jurusan ORDER BY kode_jurusan ASC");
                    while($rj = mysqli_fetch_array($jur)) echo "<option value='$rj[id_jurusan]'>$rj[nama_jurusan]</option>";
                    ?>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Nilai MB</label>
                    <input type="number" step="0.01" min="0" max="1" name="mb" placeholder="0.8" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:ring-2 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Nilai MD</label>
                    <input type="number" step="0.01" min="0" max="1" name="md" placeholder="0.1" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:ring-2 focus:ring-blue-600">
                </div>
            </div>
            <button type="submit" name="tambah" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl hover:bg-blue-700 shadow-lg transition-all mt-4">Simpan Rule</button>
        </form>
    </div>
</div>

<div id="modalEdit" class="hidden fixed inset-0 z-[60] flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
    <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-amber-50/50">
            <h3 class="text-xl font-bold text-amber-900">Edit Rule</h3>
            <button onclick="tutupModalEdit()" class="text-slate-400 hover:text-slate-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
        </div>
        <form action="" method="POST" class="p-8 space-y-4 text-left">
            <input type="hidden" name="id_rule" id="edit_id">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Minat / Bakat</label>
                <select name="id_minatbakat" id="edit_minatbakat" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:ring-2 focus:ring-blue-600">
                    <?php 
                    $minat = mysqli_query($conn, "SELECT * FROM minatbakat ORDER BY kode_minatbakat ASC");
                    while($rm = mysqli_fetch_array($minat)) echo "<option value='$rm[id_minatbakat]'>$rm[kode_minatbakat] - $rm[nama_minatbakat]</option>";
                    ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Jurusan</label>
                <select name="id_jurusan" id="edit_jurusan" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:ring-2 focus:ring-blue-600">
                    <?php 
                    $jur = mysqli_query($conn, "SELECT * FROM jurusan ORDER BY kode_jurusan ASC");
                    while($rj = mysqli_fetch_array($jur)) echo "<option value='$rj[id_jurusan]'>$rj[nama_jurusan]</option>";
                    ?>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Nilai MB</label>
                    <input type="number" step="0.01" min="0" max="1" name="mb" id="edit_mb" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:ring-2 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Nilai MD</label>
                    <input type="number" step="0.01" min="0" max="1" name="md" id="edit_md" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:ring-2 focus:ring-blue-600">
                </div>
            </div>
            <button type="submit" name="edit" class="w-full bg-amber-600 text-white font-bold py-4 rounded-xl hover:bg-amber-700 shadow-lg transition-all mt-4">Update Rule</button>
        </form>
    </div>
</div>

<script>
    function bukaModalTambah() { document.getElementById('modalTambah').classList.remove('hidden'); }
    function tutupModalTambah() { document.getElementById('modalTambah').classList.add('hidden'); }

    function bukaModalEdit(id, id_minat, id_jur, mb, md) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_minatbakat').value = id_minat;
        document.getElementById('edit_jurusan').value = id_jur;
        document.getElementById('edit_mb').value = mb;
        document.getElementById('edit_md').value = md;
        document.getElementById('modalEdit').classList.remove('hidden');
    }
    function tutupModalEdit() { document.getElementById('modalEdit').classList.add('hidden'); }

    window.onclick = function(event) {
        if (event.target == document.getElementById('modalTambah')) tutupModalTambah();
        if (event.target == document.getElementById('modalEdit')) tutupModalEdit();
    }
</script>

<?php include 'footer.php'; ?>