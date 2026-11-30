<?php
session_start();
require '../../config/middleware.php';
require '../../config/koneksi.php';

$total_user = $conn->query("SELECT COUNT(*) as t FROM users")->fetch_assoc()['t'];
$total_admin = $conn->query("SELECT COUNT(*) as t FROM users WHERE role_id IN (1, 2)")->fetch_assoc()['t'];
$total_peserta = $conn->query("SELECT COUNT(*) as t FROM participants")->fetch_assoc()['t'];

$pemasukan = $conn->query("SELECT SUM(amount) as t FROM finance_transactions WHERE type = 'income'")->fetch_assoc()['t'] ?? 0;
$pengeluaran = $conn->query("SELECT SUM(amount) as t FROM finance_transactions WHERE type = 'expense'")->fetch_assoc()['t'] ?? 0;
$saldo = $pemasukan - $pengeluaran;

$query_negara = "
    SELECT co.name as country_name, COUNT(p.id) as total_peserta 
    FROM countries co
    LEFT JOIN participants p ON co.id = p.destination_country_id
    GROUP BY co.id, co.name
";
$result_negara = $conn->query($query_negara);

$page_title = "Dashboard Admin - LPK Kapibara";
$page_header = "Selamat Datang, " . $_SESSION['username'];
$active_menu = "dashboard";

include '../../components/header.php';
?>

<div x-data="{ mobileSidebar: false }" class="flex h-screen w-full overflow-hidden bg-gray-50">
    
    <!-- SIDEBAR ADMIN -->
    <?php include '../../components/sidebar_admin.php'; ?>

    <!-- KONTEN KANAN -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        
        <!-- NAVBAR ADMIN -->
        <?php include '../../components/navbar.php'; ?>

        <!-- AREA UTAMA DENGAN SCROLL -->
        <main class="flex-1 overflow-y-auto scroll-smooth">
            <div class="w-full max-w-7xl mx-auto px-3 py-4 sm:px-6 lg:px-8 pb-16">
                
                <!-- KARTU STATISTIK -->
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3 mb-6">
                    <div class="bg-white rounded-xl shadow-sm p-4 sm:p-5 border-l-4 border-blue-500 flex items-center justify-between">
                        <div>
                            <h3 class="text-gray-400 text-[10px] sm:text-xs font-bold uppercase tracking-wider">Total User Akun</h3>
                            <p class="text-2xl sm:text-3xl font-extrabold text-gray-800 mt-1"><?= $total_user ?></p>
                        </div>
                        <div class="w-12 h-12 bg-blue-50 rounded-full flex items-center justify-center text-blue-500 text-xl">
                            <i class="fa-solid fa-users"></i>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-4 sm:p-5 border-l-4 border-purple-500 flex items-center justify-between">
                        <div>
                            <h3 class="text-gray-400 text-[10px] sm:text-xs font-bold uppercase tracking-wider">Total Admin</h3>
                            <p class="text-2xl sm:text-3xl font-extrabold text-gray-800 mt-1"><?= $total_admin ?></p>
                        </div>
                        <div class="w-12 h-12 bg-purple-50 rounded-full flex items-center justify-center text-purple-500 text-xl">
                            <i class="fa-solid fa-user-shield"></i>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-4 sm:p-5 border-l-4 border-green-500 flex items-center justify-between sm:col-span-2 xl:col-span-1">
                        <div>
                            <h3 class="text-gray-400 text-[10px] sm:text-xs font-bold uppercase tracking-wider">Total Peserta LPK</h3>
                            <p class="text-2xl sm:text-3xl font-extrabold text-gray-800 mt-1"><?= $total_peserta ?></p>
                        </div>
                        <div class="w-12 h-12 bg-green-50 rounded-full flex items-center justify-center text-green-500 text-xl">
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>
                    </div>
                </div>

                <!-- GRAFIK & KEUANGAN -->
                <!-- Jika yang login Superadmin (Role 1), grid akan dibagi 2 kolom. Jika Admin biasa, grid 1 kolom (penuh) -->
                <div class="grid grid-cols-1 gap-6 <?= (isset($_SESSION['role_id']) && $_SESSION['role_id'] == 1) ? 'lg:grid-cols-2' : '' ?>">
                    
                    <!-- Peserta Berdasarkan Negara -->
                    <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6">
                        <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
                            <i class="fa-solid fa-chart-bar text-blue-600 mr-2"></i> Peserta Berdasarkan Negara
                        </h2>
                        <div class="space-y-4">
                            <?php while($row = $result_negara->fetch_assoc()): 
                                $percent = $total_peserta > 0 ? ($row['total_peserta'] / max($total_peserta, 5)) * 100 : 0;
                            ?>
                            <div>
                                <div class="flex flex-col gap-1 mb-1 text-sm sm:flex-row sm:items-center sm:justify-between">
                                    <span class="font-medium text-gray-700"><?= $row['country_name'] ?></span>
                                    <span class="font-bold text-gray-800"><?= $row['total_peserta'] ?> Peserta</span>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-3">
                                    <div class="bg-blue-600 h-3 rounded-full transition-all duration-500" style="width: <?= max($percent, 5) ?>%"></div>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        </div>
                    </div>

                    <!-- Ringkasan Keuangan LPK (HANYA DITAMPILKAN UNTUK SUPERADMIN) -->
                    <?php if (isset($_SESSION['role_id']) && $_SESSION['role_id'] == 1): ?>
                    <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6">
                        <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
                            <i class="fa-solid fa-wallet text-emerald-600 mr-2"></i> Ringkasan Keuangan LPK
                        </h2>

                        <div class="space-y-4">
                            <div class="flex flex-col gap-2 p-4 bg-gray-50 rounded-lg sm:flex-row sm:items-center sm:justify-between">
                                <span class="text-gray-600 font-medium text-sm">Total Pemasukan</span>
                                <span class="text-emerald-600 font-bold text-lg">Rp <?= number_format($pemasukan, 0, ',', '.') ?></span>
                            </div>

                            <div class="flex flex-col gap-2 p-4 bg-gray-50 rounded-lg sm:flex-row sm:items-center sm:justify-between">
                                <span class="text-gray-600 font-medium text-sm">Total Pengeluaran</span>
                                <span class="text-rose-500 font-bold text-lg">Rp <?= number_format($pengeluaran, 0, ',', '.') ?></span>
                            </div>

                            <div class="flex flex-col gap-2 p-4 bg-blue-50 border border-blue-100 rounded-lg sm:flex-row sm:items-center sm:justify-between">
                                <span class="text-blue-900 font-bold">Saldo Akhir</span>
                                <span class="text-blue-700 font-black text-xl">Rp <?= number_format($saldo, 0, ',', '.') ?></span>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                </div>

            </div>
        </main>
    </div>
</div>
</body>
</html>