<!-- Overlay Layar Gelap untuk Mobile -->
<div x-show="mobileSidebar" x-transition.opacity class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-sm md:hidden" @click="mobileSidebar = false" style="display: none;"></div>

<!-- Sidebar Utama -->
<aside class="fixed inset-y-0 left-0 z-50 flex h-full w-72 flex-col bg-slate-900 text-slate-300 shadow-2xl transition-transform duration-300 ease-in-out md:static md:w-64 md:translate-x-0" :class="mobileSidebar ? 'translate-x-0' : '-translate-x-full'">

    <!-- Area Logo -->
    <div class="flex items-center justify-between px-6 py-5 border-b border-slate-800/60 shrink-0">
        <div class="flex items-center gap-3">
            <div class="bg-gradient-to-br from-blue-500 to-blue-700 text-white p-2 rounded-lg shadow-lg">
                <i class="fa-solid fa-graduation-cap text-lg"></i>
            </div>
            <span class="text-white font-extrabold text-lg tracking-tight">Amanah Global Indoservice</span>
        </div>
        <button class="md:hidden text-slate-400 hover:text-white transition" @click="mobileSidebar = false">
            <i class="fa-solid fa-xmark text-xl"></i>
        </button>
    </div>

    <!-- Area Menu Navigasi -->
    <div class="flex-1 overflow-y-auto px-4 py-6 space-y-8 scrollbar-hide">

        <!-- Section Menu Utama -->
        <div>
            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-3 px-2">Menu Utama</p>
            <div class="space-y-1.5">
                <a href="dashboard.php" class="<?= (isset($active_menu) && $active_menu == 'dashboard') ? 'bg-blue-600 text-white shadow-md shadow-blue-900/20' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' ?> flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all font-semibold text-sm">
                    <i class="fa-solid fa-chart-pie w-5 text-center"></i>
                    <span>Dashboard</span>
                </a>
            </div>
        </div>

        <!-- Section Manajemen Peserta -->
        <div>
            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-3 px-2">Manajemen Peserta</p>
            <div class="space-y-1.5">
                <a href="participants.php" class="<?= (isset($active_menu) && $active_menu == 'peserta') ? 'bg-blue-600 text-white shadow-md shadow-blue-900/20' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' ?> flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all font-semibold text-sm">
                    <i class="fa-solid fa-users w-5 text-center"></i>
                    <span>Data Peserta</span>
                </a>
                <a href="add_participant.php" class="<?= (isset($active_menu) && $active_menu == 'tambah_peserta') ? 'bg-blue-600 text-white shadow-md shadow-blue-900/20' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' ?> flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all font-semibold text-sm">
                    <i class="fa-solid fa-user-plus w-5 text-center"></i>
                    <span>Tambah Peserta</span>
                </a>

                <!-- MENU MASTER DATA HANYA UNTUK SUPERADMIN -->
                <?php if (isset($_SESSION['role_id']) && $_SESSION['role_id'] == 1): ?>
                    <a href="master_data.php" class="<?= (isset($active_menu) && $active_menu == 'master_data') ? 'bg-blue-600 text-white shadow-md shadow-blue-900/20' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' ?> flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all font-semibold text-sm">
                        <i class="fa-solid fa-database w-5 text-center"></i>
                        <span>Master Data</span>
                    </a>

                    <!-- MENU BUAT ADMIN & KELOLA AKUN -->
                    <div class="pt-4 mt-2 border-t border-slate-700/50 space-y-1.5">
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-2 px-2">Kontrol Akses</p>

                        <a href="add_admin.php" class="<?= (isset($active_menu) && $active_menu == 'add_admin') ? 'bg-purple-600 text-white shadow-md shadow-purple-900/20' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' ?> flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all font-semibold text-sm">
                            <i class="fa-solid fa-user-shield w-5 text-center text-purple-400"></i>
                            <span>Tambah Admin Baru</span>
                        </a>

                        <a href="manage_users.php" class="<?= (isset($active_menu) && $active_menu == 'manage_users') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-900/20' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' ?> flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all font-semibold text-sm">
                            <i class="fa-solid fa-users-gear w-5 text-center text-indigo-400"></i>
                            <span>Daftar Akun Sistem</span>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- MENU KEUANGAN -->
        <div>
            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-3 px-2">Keuangan</p>
            <div class="space-y-1.5">
                
                <!-- Kas & Keuangan: BISA DIAKSES SEMUA ADMIN -->
                <a href="finances.php" class="<?= (isset($active_menu) && $active_menu == 'finances') ? 'bg-blue-600 text-white shadow-md shadow-blue-900/20' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' ?> flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all font-semibold text-sm">
                    <i class="fa-solid fa-wallet w-5 text-center"></i>
                    <span>Kas & Keuangan</span>
                </a>
                
                <!-- Riwayat Transaksi: BISA DIAKSES SEMUA ADMIN -->
                <a href="finance_history.php" class="<?= (isset($active_menu) && $active_menu == 'finance_history') ? 'bg-blue-600 text-white shadow-md shadow-blue-900/20' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' ?> flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all font-semibold text-sm">
                    <i class="fa-solid fa-clock-rotate-left w-5 text-center"></i>
                    <span>Riwayat Transaksi</span>
                </a>
                
                <!-- STATISTIK & BANK: HANYA MUNCUL UNTUK SUPERADMIN (ROLE 1) -->
                <?php if (isset($_SESSION['role_id']) && $_SESSION['role_id'] == 1): ?>
                <a href="finance_statistics.php" class="<?= (isset($active_menu) && $active_menu == 'finance_statistics') ? 'bg-blue-600 text-white shadow-md shadow-blue-900/20' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' ?> flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all font-semibold text-sm">
                    <i class="fa-solid fa-chart-line w-5 text-center"></i>
                    <span>Statistik & Bank</span>
                </a>
                <?php endif; ?>

            </div>
        </div>

    </div>

    <!-- Area Profil Bawah -->
    <div class="border-t border-slate-800/60 bg-slate-900/50 p-4 shrink-0">
        <div class="flex items-center justify-between bg-slate-800/40 p-2 rounded-xl border border-slate-700/50">
            <div class="flex items-center gap-3 truncate">
                <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white font-bold text-xs shrink-0 shadow-inner">
                    <?= isset($_SESSION['username']) ? strtoupper(substr($_SESSION['username'], 0, 2)) : 'AD' ?>
                </div>
                <div class="truncate">
                    <p class="text-xs font-bold text-slate-200 truncate"><?= $_SESSION['username'] ?? 'Administrator' ?></p>
                    <p class="text-[10px] text-slate-500 font-medium truncate">
                        <?= (isset($_SESSION['role_id']) && $_SESSION['role_id'] == 1) ? 'Super Admin' : 'Admin' ?>
                    </p>
                </div>
            </div>
            <a href="../../actions/logout.php" class="text-slate-500 hover:text-rose-400 hover:bg-rose-500/10 p-2 rounded-lg transition-colors shrink-0" title="Logout">
                <i class="fa-solid fa-power-off"></i>
            </a>
        </div>
    </div>
</aside>