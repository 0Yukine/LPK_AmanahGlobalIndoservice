<?php
// pages/admin/participants.php
session_start();
require '../../config/middleware.php';
require '../../config/koneksi.php';

// Menangkap parameter pencarian dan filter
$search = $_GET['search'] ?? '';
$country_id = $_GET['country'] ?? '';

// Query dasar untuk mengambil data peserta beserta relasinya
$sql = "
    SELECT p.*, c.credential_code, co.name as country_name, s.name as sponsor_name 
    FROM participants p 
    LEFT JOIN credentials c ON p.credential_id = c.id
    LEFT JOIN countries co ON p.destination_country_id = co.id
    LEFT JOIN sponsors s ON p.sponsor_id = s.id
    WHERE 1=1
";

$params = [];
$types = "";

if (!empty($search)) {
    $sql .= " AND (p.full_name LIKE ? OR c.credential_code LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= "ss";
}

if (!empty($country_id)) {
    $sql .= " AND p.destination_country_id = ?";
    $params[] = $country_id;
    $types .= "i";
}

$sql .= " ORDER BY p.id DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$participants = $stmt->get_result();

// Ambil daftar negara untuk pilihan filter dropdown
$countries = $conn->query("SELECT * FROM countries");

$page_title = "Data Peserta - LPK Kapibara";
$page_header = "Manajemen Data Peserta";
$active_menu = "peserta";

include '../../components/header.php';
?>

<!-- APP SHELL UTAMA (Dilengkapi state modal hapus & mobile sidebar) -->
<div x-data="{ mobileSidebar: false, showDeleteModal: false, deleteUrl: '', confirmText: '' }" class="flex h-screen w-full overflow-hidden bg-gray-50">
    
    <!-- SIDEBAR ADMIN -->
    <?php include '../../components/sidebar_admin.php'; ?>

    <!-- KONTEN KANAN -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        
        <!-- NAVBAR ADMIN -->
        <?php include '../../components/navbar.php'; ?>

        <!-- AREA UTAMA DENGAN SCROLL -->
        <main class="flex-1 overflow-y-auto scroll-smooth">
            <div class="w-full max-w-7xl mx-auto px-3 py-4 sm:px-6 lg:px-8 pb-16">
                
                <!-- Notifikasi Berhasil Hapus -->
                <?php if(isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-5 flex items-center shadow-sm text-sm font-medium">
                        <i class="fa-solid fa-circle-check mr-2"></i> Data peserta berhasil dihapus secara permanen dari sistem.
                    </div>
                <?php endif; ?>

                <!-- KARTU KONTEN UTAMA -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6 mb-6">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
                        <div>
                            <h2 class="text-lg font-bold text-gray-800">Daftar Seluruh Peserta</h2>
                            <p class="text-xs sm:text-sm text-gray-500 mt-0.5">Kelola data biodata, kredensial, dan status peserta LPK.</p>
                        </div>
                        <a href="add_participant.php" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-4 py-2.5 rounded-xl text-xs sm:text-sm shadow transition flex items-center gap-2">
                            <i class="fa-solid fa-user-plus"></i> Tambah Peserta
                        </a>
                    </div>

                    <!-- FORM PENCARIAN & FILTER -->
                    <form method="GET" class="flex flex-col sm:flex-row gap-3 mb-6">
                        <div class="flex-1 relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <i class="fa-solid fa-magnifying-glass text-xs"></i>
                            </span>
                            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Cari nama atau Credential ID..." class="w-full pl-9 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:border-blue-500">
                        </div>
                        <div>
                            <select name="country" onchange="this.form.submit()" class="w-full sm:w-auto px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:border-blue-500">
                                <option value="">Filter Negara: Semua</option>
                                <?php while($c = $countries->fetch_assoc()): ?>
                                    <option value="<?= $c['id'] ?>" <?= $country_id == $c['id'] ? 'selected' : '' ?>><?= $c['name'] ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </form>

                    <!-- TABEL DATA PESERTA -->
                    <div class="overflow-x-auto w-full">
                        <table class="w-full text-left text-xs sm:text-sm whitespace-nowrap">
                            <thead class="bg-gray-50 text-gray-500 uppercase text-[10px] sm:text-xs">
                                <tr>
                                    <th class="p-3">Credential ID</th>
                                    <th class="p-3">Nama Peserta</th>
                                    <th class="p-3">Tujuan Negara</th>
                                    <th class="p-3">Sponsor</th>
                                    <th class="p-3">Status</th>
                                    <th class="p-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php if ($participants && $participants->num_rows > 0): ?>
                                    <?php while($row = $participants->fetch_assoc()): ?>
                                        <tr class="hover:bg-gray-50/50 transition-colors">
                                            <td class="p-3 font-bold text-blue-600">
                                                <!-- Link Credential ID SEKARANG BISA DIKLIK OLEH SEMUA ADMIN -->
                                                <a href="participant_detail.php?id=<?= $row['id'] ?>" class="hover:underline flex items-center gap-1.5">
                                                    <?= $row['credential_code'] ?? 'Belum Ada' ?>
                                                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                                                </a>
                                            </td>
                                            <td class="p-3 font-semibold text-gray-800"><?= htmlspecialchars($row['full_name']) ?></td>
                                            <td class="p-3 text-gray-600"><?= $row['country_name'] ?? '-' ?></td>
                                            <td class="p-3 text-gray-600"><?= $row['sponsor_name'] ?? 'Mandiri' ?></td>
                                            <td class="p-3">
                                                <span class="px-2.5 py-1 bg-emerald-50 text-emerald-600 rounded-full text-[10px] sm:text-xs font-semibold">
                                                    <?= $row['status'] ?? 'Aktif' ?>
                                                </span>
                                            </td>
                                            <td class="p-3 text-center">
                                                <div class="flex items-center justify-center gap-1.5">
                                                    
                                                    <!-- Tombol Detail BISA UNTUK SEMUA ADMIN -->
                                                    <a href="participant_detail.php?id=<?= $row['id'] ?>" class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition" title="Detail">
                                                        <i class="fa-solid fa-eye text-xs"></i>
                                                    </a>
                                                    
                                                    <!-- Tombol Edit BISA UNTUK SEMUA ADMIN -->
                                                    <a href="edit_participant.php?id=<?= $row['id'] ?>" class="p-2 bg-amber-50 text-amber-600 rounded-lg hover:bg-amber-100 transition" title="Edit">
                                                        <i class="fa-solid fa-pen text-xs"></i>
                                                    </a>
                                                    
                                                    <!-- Tombol Hapus HANYA UNTUK SUPERADMIN -->
                                                    <?php if (isset($_SESSION['role_id']) && $_SESSION['role_id'] == 1): ?>
                                                        <button @click="deleteUrl = '../../actions/delete_participant.php?id=<?= $row['id'] ?>'; confirmText = ''; showDeleteModal = true;" class="p-2 bg-rose-50 text-rose-600 rounded-lg hover:bg-rose-100 transition" title="Hapus">
                                                            <i class="fa-solid fa-trash text-xs"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                    
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-8 text-gray-400 italic">Belum ada data peserta yang terdaftar.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                </div>

            </div>
        </main>
    </div>

    <!-- MODAL KONFIRMASI HAPUS PESERTA (Hanya bisa dibuka jika tombol Hapus ditekan - oleh Superadmin) -->
    <div x-show="showDeleteModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4 backdrop-blur-sm" style="display: none;" @keydown.escape.window="showDeleteModal = false">
        <div class="bg-white rounded-3xl p-6 max-w-sm w-full shadow-2xl text-center space-y-4" @click.away="showDeleteModal = false">
            <div class="w-16 h-16 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center mx-auto mb-2">
                <i class="fa-solid fa-triangle-exclamation text-3xl"></i>
            </div>
            <h3 class="font-extrabold text-gray-900 text-xl">Hapus Peserta Ini?</h3>
            <p class="text-gray-500 text-sm leading-relaxed">Seluruh data biodata peserta, dokumen, foto, hingga riwayat keuangannya akan dihapus secara permanen.</p>
            
            <div class="mt-4 text-left">
                <label class="block text-xs font-medium text-gray-600 mb-1.5">
                    Ketik <span class="font-bold text-rose-600 select-all">konfirmasi</span> untuk melanjutkan:
                </label>
                <input type="text" x-model="confirmText" placeholder="Ketik disini..." 
                    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm font-medium focus:outline-none focus:border-rose-500 focus:ring-1 focus:ring-rose-500 transition placeholder:text-gray-300">
            </div>

            <div class="flex justify-center gap-3 pt-4 mt-2">
                <button @click="showDeleteModal = false" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold px-5 py-3 rounded-xl text-sm transition">Batal</button>
                
                <button @click="if(confirmText.toLowerCase() === 'konfirmasi') window.location.href = deleteUrl" 
                        :disabled="confirmText.toLowerCase() !== 'konfirmasi'"
                        :class="confirmText.toLowerCase() === 'konfirmasi' ? 'bg-rose-600 hover:bg-rose-700 shadow-lg shadow-rose-500/30 cursor-pointer' : 'bg-rose-300 text-white/70 cursor-not-allowed'"
                        class="w-full text-white font-bold px-5 py-3 rounded-xl text-sm transition flex items-center justify-center">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>

</div>
</body>
</html>