<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Penentu Jurusan | SMK N 1 BRN</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        /* Mengaplikasikan font Inter ke seluruh body */
        body { font-family: 'Inter', sans-serif; }
        
        /* Memberikan efek scroll yang halus ketika mengklik link jangkar (anchor link) */
        html { scroll-behavior: smooth; }
        
        /* Animasi kustom sederhana untuk efek kartu yang terangkat saat di-hover */
        .hover-lift { transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .hover-lift:hover { transform: translateY(-5px); box-shadow: 0 15px 30px -5px rgba(37, 99, 235, 0.15); }
    </style>
</head>
<body class="bg-blue-50/30 text-gray-800">

    <nav class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-blue-100 shadow-sm relative">
        <div class="flex items-center justify-between px-6 md:px-12 py-4">
            
            <div class="flex items-center gap-3">
                <img src="asset/logo.png" alt="Logo SMK" class="w-6 h-7 md:w-7 md:h-7">
                <span class="font-bold text-lg md:text-xl tracking-tight text-blue-900">SMK N 1 BRN</span>
            </div>
            
            <div class="hidden md:flex gap-8 text-sm font-semibold text-gray-500">
                <a href="#beranda" class="hover:text-blue-600 transition-colors">Beranda</a>
                <a href="#profil" class="hover:text-blue-600 transition-colors">Profil</a>
                <a href="#jurusan" class="hover:text-blue-600 transition-colors">Jurusan</a>
                <a href="#fasilitas" class="hover:text-blue-600 transition-colors">Fasilitas</a>
                <a href="#alamat" class="hover:text-blue-600 transition-colors">Alamat</a>
            </div>

            <div class="flex items-center gap-4">
                <a href="login.php" class="hidden md:inline-block bg-blue-600 text-white px-6 py-2.5 text-sm font-bold rounded-full hover:bg-blue-700 transition-colors shadow-md hover:shadow-lg">
                    LOGIN
                </a>
                
                <button id="mobile-menu-btn" class="block md:hidden text-blue-900 hover:text-blue-600 focus:outline-none">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="hidden md:hidden absolute w-full bg-white border-b border-blue-100 shadow-lg px-6 py-4 flex-col gap-4 text-sm font-semibold text-gray-600">
            <a href="#beranda" class="hover:text-blue-600 block py-2">Beranda</a>
            <a href="#profil" class="hover:text-blue-600 block py-2">Profil</a>
            <a href="#jurusan" class="hover:text-blue-600 block py-2">Jurusan</a>
            <a href="#fasilitas" class="hover:text-blue-600 block py-2">Fasilitas</a>
            <a href="#alamat" class="hover:text-blue-600 block py-2">Alamat</a>
            <hr class="border-blue-50 my-2">
            <a href="login.php" class="bg-blue-600 text-white px-6 py-3 text-center text-sm font-bold rounded-xl shadow-md w-full block">
                LOGIN
            </a>
        </div>
    </nav>

    <section id="beranda" class="flex flex-col-reverse md:flex-row items-center px-6 md:px-12 py-12 md:py-20 gap-10 min-h-[90vh]">
        
        <div class="w-full md:w-1/2 mt-10 md:mt-0 text-center md:text-left">
            <span class="inline-block py-1 px-3 rounded-full bg-blue-100 text-blue-700 text-xs font-bold tracking-wider mb-4 uppercase">Metode Certainty Factor</span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold leading-tight mb-6 text-blue-950">
                Sistem Cerdas <br class="hidden md:block"> <span class="text-blue-600">Penentu Jurusan</span>
            </h1>
            <p class="text-gray-600 mb-8 text-sm md:text-lg leading-relaxed max-w-lg mx-auto md:mx-0">
                Platform evaluasi minat dan bakat untuk membantu siswa menentukan jurusan terbaik dan meraih masa depan cerah di SMK Negeri 1 Bumi Ratu Nuban.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 mb-8 justify-center md:justify-start">
                <a href="login.php" class="bg-blue-600 text-white px-8 py-3.5 text-sm font-bold rounded-full hover:bg-blue-700 shadow-lg shadow-blue-600/30 transition-all hover:-translate-y-1">Mulai Tes Sekarang</a>
                <a href="#jurusan" class="bg-white border-2 border-blue-200 text-blue-700 px-8 py-3.5 text-sm font-bold rounded-full hover:bg-blue-50 hover:border-blue-300 transition-all text-center">Lihat Jurusan</a>
            </div>
            
            <div class="flex flex-wrap justify-center md:justify-start gap-4 md:gap-6 text-xs font-bold text-blue-800 mt-4 uppercase tracking-wider">
                <span class="flex items-center gap-2"><div class="w-2 h-2 rounded-full bg-blue-500"></div> Akurat</span>
                <span class="flex items-center gap-2"><div class="w-2 h-2 rounded-full bg-blue-500"></div> Cepat</span>
                <span class="flex items-center gap-2"><div class="w-2 h-2 rounded-full bg-blue-500"></div> Terpercaya</span>
            </div>
        </div>
        
        <div class="w-full md:w-1/2">
            <div class="w-full h-[300px] md:h-[500px] bg-gradient-to-br from-blue-100 to-white rounded-3xl border border-blue-200 shadow-2xl flex items-center justify-center relative overflow-hidden">
                <div class="absolute inset-0 z-20 opacity-30 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
                <div class="absolute inset-0 z-10 bg-blue-900/20 mix-blend-multiply"></div> 
                <img src="asset/siswa-smk.jpg" alt="Siswa SMK N 1 BRN Praktek" class="w-full h-full object-cover relative z-0">         
            </div>
        </div>
    </section>

    <section id="profil" class="px-6 md:px-12 py-16 md:py-24 bg-white">
        <div class="flex flex-col md:flex-row items-center gap-8 md:gap-20">
            
            <div class="w-full md:w-5/12">
                <div class="w-full h-64 md:h-80 bg-blue-50 rounded-3xl border border-blue-100 flex items-center justify-center shadow-lg relative overflow-hidden">
                    <div class="absolute -bottom-4 -right-4 w-24 h-24 bg-blue-100 rounded-full z-0"></div>
                    <div class="absolute -top-4 -left-4 w-16 h-16 bg-blue-200 rounded-full z-0"></div>
                    <div class="absolute inset-0 z-10 bg-blue-900/10 mix-blend-multiply"></div> 
                    <img src="asset/about-smk.jpg" alt="Gedung Sekolah" class="w-full h-full object-cover relative z-20">
                </div>
            </div>
            
            <div class="w-full md:w-7/12 text-center md:text-left">
                <h3 class="text-blue-600 font-bold text-sm tracking-widest uppercase mb-2">Profil Singkat</h3>
                <h2 class="text-3xl md:text-4xl font-extrabold mb-6 text-blue-950">SMK N 1 Bumi Ratu Nuban</h2>
                <p class="text-gray-600 mb-8 text-sm md:text-base leading-relaxed">
                    SMK Negeri 1 Bumi Ratu Nuban adalah lembaga pendidikan kejuruan yang berdedikasi untuk mencetak tenaga kerja terampil, profesional, dan siap menghadapi tantangan dunia industri melalui kurikulum yang terintegrasi dengan Dunia Usaha dan Dunia Industri (DUDI).
                </p>
                
                <div class="flex flex-wrap justify-center md:justify-start gap-8 md:gap-12 border-t border-blue-100 pt-8">
                    <div class="text-center md:text-left">
                        <h4 class="text-3xl font-extrabold text-blue-600">B</h4>
                        <p class="text-[10px] md:text-xs text-gray-500 mt-2 font-bold uppercase tracking-wide">Akreditasi</p>
                    </div>
                    <div class="text-center md:text-left">
                        <h4 class="text-3xl font-extrabold text-blue-600">50+</h4>
                        <p class="text-[10px] md:text-xs text-gray-500 mt-2 font-bold uppercase tracking-wide">Guru Ahli</p>
                    </div>
                    <div class="text-center md:text-left">
                        <h4 class="text-3xl font-extrabold text-blue-600">5</h4>
                        <p class="text-[10px] md:text-xs text-gray-500 mt-2 font-bold uppercase tracking-wide">Jurusan</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="jurusan" class="px-6 md:px-12 py-16 md:py-24 bg-blue-50/50">
        <div class="text-center mb-12 md:mb-16 max-w-2xl mx-auto">
            <h3 class="text-blue-600 font-bold text-sm tracking-widest uppercase mb-2">Program Keahlian</h3>
            <h2 class="text-3xl md:text-4xl font-extrabold text-blue-950">Pilihan Jurusan di SMK N 1 BRN</h2>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
            
            <div class="bg-white rounded-2xl p-6 hover-lift border border-blue-100 flex flex-col justify-between group">
                <div>
                    <div class="w-16 h-16 bg-blue-50 rounded-xl mb-6 flex items-center justify-center text-blue-600 overflow-hidden shadow-sm mx-auto md:mx-0">
                        <img src="https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="TP" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                    </div>
                    <h3 class="font-bold text-lg mb-3 text-blue-950 leading-tight text-center md:text-left">Teknik Pengelasan (TP)</h3>
                    <p class="text-sm text-gray-500 mb-6 text-center md:text-left">Mempelajari teknik penyambungan logam, fabrikasi, dan pengelasan standar industri.</p>
                </div>
                <button class="w-full bg-blue-50 text-blue-700 py-3 rounded-xl text-sm font-bold hover:bg-blue-100 transition-colors">Detail</button>
            </div>

            <div class="bg-white rounded-2xl p-6 hover-lift border border-blue-100 flex flex-col justify-between group">
                <div>
                    <div class="w-16 h-16 bg-blue-50 rounded-xl mb-6 flex items-center justify-center text-blue-600 overflow-hidden shadow-sm mx-auto md:mx-0">
                        <img src="https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="TKR" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                    </div>
                    <h3 class="font-bold text-lg mb-3 text-blue-950 leading-tight text-center md:text-left">Teknik Kendaraan Ringan (TKR)</h3>
                    <p class="text-sm text-gray-500 mb-6 text-center md:text-left">Fokus pada perawatan, perbaikan mesin mobil, dan kelistrikan otomotif.</p>
                </div>
                <button class="w-full bg-blue-50 text-blue-700 py-3 rounded-xl text-sm font-bold hover:bg-blue-100 transition-colors">Detail</button>
            </div>

            <div class="bg-white rounded-2xl p-6 hover-lift border border-blue-100 flex flex-col justify-between group">
                <div>
                    <div class="w-16 h-16 bg-blue-50 rounded-xl mb-6 flex items-center justify-center text-blue-600 overflow-hidden shadow-sm mx-auto md:mx-0">
                        <img src="https://images.unsplash.com/photo-1558981403-c5f9899a28bc?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="TSM" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                    </div>
                    <h3 class="font-bold text-lg mb-3 text-blue-950 leading-tight text-center md:text-left">Teknik Sepeda Motor (TSM)</h3>
                    <p class="text-sm text-gray-500 mb-6 text-center md:text-left">Mempelajari perawatan berkala, perbaikan mesin, sasis, dan kelistrikan motor.</p>
                </div>
                <button class="w-full bg-blue-50 text-blue-700 py-3 rounded-xl text-sm font-bold hover:bg-blue-100 transition-colors">Detail</button>
            </div>

            <div class="bg-white rounded-2xl p-6 hover-lift border border-blue-100 flex flex-col justify-between group">
                <div>
                    <div class="w-16 h-16 bg-blue-50 rounded-xl mb-6 flex items-center justify-center text-blue-600 overflow-hidden shadow-sm mx-auto md:mx-0">
                        <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="TKJ" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                    </div>
                    <h3 class="font-bold text-lg mb-3 text-blue-950 leading-tight text-center md:text-left">Teknik Komputer & Jaringan (TKJ)</h3>
                    <p class="text-sm text-gray-500 mb-6 text-center md:text-left">Keahlian perakitan PC, OS, LAN, dan manajemen server.</p>
                </div>
                <button class="w-full bg-blue-50 text-blue-700 py-3 rounded-xl text-sm font-bold hover:bg-blue-100 transition-colors">Detail</button>
            </div>

            <div class="bg-white rounded-2xl p-6 hover-lift border border-blue-100 flex flex-col justify-between group">
                <div>
                    <div class="w-16 h-16 bg-blue-50 rounded-xl mb-6 flex items-center justify-center text-blue-600 overflow-hidden shadow-sm mx-auto md:mx-0">
                        <img src="https://images.unsplash.com/photo-1544197150-b99a580bb7a8?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="TJAT" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                    </div>
                    <h3 class="font-bold text-lg mb-3 text-blue-950 leading-tight text-center md:text-left">Jaringan Akses & Telkom (TJAT)</h3>
                    <p class="text-sm text-gray-500 mb-6 text-center md:text-left">Spesialisasi jaringan fiber optik dan sistem telekomunikasi.</p>
                </div>
                <button class="w-full bg-blue-50 text-blue-700 py-3 rounded-xl text-sm font-bold hover:bg-blue-100 transition-colors">Detail</button>
            </div>

        </div>
    </section>

    <section id="fasilitas" class="px-6 md:px-12 py-16 md:py-24 bg-white border-t border-blue-50">
        <div class="mb-12 md:mb-16 text-center">
            <h3 class="text-blue-600 font-bold text-sm tracking-widest uppercase mb-2">Penunjang Pembelajaran</h3>
            <h2 class="text-3xl md:text-4xl font-extrabold text-blue-950">Fasilitas Unggulan</h2>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            <div class="bg-blue-50/50 p-4 rounded-2xl border border-blue-100 text-center hover-lift group">
                <div class="h-40 bg-white rounded-xl mb-4 flex items-center justify-center text-xs text-blue-400 shadow-sm overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Lab Komputer" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                <span class="font-bold text-sm text-blue-900">Lab Komputer</span>
            </div>
            <div class="bg-blue-50/50 p-4 rounded-2xl border border-blue-100 text-center hover-lift group">
                <div class="h-40 bg-white rounded-xl mb-4 flex items-center justify-center text-xs text-blue-400 shadow-sm overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Bengkel Otomotif" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                <span class="font-bold text-sm text-blue-900">Bengkel Otomotif</span>
            </div>
            <div class="bg-blue-50/50 p-4 rounded-2xl border border-blue-100 text-center hover-lift group">
                <div class="h-40 bg-white rounded-xl mb-4 flex items-center justify-center text-xs text-blue-400 shadow-sm overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Bengkel Las" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                <span class="font-bold text-sm text-blue-900">Bengkel Las</span>
            </div>
            <div class="bg-blue-50/50 p-4 rounded-2xl border border-blue-100 text-center hover-lift group">
                <div class="h-40 bg-white rounded-xl mb-4 flex items-center justify-center text-xs text-blue-400 shadow-sm overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1544197150-b99a580bb7a8?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Lab Telekomunikasi" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                <span class="font-bold text-sm text-blue-900">Lab Telekomunikasi</span>
            </div>
        </div>
    </section>

    <section id="alamat" class="px-6 md:px-12 py-16 md:py-24 bg-blue-50">
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden flex flex-col md:flex-row border border-blue-100">
            
            <div class="w-full md:w-1/3 p-8 md:p-12 flex flex-col justify-center bg-blue-900 text-white">
                <h3 class="text-2xl font-extrabold mb-8 text-center md:text-left">Kunjungi Kami</h3>
                
                <div class="mb-6 text-center md:text-left">
                    <h4 class="font-bold text-blue-300 text-sm tracking-wider mb-2">Alamat Lengkap</h4>
                    <p class="text-sm text-blue-50 leading-relaxed">Jl. Pandawa, RT 01 / RW 03<br>Desa Wates, Kecamatan Bumi Ratu Nuban, Kabupaten Lampung Tengah, Provinsi Lampung, Kode Pos 34161.</p>
                </div>
                <div class="mb-6 text-center md:text-left">
                    <h4 class="font-bold text-blue-300 text-sm tracking-wider mb-2">Kontak</h4>
                    <p class="text-sm text-blue-50">0812-7313-0793<br>smkn1brn@gmail.com</p>
                </div>
                <div class="text-center md:text-left">
                    <h4 class="font-bold text-blue-300 text-sm tracking-wider mb-2">Jam Operasional</h4>
                    <p class="text-sm text-blue-50">Senin - Jumat: 07.00 - 15.00 WIB</p>
                </div>
            </div>
            
            <div class="w-full md:w-2/3 h-[300px] md:h-auto min-h-[300px]">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15895.123!2d105.123!3d-5.123!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2z!5e0!3m2!1sid!2sid!4v1610000000000!5m2!1sid!2sid" 
                    width="100%" 
                    height="100%" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
        </div>
    </section>

    <footer class="px-6 md:px-12 py-8 flex flex-col-reverse md:flex-row justify-between items-center text-center md:text-left text-sm bg-blue-950 text-blue-200 gap-4">
        <div>
            <span class="text-white font-semibold">© 2026 SMK N 1 BRN.</span> Hak Cipta Dilindungi.
        </div>
        <div class="flex gap-4 md:gap-6 tracking-wider text-xs font-semibold">
            <a href="https://www.facebook.com/share/18eN2Jwac1/" class="hover:text-white transition-colors">Facebook</a>
            <a href="https://www.instagram.com/smknegeri1_bumiratunuban/" class="hover:text-white transition-colors">Instagram</a>
            <a href="https://www.youtube.com/@smkn1bumiratunubanlampung437" class="hover:text-white transition-colors">YouTube</a>
        </div>
    </footer>

    <script>
        // Mengambil elemen tombol menu dan container menu mobile dari DOM
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');

        // Menambahkan event listener pada tombol hamburger agar memunculkan/menyembunyikan menu
        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden'); // Menambah/menghapus class hidden (tailwind)
            menu.classList.toggle('flex');   // Menambah/menghapus class flex (tailwind) untuk merapikan layout menu
        });

        // Tutup menu otomatis jika salah satu link diklik (khusus mode HP)
        const menuLinks = menu.querySelectorAll('a');
        menuLinks.forEach(link => {
            link.addEventListener('click', () => {
                // Mengembalikan class ke mode awal (tersembunyi) setiap kali navigasi diklik
                menu.classList.add('hidden');
                menu.classList.remove('flex');
            });
        });
    </script>
</body>
</html>