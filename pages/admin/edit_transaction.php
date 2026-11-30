<?php
// pages/admin/edit_transaction.php
session_start();
require '../../config/middleware.php';
require '../../config/koneksi.php';

// PROTEKSI HALAMAN: Hanya Superadmin (Role 1)
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    header("Location: dashboard.php?error=restricted_access");
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$ref = $_GET['ref'] ?? 'detail';

// Ambil data transaksi (Gunakan LEFT JOIN agar transaksi umum LPK/Kas Utama tetap terbaca)
$stmt = $conn->prepare("
    SELECT ft.*, p.full_name, p.id as pid 
    FROM finance_transactions ft 
    LEFT JOIN participants p ON ft.participant_id = p.id 
    WHERE ft.id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    echo "Data transaksi tidak ditemukan!";
    exit();
}

$page_title = "Edit Transaksi Keuangan - Superadmin";
$page_header = "Koreksi Transaksi Keuangan";
$active_menu = "finance_history";

include '../../components/header.php';

// Daftar Pilihan Bank Sesuai Halaman Kas Keuangan
$bank_options = [
    'Bank BCA',
    'Bank BNI',
    'Bank Mandiri',
    'Bank BRI',
    'Krombank',
    'Cash / Kas Tunai'
];

$current_bank = trim($data['bank_source'] ?? '');
?>

<div x-data="{ mobileSidebar: false }" class="flex h-screen w-full overflow-hidden bg-gray-50">
    
    <?php include '../../components/sidebar_admin.php'; ?>

    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        <?php include '../../components/navbar.php'; ?>

        <main class="flex-1 overflow-y-auto scroll-smooth">
            <div class="w-full max-w-3xl mx-auto px-3 py-4 sm:px-6 md:px-8 md:py-8 pb-20">

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 sm:p-8">
                    <div class="flex items-center justify-between pb-4 mb-6 border-b border-gray-100">
                        <div>
                            <span class="bg-purple-100 text-purple-700 text-[10px] font-black uppercase px-2.5 py-1 rounded-md">
                                <i class="fa-solid fa-user-shield mr-1"></i> Khusus Superadmin
                            </span>
                            <h2 class="text-lg font-bold text-gray-800 mt-2">Edit Transaksi: <?= htmlspecialchars($data['full_name'] ?? 'Kas Utama LPK') ?></h2>
                        </div>
                        <a href="<?= $ref === 'history' ? 'finance_history.php' : 'participant_detail.php?id=' . ($data['pid'] ?? 0) ?>" class="text-xs bg-gray-100 text-gray-600 px-3 py-2 rounded-xl font-bold hover:bg-gray-200 transition">
                            <i class="fa-solid fa-arrow-left mr-1"></i> Kembali
                        </a>
                    </div>

                    <form action="../../actions/update_transaction.php" method="POST" enctype="multipart/form-data" class="space-y-5">
                        <input type="hidden" name="id" value="<?= $data['id'] ?>">
                        <input type="hidden" name="participant_id" value="<?= $data['pid'] ?? 0 ?>">
                        <input type="hidden" name="ref" value="<?= htmlspecialchars($ref) ?>">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1.5">Kategori Pembayaran</label>
                                <input type="text" name="category" value="<?= htmlspecialchars($data['category']) ?>" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-purple-500" required>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1.5">Jenis Transaksi</label>
                                <select name="type" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-purple-500">
                                    <option value="income" <?= $data['type'] == 'income' ? 'selected' : '' ?>>Pemasukan / Income</option>
                                    <option value="expense" <?= $data['type'] == 'expense' ? 'selected' : '' ?>>Pengeluaran / Expense</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1.5">Nominal (Rp)</label>
                                <input type="number" step="0.01" name="amount" value="<?= $data['amount'] ?>" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm font-bold text-gray-800 focus:outline-none focus:border-purple-500" required>
                            </div>

                            <!-- DROPDOWN SUMBER BANK / KAS -->
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase mb-1.5">Sumber Bank / Kas</label>
                                <select name="bank_source" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-purple-500" required>
                                    <?php foreach ($bank_options as $b): ?>
                                        <?php 
                                            // Pencocokan otomatis untuk variasi penulisan ("Bank BCA" maupun "BCA")
                                            $is_selected = ($current_bank === $b) || 
                                                           (strcasecmp($current_bank, $b) == 0) ||
                                                           (!empty($current_bank) && (strpos($b, $current_bank) !== false || strpos($current_bank, str_replace('Bank ', '', $b)) !== false));
                                        ?>
                                        <option value="<?= $b ?>" <?= $is_selected ? 'selected' : '' ?>><?= $b ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-1.5">Keterangan / Catatan</label>
                            <textarea name="description" rows="3" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-purple-500"><?= htmlspecialchars($data['description'] ?? '') ?></textarea>
                        </div>

                        <div class="bg-purple-50/50 p-4 rounded-xl border border-purple-100">
                            <label class="block text-xs font-bold text-purple-900 uppercase mb-1">Ganti Bukti Transfer (Opsional)</label>
                            <input type="file" name="proof_file" class="w-full text-xs text-gray-500 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-purple-600 file:text-white file:font-semibold">
                            <?php if ($data['proof_file']): ?>
                                <p class="text-[11px] text-gray-500 mt-2">File saat ini: <strong><?= htmlspecialchars($data['proof_file']) ?></strong></p>
                            <?php endif; ?>
                        </div>

                        <div class="pt-4 border-t border-gray-100 flex justify-end">
                            <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-bold px-6 py-2.5 rounded-xl shadow-md shadow-purple-500/20 transition flex items-center gap-2 text-sm">
                                <i class="fa-solid fa-floppy-disk"></i>
                                <span>Simpan Perubahan Transaksi</span>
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