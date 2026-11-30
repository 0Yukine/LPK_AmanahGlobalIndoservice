<?php
// pages/admin/add_admin.php
session_start();
require '../../config/middleware.php';
require '../../config/koneksi.php';

// Proteksi Halaman: Tendang jika bukan Superadmin
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    header("Location: dashboard.php?error=restricted_access");
    exit();
}

$page_title = "Tambah Admin - LPK Kapibara";
$page_header = "Buat Akun Admin / Staf Baru";
$active_menu = "add_admin";

include '../../components/header.php';
?>

<!-- APP SHELL UTAMA -->
<div x-data="{ mobileSidebar: false }" class="flex h-screen w-full overflow-hidden bg-gray-50">
    
    <!-- SIDEBAR ADMIN -->
    <?php include '../../components/sidebar_admin.php'; ?>

    <!-- KONTEN KANAN -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        
        <!-- NAVBAR ADMIN -->
        <?php include '../../components/navbar.php'; ?>

        <!-- AREA UTAMA DENGAN SCROLL -->
        <main class="flex-1 overflow-y-auto scroll-smooth">
            <div class="w-full max-w-3xl mx-auto px-3 py-4 sm:px-6 md:px-8 md:py-8 pb-20">

                <!-- Alert Notifikasi -->
                <?php if(isset($_GET['status'])): ?>
                    <?php if($_GET['status'] == 'success'): ?>
                        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-6 flex items-center shadow-sm text-sm font-medium">
                            <i class="fa-solid fa-circle-check mr-2"></i> Akun Admin berhasil dibuat dan sudah bisa digunakan untuk login!
                        </div>
                    <?php elseif($_GET['status'] == 'error_password'): ?>
                        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl mb-6 flex items-center shadow-sm text-sm font-medium">
                            <i class="fa-solid fa-circle-xmark mr-2"></i> Gagal! Konfirmasi password tidak cocok.
                        </div>
                    <?php elseif($_GET['status'] == 'error_duplicate'): ?>
                        <div class="bg-amber-50 border border-amber-200 text-amber-700 px-4 py-3 rounded-xl mb-6 flex items-center shadow-sm text-sm font-medium">
                            <i class="fa-solid fa-triangle-exclamation mr-2"></i> Gagal! Username atau Email tersebut sudah terdaftar di sistem.
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 sm:p-8">
                    <h2 class="text-base sm:text-lg font-bold text-gray-800 mb-2 flex items-center">
                        <i class="fa-solid fa-user-shield text-purple-600 mr-2"></i> Formulir Pendaftaran Admin
                    </h2>
                    <p class="text-xs text-gray-500 mb-6">Akun yang dibuat di sini akan memiliki hak akses sebagai <strong>Admin</strong> (Hanya bisa menambah dan mengedit data peserta, tidak bisa melihat detail keuangan).</p>

                    <form action="../../actions/save_admin.php" method="POST" class="space-y-5">
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5 uppercase tracking-wide text-[11px]">Username</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400"><i class="fa-solid fa-user"></i></div>
                                <input type="text" name="username" placeholder="contoh: admin_budi" class="w-full pl-9 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500 transition" required>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5 uppercase tracking-wide text-[11px]">Email</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400"><i class="fa-solid fa-envelope"></i></div>
                                <input type="email" name="email" placeholder="contoh: budi@lpk.com" class="w-full pl-9 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500 transition" required>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1.5 uppercase tracking-wide text-[11px]">Password</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400"><i class="fa-solid fa-lock"></i></div>
                                    <input type="password" name="password" placeholder="Minimal 6 karakter" class="w-full pl-9 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500 transition" required minlength="6">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1.5 uppercase tracking-wide text-[11px]">Konfirmasi Password</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400"><i class="fa-solid fa-check-double"></i></div>
                                    <input type="password" name="password_confirm" placeholder="Ulangi password" class="w-full pl-9 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500 transition" required minlength="6">
                                </div>
                            </div>
                        </div>

                        <div class="pt-4 mt-2 border-t border-gray-100 flex justify-end">
                            <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-bold px-6 py-2.5 rounded-xl shadow-md shadow-purple-500/30 transition flex items-center space-x-2 text-sm w-full sm:w-auto justify-center">
                                <i class="fa-solid fa-user-check"></i>
                                <span>Buat Akun Admin</span>
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </main>
    </div>
</div>
</body>
</html>