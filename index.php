<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - LPK Amanah Global Indoservice</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            padding: 0;
        }

        .hero-gradient {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
        }

        .glass-nav {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .card-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 antialiased overflow-x-hidden">

    <!-- APP WRAPPER: Mencegah elemen dekoratif melebar ke kanan (scroll horizontal) -->
    <div class="w-full max-w-full overflow-x-hidden relative">

        <!-- NAVBAR FIXED -->
        <nav x-data="{ mobileMenuOpen: false, scrolled: false }"
            @scroll.window="scrolled = (window.pageYOffset > 20) ? true : false"
            :class="{ 'glass-nav py-3': scrolled, 'bg-transparent py-5': !scrolled }"
            class="fixed top-0 left-0 w-full z-50 transition-all duration-300">
            <div class="flex justify-between items-center">
                <!-- Logo -->
                <div class="flex items-center gap-3 z-50 relative ml-4 sm:ml-6 lg:ml-8">
                    <div class="bg-gradient-to-br from-blue-500 to-blue-700 text-white p-2.5 rounded-xl shadow-lg">
                        <i class="fa-solid fa-graduation-cap text-xl"></i>
                    </div>
                    <span :class="scrolled ? 'text-gray-900' : 'text-white'" class="font-extrabold text-xl sm:text-2xl tracking-tight transition-colors duration-300">LPK Amanah Global Indoservice</span>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8 mr-4 sm:mr-6 lg:mr-8">
                    <a href="#home" :class="scrolled ? 'text-gray-600 hover:text-blue-600' : 'text-gray-200 hover:text-white'" class="font-semibold text-sm transition">Beranda</a>
                    <a href="#profil" :class="scrolled ? 'text-gray-600 hover:text-blue-600' : 'text-gray-200 hover:text-white'" class="font-semibold text-sm transition">Profil</a>
                    <a href="#pelatihan" :class="scrolled ? 'text-gray-600 hover:text-blue-600' : 'text-gray-200 hover:text-white'" class="font-semibold text-sm transition">Program</a>
                    <a href="#kontak" :class="scrolled ? 'text-gray-600 hover:text-blue-600' : 'text-gray-200 hover:text-white'" class="font-semibold text-sm transition">Kontak</a>

                    <a href="login.php" class="bg-gradient-to-r from-orange-400 to-orange-500 hover:from-orange-500 hover:to-orange-600 text-white px-7 py-2.5 rounded-full font-bold text-sm transition-all transform hover:scale-105 shadow-lg shadow-orange-500/30">
                        Login Sistem
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center z-50 relative mr-4 sm:mr-6">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" :class="(scrolled || mobileMenuOpen) ? 'text-gray-900' : 'text-white'" class="focus:outline-none p-2">
                        <i class="fa-solid text-2xl transition-all" :class="mobileMenuOpen ? 'fa-xmark' : 'fa-bars'"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu Overlay (Perbaikan: fixed dan z-40) -->
            <div x-show="mobileMenuOpen"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 -translate-y-10"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-10"
                class="md:hidden fixed top-0 left-0 w-full h-screen bg-white/95 backdrop-blur-md pt-24 px-6 z-40">
                <div class="flex flex-col space-y-4 text-center">
                    <a @click="mobileMenuOpen = false" href="#home" class="text-xl font-bold text-gray-800 py-3 border-b border-gray-100">Beranda</a>
                    <a @click="mobileMenuOpen = false" href="#profil" class="text-xl font-bold text-gray-800 py-3 border-b border-gray-100">Profil</a>
                    <a @click="mobileMenuOpen = false" href="#pelatihan" class="text-xl font-bold text-gray-800 py-3 border-b border-gray-100">Program Pelatihan</a>
                    <a @click="mobileMenuOpen = false" href="#kontak" class="text-xl font-bold text-gray-800 py-3 border-b border-gray-100">Kontak</a>
                    <a href="login.php" class="mt-6 bg-gradient-to-r from-blue-600 to-blue-800 text-white px-6 py-4 rounded-2xl font-extrabold text-lg shadow-xl shadow-blue-500/30">
                        Masuk ke Sistem <i class="fa-solid fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </nav>

        <!-- HERO SECTION -->
        <section id="home" class="hero-gradient relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden min-h-[95vh] flex items-center">
            <!-- Abstract Shapes -->
            <div class="absolute top-0 right-0 w-[600px] h-[600px] rounded-full bg-blue-500/10 blur-[80px] -mr-40 -mt-20 pointer-events-none"></div>
            <div class="absolute bottom-0 left-0 w-[500px] h-[500px] rounded-full bg-orange-500/10 blur-[80px] -ml-40 -mb-20 pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
                <div class="text-center max-w-4xl mx-auto">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/20 text-white text-xs sm:text-sm font-semibold tracking-widest mb-8 backdrop-blur-md">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-orange-500"></span>
                        </span>
                        PROGRAM DIKLAT VOKASI RESMI
                    </div>
                    <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-extrabold text-white tracking-tight mb-6 leading-[1.1]">
                        Jembatan Menuju <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-400 via-yellow-300 to-orange-400 bg-300% animate-gradient">
                            Karir Global Anda
                        </span>
                    </h1>
                    <p class="text-lg md:text-xl text-blue-100/90 mb-10 leading-relaxed font-light max-w-2xl mx-auto px-4">
                        Lembaga Pelatihan Kerja Amanah Global Indoservice mempersiapkan Anda dengan bahasa, keterampilan, dan etos kerja untuk bersaing di industri internasional.
                    </p>
                    <div class="flex flex-col sm:flex-row justify-center items-center gap-4 px-4">
                        <a href="#pelatihan" class="w-full sm:w-auto bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white px-8 py-4 rounded-full font-bold text-lg transition-all transform hover:-translate-y-1 shadow-xl shadow-orange-500/25 flex items-center justify-center">
                            Jelajahi Program <i class="fa-solid fa-compass ml-2 text-xl"></i>
                        </a>
                        <a href="#kontak" class="w-full sm:w-auto bg-white/10 hover:bg-white/20 border border-white/20 text-white px-8 py-4 rounded-full font-bold text-lg backdrop-blur-md transition-all flex items-center justify-center">
                            Hubungi Kami
                        </a>
                    </div>
                </div>
            </div>

            <!-- Bottom Wave -->
            <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none z-20">
                <svg class="relative block w-full h-12 md:h-24 lg:h-32" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                    <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V120H0Z" fill="#f9fafb"></path>
                </svg>
            </div>
        </section>

        <!-- PROFIL SECTION -->
        <section id="profil" class="py-20 lg:py-32 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    <!-- Image Wrapper -->
                    <div class="relative order-2 lg:order-1 mt-10 lg:mt-0 px-4 sm:px-0">
                        <!-- Background accent -->
                        <div class="absolute -inset-4 bg-gradient-to-tr from-blue-200 to-orange-100 rounded-[2.5rem] transform -rotate-3 scale-105 opacity-70"></div>

                        <!-- Main Image -->
                        <img src="assets/img/kegiatan-lpk.jpeg" alt="Kegiatan LPK Kapibara" class="relative rounded-3xl shadow-2xl w-full object-cover h-[350px] sm:h-[450px] lg:h-[500px] border-4 border-white">

                        <!-- Floating Stats Card -->
                        <div class="absolute -bottom-6 -right-2 sm:-right-8 bg-white p-4 sm:p-6 rounded-2xl shadow-xl flex items-center gap-4 border border-gray-100 animate-bounce" style="animation-duration: 3s;">
                            <div class="bg-blue-50 text-blue-600 p-3 sm:p-4 rounded-xl">
                                <i class="fa-solid fa-medal text-2xl sm:text-3xl"></i>
                            </div>
                            <div>
                                <p class="text-2xl sm:text-3xl font-extrabold text-gray-900">Terbaik</p>
                                <p class="text-xs sm:text-sm text-gray-500 font-semibold uppercase tracking-wider">Tingkat Kelulusan</p>
                            </div>
                        </div>
                    </div>

                    <!-- Text Content -->
                    <div class="order-1 lg:order-2">
                        <h3 class="text-orange-500 font-extrabold tracking-widest uppercase text-sm mb-3 flex items-center gap-2">
                            <span class="w-8 h-1 bg-orange-500 rounded-full"></span> TENTANG KAMI
                        </h3>
                        <h2 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-gray-900 mb-6 leading-tight">Mencetak SDM <span class="text-blue-600">Unggul & Kompetitif</span></h2>
                        <p class="text-gray-600 mb-8 text-lg leading-relaxed">
                            Kami adalah lembaga resmi yang berfokus pada pendidikan vokasi dan penyaluran tenaga kerja terampil ke berbagai negara tujuan seperti Taiwan, Jepang, dan Korea dengan kurikulum berbasis industri.
                        </p>

                        <div class="space-y-6 mb-10">
                            <div class="flex items-start gap-4">
                                <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-xl">
                                    <i class="fa-solid fa-chalkboard-user"></i>
                                </div>
                                <div>
                                    <h4 class="text-lg font-bold text-gray-900">Instruktur Profesional</h4>
                                    <p class="text-gray-600 text-sm mt-1">Dibimbing langsung oleh praktisi berpengalaman & bersertifikat.</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center text-xl">
                                    <i class="fa-solid fa-building-flag"></i>
                                </div>
                                <div>
                                    <h4 class="text-lg font-bold text-gray-900">Fasilitas Standar Industri</h4>
                                    <p class="text-gray-600 text-sm mt-1">Lingkungan belajar yang disimulasikan mirip dengan tempat kerja asli.</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-green-100 text-green-600 flex items-center justify-center text-xl">
                                    <i class="fa-solid fa-handshake-angle"></i>
                                </div>
                                <div>
                                    <h4 class="text-lg font-bold text-gray-900">Jaminan Penempatan</h4>
                                    <p class="text-gray-600 text-sm mt-1">Bekerja sama dengan berbagai agen dan perusahaan di luar negeri.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- PROGRAM PELATIHAN -->
        <section id="pelatihan" class="py-20 lg:py-32 bg-white relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <h3 class="text-blue-600 font-extrabold tracking-widest uppercase text-sm mb-3 flex items-center justify-center gap-2">
                        <span class="w-8 h-1 bg-blue-600 rounded-full"></span> PROGRAM KAMI <span class="w-8 h-1 bg-blue-600 rounded-full"></span>
                    </h3>
                    <h2 class="text-3xl md:text-5xl font-extrabold text-gray-900 mb-6">Fokus Pada Keahlian Anda</h2>
                    <p class="text-gray-500 text-lg leading-relaxed">Pilih program yang sesuai dengan minat Anda. Kami merancang kurikulum yang memastikan Anda siap bekerja seketika setelah lulus.</p>
                </div>

                <!-- Grid Card -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 px-4 sm:px-0">

                    <!-- Card 1 -->
                    <div class="card-hover bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-xl group flex flex-col h-full">
                        <div class="h-60 overflow-hidden relative">
                            <div class="absolute inset-0 bg-blue-900/20 group-hover:bg-transparent transition duration-300 z-10"></div>
                            <img src="https://images.unsplash.com/photo-1543269865-cbf427effbad?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Pelatihan Bahasa" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            <div class="absolute top-4 right-4 z-20 bg-gradient-to-r from-orange-400 to-orange-500 text-white text-xs font-extrabold px-4 py-1.5 rounded-full shadow-lg">POPULER</div>
                        </div>
                        <div class="p-8 flex flex-col flex-grow">
                            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl mb-6 shadow-sm">
                                <i class="fa-solid fa-language"></i>
                            </div>
                            <h4 class="text-2xl font-bold text-gray-900 mb-3">Bahasa Asing</h4>
                            <p class="text-gray-600 text-sm leading-relaxed mb-8 flex-grow">
                                Penguasaan bahasa Jepang & Mandarin secara intensif. Fokus pada kosakata industri dan persiapan ujian sertifikasi bahasa resmi (JLPT/TOCFL).
                            </p>
                            <a href="#kontak" class="block w-full text-center bg-gray-50 hover:bg-blue-600 hover:text-white border border-gray-200 text-blue-600 font-bold py-3.5 rounded-xl transition-all">Info Pendaftaran</a>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="card-hover bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-xl group flex flex-col h-full">
                        <div class="h-60 overflow-hidden relative">
                            <div class="absolute inset-0 bg-blue-900/20 group-hover:bg-transparent transition duration-300 z-10"></div>
                            <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Pelatihan Manufaktur" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        </div>
                        <div class="p-8 flex flex-col flex-grow">
                            <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-xl flex items-center justify-center text-xl mb-6 shadow-sm">
                                <i class="fa-solid fa-gears"></i>
                            </div>
                            <h4 class="text-2xl font-bold text-gray-900 mb-3">Manufaktur & Industri</h4>
                            <p class="text-gray-600 text-sm leading-relaxed mb-8 flex-grow">
                                Pelatihan teknis pengoperasian mesin, perakitan, dan standar Keselamatan Kerja (K3) internasional untuk kebutuhan pabrik modern.
                            </p>
                            <a href="#kontak" class="block w-full text-center bg-gray-50 hover:bg-blue-600 hover:text-white border border-gray-200 text-blue-600 font-bold py-3.5 rounded-xl transition-all">Info Pendaftaran</a>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="card-hover bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-xl group flex flex-col h-full">
                        <div class="h-60 overflow-hidden relative">
                            <div class="absolute inset-0 bg-blue-900/20 group-hover:bg-transparent transition duration-300 z-10"></div>
                            <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Pelatihan Caregiver" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        </div>
                        <div class="p-8 flex flex-col flex-grow">
                            <div class="w-12 h-12 bg-green-50 text-green-600 rounded-xl flex items-center justify-center text-xl mb-6 shadow-sm">
                                <i class="fa-solid fa-user-nurse"></i>
                            </div>
                            <h4 class="text-2xl font-bold text-gray-900 mb-3">Caregiver (Perawat)</h4>
                            <p class="text-gray-600 text-sm leading-relaxed mb-8 flex-grow">
                                Pendidikan etika, kesabaran, dan penanganan medis dasar untuk perawat lansia di panti jompo berstandar Jepang dan Taiwan.
                            </p>
                            <a href="#kontak" class="block w-full text-center bg-gray-50 hover:bg-blue-600 hover:text-white border border-gray-200 text-blue-600 font-bold py-3.5 rounded-xl transition-all">Info Pendaftaran</a>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- CALL TO ACTION -->
        <section class="py-20 relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-700 to-blue-900"></div>
            <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
            <!-- Decorative circles -->
            <div class="absolute top-1/2 left-0 transform -translate-y-1/2 -translate-x-1/2 w-64 h-64 border-[30px] border-white/10 rounded-full"></div>
            <div class="absolute top-1/2 right-0 transform -translate-y-1/2 translate-x-1/2 w-96 h-96 border-[40px] border-white/10 rounded-full"></div>

            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
                <h2 class="text-3xl md:text-5xl font-extrabold text-white mb-6">Wujudkan Impian Karir Anda Sekarang!</h2>
                <p class="text-blue-100 text-lg md:text-xl mb-10 max-w-2xl mx-auto">Bergabunglah dengan ratusan alumni yang telah sukses meniti karir di luar negeri. Pendaftaran gelombang terbaru segera ditutup.</p>
                <a href="login.php" class="inline-flex items-center justify-center bg-white text-blue-700 px-10 py-5 rounded-full font-extrabold text-lg hover:bg-gray-100 hover:scale-105 transition-all shadow-[0_0_40px_rgba(255,255,255,0.3)]">
                    Daftar & Masuk ke Sistem <i class="fa-solid fa-arrow-right ml-3"></i>
                </a>
            </div>
        </section>

        <!-- FOOTER -->
        <footer id="kontak" class="bg-gray-900 text-white pt-24 pb-12 border-t-[10px] border-orange-500">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 lg:gap-8 mb-16">

                    <!-- Col 1 -->
                    <div class="lg:pr-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="bg-blue-600 text-white p-2.5 rounded-xl">
                                <i class="fa-solid fa-graduation-cap text-2xl"></i>
                            </div>
                            <span class="font-extrabold text-2xl tracking-tight">KAPIBARA</span>
                        </div>
                        <p class="text-gray-400 text-sm leading-relaxed mb-8">
                            Membangun generasi muda yang tangguh, kompeten, dan siap bersaing di dunia industri internasional melalui pendidikan vokasi berkualitas.
                        </p>
                        <div class="flex space-x-4">
                            <a href="#" class="w-12 h-12 rounded-full bg-gray-800 flex items-center justify-center hover:bg-blue-600 hover:-translate-y-1 transition-all"><i class="fa-brands fa-facebook-f text-lg"></i></a>
                            <a href="#" class="w-12 h-12 rounded-full bg-gray-800 flex items-center justify-center hover:bg-blue-600 hover:-translate-y-1 transition-all"><i class="fa-brands fa-instagram text-lg"></i></a>
                            <a href="#" class="w-12 h-12 rounded-full bg-gray-800 flex items-center justify-center hover:bg-blue-600 hover:-translate-y-1 transition-all"><i class="fa-brands fa-youtube text-lg"></i></a>
                        </div>
                    </div>

                    <!-- Col 2 -->
                    <div>
                        <h4 class="text-lg font-bold mb-6 text-white">Tautan Cepat</h4>
                        <ul class="space-y-4">
                            <li><a href="#home" class="text-gray-400 hover:text-orange-400 transition flex items-center"><i class="fa-solid fa-chevron-right text-xs mr-3"></i> Beranda</a></li>
                            <li><a href="#profil" class="text-gray-400 hover:text-orange-400 transition flex items-center"><i class="fa-solid fa-chevron-right text-xs mr-3"></i> Profil LPK</a></li>
                            <li><a href="#pelatihan" class="text-gray-400 hover:text-orange-400 transition flex items-center"><i class="fa-solid fa-chevron-right text-xs mr-3"></i> Program Pelatihan</a></li>
                            <li><a href="login.php" class="text-gray-400 hover:text-orange-400 transition flex items-center"><i class="fa-solid fa-chevron-right text-xs mr-3"></i> Portal Siswa</a></li>
                        </ul>
                    </div>

                    <!-- Col 3 -->
                    <div>
                        <h4 class="text-lg font-bold mb-6 text-white">Program Studi</h4>
                        <ul class="space-y-4">
                            <li><a href="#" class="text-gray-400 hover:text-orange-400 transition flex items-center"><i class="fa-solid fa-chevron-right text-xs mr-3"></i> Bahasa Jepang</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-orange-400 transition flex items-center"><i class="fa-solid fa-chevron-right text-xs mr-3"></i> Bahasa Mandarin</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-orange-400 transition flex items-center"><i class="fa-solid fa-chevron-right text-xs mr-3"></i> Manufaktur / Pabrik</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-orange-400 transition flex items-center"><i class="fa-solid fa-chevron-right text-xs mr-3"></i> Caregiver / Lansia</a></li>
                        </ul>
                    </div>

                    <!-- Col 4 -->
                    <div>
                        <h4 class="text-lg font-bold mb-6 text-white">Hubungi Kami</h4>
                        <ul class="space-y-5">
                            <li class="flex items-start">
                                <div class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center mr-4 flex-shrink-0">
                                    <i class="fa-solid fa-location-dot text-blue-500"></i>
                                </div>
                                <span class="text-gray-400 text-sm mt-1">Jl. Pendidikan No. 123, Kota Semarang, Jawa Tengah, Indonesia</span>
                            </li>
                            <li class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center mr-4 flex-shrink-0">
                                    <i class="fa-solid fa-phone text-blue-500"></i>
                                </div>
                                <span class="text-gray-400 text-sm">+62 812-3456-7890</span>
                            </li>
                            <li class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center mr-4 flex-shrink-0">
                                    <i class="fa-solid fa-envelope text-blue-500"></i>
                                </div>
                                <span class="text-gray-400 text-sm">info@lpkkapibara.com</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Copyright -->
                <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                    <p class="text-gray-500 text-sm text-center md:text-left">
                        &copy; 2026 LPK Kapibara. All rights reserved.
                    </p>
                    <div class="flex flex-wrap justify-center gap-6 text-sm text-gray-500">
                        <a href="#" class="hover:text-white transition">Kebijakan Privasi</a>
                        <a href="#" class="hover:text-white transition">Syarat & Ketentuan</a>
                        <a href="#" class="hover:text-white transition">Bantuan</a>
                    </div>
                </div>
            </div>
        </footer>

    </div> 
    <!-- END APP WRAPPER -->

    <!-- Custom Tailwind Config for Animation -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    backgroundSize: {
                        '300%': '300%',
                    },
                    animation: {
                        gradient: 'animatedgradient 6s ease infinite alternate',
                    },
                    keyframes: {
                        animatedgradient: {
                            '0%': {
                                backgroundPosition: '0% 50%'
                            },
                            '50%': {
                                backgroundPosition: '100% 50%'
                            },
                            '100%': {
                                backgroundPosition: '0% 50%'
                            },
                        },
                    },
                }
            }
        }
    </script>
</body>

</html>