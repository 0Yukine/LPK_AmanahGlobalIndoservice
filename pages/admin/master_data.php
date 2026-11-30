<?php
// pages/admin/master_data.php
session_start();
require '../../config/middleware.php';
require '../../config/koneksi.php';

// Proses Tambah / Hapus Data Master (Sederhana dalam satu file)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    
    if ($action == 'add_country') {
        $name = $_POST['name'];
        $code = $_POST['code'];
        $stmt = $conn->prepare("INSERT INTO countries (name, code) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $code);
        $stmt->execute();
    } elseif ($action == 'add_workplace') {
        // Disamakan dengan database: hanya menyimpan 'name'
        $name = $_POST['name'];
        $stmt = $conn->prepare("INSERT INTO workplaces (name) VALUES (?)");
        $stmt->bind_param("s", $name);
        $stmt->execute();
    } elseif ($action == 'add_sponsor') {
        $name = $_POST['name'];
        $company = $_POST['company'];
        $phone = $_POST['phone'];
        $stmt = $conn->prepare("INSERT INTO sponsors (name, company, phone) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $company, $phone);
        $stmt->execute();
    }
    header("Location: master_data.php?status=success");
    exit();
}

// Ambil Data Master dari Database
$countries = $conn->query("SELECT * FROM countries");
$workplaces = $conn->query("SELECT * FROM workplaces");
$sponsors = $conn->query("SELECT * FROM sponsors");

$page_title = "Master Data - LPK Kapibara";
$page_header = "Kelola Master Data (Negara, Tempat Kerja, Sponsor)";
$active_menu = "master_data";

include '../../components/header.php';
?>

<!-- APP SHELL UTAMA (Menggabungkan mobileSidebar dan activeTab dalam x-data) -->
<div x-data="{ mobileSidebar: false, activeTab: 'negara' }" class="flex h-screen w-full overflow-hidden bg-gray-50">
    
    <!-- SIDEBAR ADMIN -->
    <?php include '../../components/sidebar_admin.php'; ?>

    <!-- KONTEN KANAN -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        
        <!-- NAVBAR ADMIN -->
        <?php include '../../components/navbar.php'; ?>

        <!-- AREA UTAMA DENGAN SCROLL -->
        <main class="flex-1 overflow-y-auto scroll-smooth">
            <div class="w-full max-w-6xl mx-auto px-3 py-4 sm:px-6 md:px-8 md:py-6 pb-16">
                
                <!-- Tab Navigasi Master -->
                <div class="flex flex-wrap gap-2 border-b border-gray-200 pb-3 mb-5">
                    <button @click="activeTab = 'negara'" :class="activeTab === 'negara' ? 'bg-blue-600 text-white shadow' : 'bg-white text-gray-600 hover:bg-gray-100'" class="px-4 py-2.5 rounded-xl font-semibold text-xs sm:text-sm transition">Tujuan Negara</button>
                    <button @click="activeTab = 'workplace'" :class="activeTab === 'workplace' ? 'bg-blue-600 text-white shadow' : 'bg-white text-gray-600 hover:bg-gray-100'" class="px-4 py-2.5 rounded-xl font-semibold text-xs sm:text-sm transition">Tempat Kerja / Pabrik</button>
                    <button @click="activeTab = 'sponsor'" :class="activeTab === 'sponsor' ? 'bg-blue-600 text-white shadow' : 'bg-white text-gray-600 hover:bg-gray-100'" class="px-4 py-2.5 rounded-xl font-semibold text-xs sm:text-sm transition">Sponsor / Agen</button>
                </div>

                <!-- 1. TAB NEGARA -->
                <div x-show="activeTab === 'negara'" class="space-y-6">
                    <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100">
                        <h3 class="text-base font-bold text-gray-800 mb-4">Tambah Negara Tujuan Baru</h3>
                        <form action="master_data.php" method="POST" class="flex flex-col gap-3 sm:flex-row sm:items-center">
                            <input type="hidden" name="action" value="add_country">
                            <input type="text" name="name" placeholder="Nama Negara (Contoh: Taiwan)" class="w-full flex-1 px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-blue-500" required>
                            <input type="text" name="code" placeholder="Kode (Contoh: TWN)" class="w-full sm:w-32 px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-blue-500" required>
                            <button type="submit" class="bg-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-blue-700 transition">Simpan</button>
                        </form>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100 overflow-x-auto">
                        <table class="min-w-[520px] w-full text-left text-sm">
                            <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                                <tr><th class="p-4">ID</th><th class="p-4">Nama Negara</th><th class="p-4">Kode</th></tr>
                            </thead>
                            <tbody class="divide-y">
                                <?php while($row = $countries->fetch_assoc()): ?>
                                <tr><td class="p-4"><?= $row['id'] ?></td><td class="p-4 font-bold"><?= $row['name'] ?></td><td class="p-4 text-blue-600 font-semibold"><?= $row['code'] ?></td></tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- 2. TAB TEMPAT KERJA -->
                <div x-show="activeTab === 'workplace'" class="space-y-6" style="display: none;" x-transition>
                    <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100">
                        <h3 class="text-base font-bold text-gray-800 mb-4">Tambah Tempat Kerja / Pabrik Baru</h3>
                        <form action="master_data.php" method="POST" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-2">
                            <input type="hidden" name="action" value="add_workplace">
                            <input type="text" name="name" placeholder="Nama Perusahaan / Pabrik / Posisi" class="px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-blue-500" required>
                            <button type="submit" class="bg-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-blue-700 transition">Simpan Tempat Kerja</button>
                        </form>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100 overflow-x-auto">
                        <table class="min-w-[620px] w-full text-left text-sm">
                            <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                                <tr><th class="p-4 w-20">ID</th><th class="p-4">Tempat Kerja / Pabrik</th></tr>
                            </thead>
                            <tbody class="divide-y">
                                <tr class="bg-amber-50/50">
                                    <td class="p-4 font-bold text-amber-600">00</td>
                                    <td class="p-4 font-bold text-amber-700">Belum Ada Penempatan (00)</td>
                                </tr>
                                <?php while($row = $workplaces->fetch_assoc()): ?>
                                <tr>
                                    <td class="p-4"><?= $row['id'] ?></td>
                                    <td class="p-4 font-bold"><?= $row['name'] ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- 3. TAB SPONSOR -->
                <div x-show="activeTab === 'sponsor'" class="space-y-6" style="display: none;" x-transition>
                    <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100">
                        <h3 class="text-base font-bold text-gray-800 mb-4">Tambah Sponsor / Agen Baru</h3>
                        <form action="master_data.php" method="POST" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                            <input type="hidden" name="action" value="add_sponsor">
                            <input type="text" name="name" placeholder="Nama Agen/Sponsor" class="px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-blue-500" required>
                            <input type="text" name="company" placeholder="Nama PT / Perusahaan" class="px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-blue-500">
                            <input type="text" name="phone" placeholder="No Telepon" class="px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-blue-500">
                            <button type="submit" class="bg-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-blue-700 transition">Simpan Sponsor</button>
                        </form>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100 overflow-x-auto">
                        <table class="min-w-[680px] w-full text-left text-sm">
                            <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                                <tr><th class="p-4">ID</th><th class="p-4">Nama Sponsor</th><th class="p-4">Perusahaan</th><th class="p-4">Telepon</th></tr>
                            </thead>
                            <tbody class="divide-y">
                                <tr class="bg-amber-50/50">
                                    <td class="p-4 font-bold text-amber-600">00</td>
                                    <td class="p-4 font-bold text-amber-700">Tanpa Sponsor / Mandiri (00)</td>
                                    <td class="p-4 text-gray-400">-</td>
                                    <td class="p-4 text-gray-400">-</td>
                                
                                </tr>
                                <?php while($row = $sponsors->fetch_assoc()): ?>
                                <tr><td class="p-4"><?= $row['id'] ?></td><td class="p-4 font-bold"><?= $row['name'] ?></td><td class="p-4"><?= $row['company'] ?></td><td class="p-4"><?= $row['phone'] ?></td></tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>
</body>
</html>