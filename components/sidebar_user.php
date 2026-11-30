<?php
// components/sidebar_user.php
?>
<!-- Overlay Layar Gelap untuk Mobile -->
<div x-show="mobileSidebar" x-transition.opacity class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-sm md:hidden" @click="mobileSidebar = false" style="display: none;"></div>

<!-- Sidebar User -->
<aside class="fixed inset-y-0 left-0 z-50 flex h-full w-72 flex-col bg-slate-900 text-slate-300 shadow-2xl transition-transform duration-300 ease-in-out md:static md:w-64 md:translate-x-0" :class="mobileSidebar ? 'translate-x-0' : '-translate-x-full'">
    
    <!-- Area Logo -->
    <div class="flex items-center justify-between px-6 py-5 border-b border-slate-800/60 shrink-0">
        <div class="flex items-center gap-3">
            <div class="bg-gradient-to-br from-blue-500 to-blue-700 text-white p-2 rounded-lg shadow-lg">
                <i class="fa-solid fa-graduation-cap text-lg"></i>
            </div>
            <span class="text-white font-extrabold text-lg tracking-tight">PORTAL PESERTA</span>
        </div>
        <button class="md:hidden text-slate-400 hover:text-white transition" @click="mobileSidebar = false">
            <i class="fa-solid fa-xmark text-xl"></i>
        </button>
    </div>

    <!-- Area Menu Navigasi -->
    <div class="flex-1 overflow-y-auto px-4 py-6 space-y-8 scrollbar-hide">
        <div>
            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-3 px-2">Menu Utama</p>
            <div class="space-y-1.5">
                <a href="dashboard.php" class="<?= (isset($active_menu) && $active_menu == 'user_dashboard') ? 'bg-blue-600 text-white shadow-md shadow-blue-900/20' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' ?> flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all font-semibold text-sm">
                    <i class="fa-solid fa-chart-pie w-5 text-center"></i>
                    <span>Dashboard Saya</span>
                </a>
                <a href="my_finance.php" class="<?= (isset($active_menu) && $active_menu == 'my_finance') ? 'bg-blue-600 text-white shadow-md shadow-blue-900/20' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' ?> flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all font-semibold text-sm">
                    <i class="fa-solid fa-wallet w-5 text-center"></i>
                    <span>Keuangan Saya</span>
                </a>
                <!-- MENU BARU UNTUK PROFIL & UNGGAH BERKAS -->
                <a href="profile.php" class="<?= (isset($active_menu) && $active_menu == 'profile') ? 'bg-blue-600 text-white shadow-md shadow-blue-900/20' : 'text-slate-400 hover:bg-slate-800/50 hover:text-white' ?> flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all font-semibold text-sm">
                    <i class="fa-solid fa-user-pen w-5 text-center"></i>
                    <span>Profil & Dokumen</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Area Profil Bawah -->
    <div class="border-t border-slate-800/60 bg-slate-900/50 p-4 shrink-0">
        <div class="flex items-center justify-between bg-slate-800/40 p-2 rounded-xl border border-slate-700/50">
            <div class="flex items-center gap-3 truncate">
                <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white font-bold text-xs shrink-0 shadow-inner">
                    <?= isset($_SESSION['username']) ? strtoupper(substr($_SESSION['username'], 0, 2)) : 'US' ?>
                </div>
                <div class="truncate">
                    <p class="text-xs font-bold text-slate-200 truncate"><?= $_SESSION['username'] ?? 'Peserta' ?></p>
                    <p class="text-[10px] text-slate-500 font-medium truncate">Peserta LPK</p>
                </div>
            </div>
            <a href="../../actions/logout.php" class="text-slate-500 hover:text-rose-400 hover:bg-rose-500/10 p-2 rounded-lg transition-colors shrink-0" title="Logout">
                <i class="fa-solid fa-power-off"></i>
            </a>
        </div>
    </div>
</aside>