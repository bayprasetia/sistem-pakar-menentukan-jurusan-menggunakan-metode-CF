<?php
// Memulai sesi untuk menyimpan data login pengguna sementara mereka menavigasi aplikasi
session_start();

// Mengimpor file konfigurasi database. Pastikan path 'config/koneksi.php' sudah benar
include 'config/koneksi.php'; 

// Inisialisasi variabel untuk menampung pesan notifikasi dan tipe warnanya
$pesan = '';
$tipe_pesan = ''; // Akan diisi 'error' (merah) atau 'success' (hijau)

// ==========================================
// 1. LOGIKA BUAT AKUN (REGISTER SISWA)
// ==========================================
// Mengecek apakah tombol dengan name="register" diklik/disubmit
if (isset($_POST['register'])) {
    // Mencegah SQL Injection dengan membersihkan inputan user sebelum diproses
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Cek di database apakah username yang diinput sudah dipakai oleh pengguna lain
    $cek_user = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    
    // Jika username sudah ada (jumlah baris > 0), tampilkan pesan error
    if (mysqli_num_rows($cek_user) > 0) {
        $pesan = "Username sudah terdaftar! Silakan gunakan username lain.";
        $tipe_pesan = "error";
    } else {
        // Jika username belum ada, simpan data ke database
        // Set level default sebagai 'user' (siswa biasa)
        $query_insert = "INSERT INTO users (nama_lengkap, username, password, level) 
                         VALUES ('$nama_lengkap', '$username', '$password', 'user')";
        
        // Eksekusi query insert dan cek keberhasilannya
        if (mysqli_query($conn, $query_insert)) {
            $pesan = "Akun berhasil dibuat! Silakan login dengan akun baru Anda.";
            $tipe_pesan = "success";
        } else {
            $pesan = "Terjadi kesalahan saat membuat akun.";
            $tipe_pesan = "error";
        }
    }
}

// ==========================================
// 2. LOGIKA LOGIN (ADMIN, PANITIA & SISWA)
// ==========================================
// Mengecek apakah tombol dengan name="login" diklik/disubmit
if (isset($_POST['login'])) {
    // Mencegah SQL Injection pada inputan login
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']); 

    // Mencari data user di database yang cocok dengan username dan password
    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    
    // Jika data ditemukan (login berhasil)
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query); // Mengambil baris data dari database
        
        // Menyimpan data penting ke dalam session untuk digunakan di halaman lain
        $_SESSION['id_user']      = $data['id_user'];
        $_SESSION['username']     = $data['username'];
        $_SESSION['nama_lengkap'] = $data['nama_lengkap'];
        $_SESSION['level']        = $data['level'];

        // Cek hak akses (level) user, lalu arahkan (redirect) ke dashboard yang sesuai
        if ($data['level'] == 'admin') {
            // Arahkan ke folder admin
            header("Location: admin/index.php");
            exit();
        } elseif ($data['level'] == 'panitia') {
            // Arahkan ke folder panitia untuk memverifikasi berkas
            header("Location: panitia/dashboard_panitia.php"); 
            exit();
        } else {
            // Arahkan ke folder user untuk mulai tes dan daftar
            header("Location: user/index.php"); 
            exit();
        }
    } else {
        // Jika data tidak ditemukan (login gagal), tampilkan pesan error
        $pesan = "Username atau password salah!";
        $tipe_pesan = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Daftar | Sistem Pakar SMK N 1 BRN</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        /* Mengaplikasikan font Inter ke seluruh body */
        body { font-family: 'Inter', sans-serif; }
        
        /* Animasi transisi khusus untuk perpindahan antara form login dan register */
        .form-transition { transition: opacity 0.3s ease, transform 0.3s ease; }
        .hide-form { opacity: 0; transform: translateY(10px); pointer-events: none; position: absolute; visibility: hidden; }
        .show-form { opacity: 1; transform: translateY(0); pointer-events: auto; position: relative; visibility: visible; }
    </style>
</head>
<body class="bg-blue-50/50 text-gray-800 min-h-screen flex items-center justify-center p-4 md:p-6">

    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col md:flex-row w-full max-w-5xl min-h-[600px]">
        
        <div class="w-full md:w-1/2 bg-blue-600 text-white p-12 flex flex-col justify-center relative overflow-hidden hidden md:flex">
            <div class="absolute inset-0 z-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
            <div class="absolute -top-20 -left-20 w-64 h-64 bg-blue-500 rounded-full mix-blend-multiply filter blur-2xl opacity-70"></div>
            <div class="absolute -bottom-20 -right-20 w-64 h-64 bg-blue-700 rounded-full mix-blend-multiply filter blur-2xl opacity-70"></div>

            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-8">
                    <img src="asset/logo.png" alt="Logo" class="w-12 h-12 rounded-xl shadow-md bg-white p-1 object-contain">
                    <span class="font-bold text-2xl tracking-tight text-white">SMK N 1 BRN</span>
                </div>
                
                <h1 class="text-4xl font-extrabold leading-tight mb-4" id="side-title">Selamat Datang Kembali</h1>
                <p class="text-blue-100 text-lg leading-relaxed mb-8" id="side-desc">
                    Silakan masuk ke akun Anda untuk mengakses fitur sistem pakar dan pendaftaran PPDB.
                </p>
                
                <div class="flex items-center gap-4 text-sm font-semibold text-blue-200">
                    <span class="flex items-center gap-2">✔ Akurat</span>
                    <span class="flex items-center gap-2">✔ Cepat</span>
                    <span class="flex items-center gap-2">✔ Terpercaya</span>
                </div>
            </div>
        </div>

        <div class="w-full md:w-1/2 p-8 md:p-14 flex flex-col justify-center bg-white relative">
            
            <a href="index.php" class="absolute top-6 right-6 text-sm font-semibold text-gray-400 hover:text-blue-600 transition-colors flex items-center gap-2 z-20">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Beranda
            </a>

            <div class="max-w-md w-full mx-auto relative">
                
                <?php if ($pesan != ''): ?>
                <div class="mb-6 p-4 rounded-xl shadow-sm flex items-start gap-3 <?php echo ($tipe_pesan == 'error') ? 'bg-red-50 border-l-4 border-red-500 text-red-700' : 'bg-green-50 border-l-4 border-green-500 text-green-700'; ?>">
                    <?php if ($tipe_pesan == 'error'): ?>
                        <svg class="w-5 h-5 text-red-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <?php else: ?>
                        <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <?php endif; ?>
                    <span class="text-sm font-semibold"><?php echo $pesan; ?></span>
                </div>
                <?php endif; ?>

                <div id="form-login" class="form-transition show-form w-full">
                    <div class="text-center md:text-left mb-8">
                        <h2 class="text-3xl font-extrabold text-blue-950 mb-2">Masuk Akun</h2>
                        <p class="text-gray-500 text-sm">Gunakan username dan password yang sudah terdaftar.</p>
                    </div>

                    <form action="" method="POST" class="space-y-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Username</label>
                            <input type="text" name="username" required 
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 transition-all" 
                                placeholder="Masukkan username">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Password</label>
                            <input type="password" name="password" required 
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 transition-all" 
                                placeholder="••••••••">
                        </div>
                        <button type="submit" name="login" 
                            class="w-full bg-blue-600 text-white font-bold py-3.5 rounded-xl hover:bg-blue-700 transition-colors shadow-lg shadow-blue-600/30 hover:-translate-y-0.5 mt-2">
                            Masuk
                        </button>
                    </form>
                    
                    <p class="text-center text-sm text-gray-500 mt-8">
                        Belum punya akun siswa? 
                        <button type="button" onclick="toggleForm('register')" class="text-blue-600 font-bold hover:underline">Buat Akun</button>
                    </p>
                </div>

                <div id="form-register" class="form-transition hide-form w-full">
                    <div class="text-center md:text-left mb-8">
                        <h2 class="text-3xl font-extrabold text-blue-950 mb-2">Buat Akun Siswa</h2>
                        <p class="text-gray-500 text-sm">Lengkapi data diri Anda untuk pendaftaran dan tes minat bakat.</p>
                    </div>

                    <form action="" method="POST" class="space-y-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" required 
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 transition-all" 
                                placeholder="Nama sesuai identitas">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Username Baru</label>
                            <input type="text" name="username" required 
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 transition-all" 
                                placeholder="Buat username tanpa spasi">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Password</label>
                            <input type="password" name="password" required 
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 transition-all" 
                                placeholder="Buat password yang kuat">
                        </div>
                        <button type="submit" name="register" 
                            class="w-full bg-green-600 text-white font-bold py-3.5 rounded-xl hover:bg-green-700 transition-colors shadow-lg shadow-green-600/30 hover:-translate-y-0.5 mt-2">
                            Daftar Sekarang
                        </button>
                    </form>
                    
                    <p class="text-center text-sm text-gray-500 mt-6">
                        Sudah punya akun? 
                        <button type="button" onclick="toggleForm('login')" class="text-blue-600 font-bold hover:underline">Masuk di sini</button>
                    </p>
                </div>

            </div>
        </div>
    </div>

    <script>
        // Fungsi untuk mengganti tampilan form (dari Login ke Register, atau sebaliknya)
        function toggleForm(target) {
            // Mengambil elemen-elemen dari DOM berdasarkan ID
            const formLogin = document.getElementById('form-login');
            const formRegister = document.getElementById('form-register');
            const sideTitle = document.getElementById('side-title');
            const sideDesc = document.getElementById('side-desc');

            // Jika tujuan yang dituju adalah form 'register'
            if (target === 'register') {
                formLogin.classList.replace('show-form', 'hide-form'); // Sembunyikan login
                formRegister.classList.replace('hide-form', 'show-form'); // Tampilkan register
                
                // Ubah teks branding di sebelah kiri agar relevan dengan proses pendaftaran
                if(sideTitle) sideTitle.innerText = "Mulai Perjalanan Anda";
                if(sideDesc) sideDesc.innerText = "Buat akun untuk mendaftar PPDB dan mengetahui jurusan yang paling sesuai dengan potensi Anda di SMK N 1 BRN.";
            } 
            // Jika tujuan yang dituju adalah form 'login'
            else {
                formRegister.classList.replace('show-form', 'hide-form'); // Sembunyikan register
                formLogin.classList.replace('hide-form', 'show-form'); // Tampilkan login
                
                // Kembalikan teks branding di sebelah kiri ke default login
                if(sideTitle) sideTitle.innerText = "Selamat Datang Kembali";
                if(sideDesc) sideDesc.innerText = "Silakan masuk ke akun Anda untuk mengakses fitur sistem pakar dan pendaftaran PPDB.";
            }
        }

        // Script PHP disisipkan dalam JS: 
        // Jika registrasi berhasil ($tipe_pesan == 'success'), otomatis tampilkan kembali form login
        <?php if ($tipe_pesan == 'success'): ?>
            toggleForm('login');
        <?php endif; ?>
    </script>
</body>
</html>