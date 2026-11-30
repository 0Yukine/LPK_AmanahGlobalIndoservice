<?php
// pages/admin/finance_history.php
session_start();
require '../../config/middleware.php';
require '../../config/koneksi.php';

// Ambil seluruh riwayat transaksi
$transactions = $conn->query("SELECT ft.*, p.full_name FROM finance_transactions ft LEFT JOIN participants p ON ft.participant_id = p.id ORDER BY ft.created_at DESC");

$page_title = "Riwayat Transaksi - LPK Kapibara";
$page_header = "Daftar Riwayat Seluruh Transaksi Keuangan";
$active_menu = "finance_history";

include '../../components/header.php';
?>

<!-- APP SHELL UTAMA (Menggabungkan mobileSidebar dengan state modal lainnya dalam x-data) -->
<div x-data="{ mobileSidebar: false, showModal: false, showDeleteModal: false, selectedTx: {}, deleteUrl: '', confirmText: '' }" class="flex h-screen w-full overflow-hidden bg-gray-50">
    
    <!-- SIDEBAR ADMIN -->
    <?php include '../../components/sidebar_admin.php'; ?>

    <!-- KONTEN KANAN -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        
        <!-- NAVBAR ADMIN -->
        <?php include '../../components/navbar.php'; ?>

        <!-- AREA UTAMA DENGAN SCROLL -->
        <main class="flex-1 overflow-y-auto scroll-smooth">
            <div class="w-full max-w-7xl mx-auto px-3 py-4 sm:px-6 md:px-8 md:py-6 pb-16">
                
                <!-- Header Info -->
                <div class="bg-white rounded-2xl shadow-sm p-4 sm:p-6 border border-gray-100 mb-5 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h1 class="text-lg sm:text-xl font-bold text-gray-800">Arsip Riwayat Keuangan</h1>
                        <p class="text-xs sm:text-sm text-gray-500 mt-1">Semua catatan pemasukan, pengeluaran, dan mutasi massal tersimpan di sini.</p>
                    </div>
                    <a href="finances.php" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-xl shadow transition inline-flex items-center justify-center w-full md:w-auto">
                        <i class="fa-solid fa-plus mr-1"></i> Input Transaksi Baru
                    </a>
                </div>

                <!-- Notifikasi Hapus Berhasil -->
                <?php if(isset($_GET['msg']) && $_GET['msg'] == 'tx_deleted'): ?>
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-5 flex items-center shadow-sm">
                    <i class="fa-solid fa-circle-check mr-2"></i>
                    <span class="text-sm font-medium">Transaksi berhasil dihapus dari sistem.</span>
                </div>
                <?php endif; ?>

                <!-- Notifikasi Edit Berhasil -->
                <?php if(isset($_GET['update_fin']) && $_GET['update_fin'] == 'success'): ?>
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-5 flex items-center shadow-sm">
                    <i class="fa-solid fa-circle-check mr-2"></i>
                    <span class="text-sm font-medium">Data transaksi berhasil diperbarui!</span>
                </div>
                <?php endif; ?>

                <!-- Tabel Riwayat Lengkap -->
                <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100 overflow-x-auto">
                    <table class="min-w-[820px] w-full text-left text-sm">
                        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                            <tr>
                                <th class="p-4">Tanggal & Waktu</th>
                                <th class="p-4">Tipe & Target</th>
                                <th class="p-4">Kategori</th>
                                <th class="p-4">Nominal</th>
                                <th class="p-4">Keterangan</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <?php if ($transactions && $transactions->num_rows > 0): ?>
                                <?php while($row = $transactions->fetch_assoc()): ?>
                                <tr class="hover:bg-gray-50/50">
                                    <td class="p-4 text-gray-500 text-xs"><?= $row['created_at'] ?></td>
                                    <td class="p-4">
                                        <span class="px-2 py-1 rounded text-[10px] font-bold uppercase <?= $row['type']=='income' ? 'bg-emerald-100 text-emerald-700':'bg-rose-100 text-rose-700' ?>">
                                            <?= $row['type'] ?>
                                        </span>
                                        <span class="text-xs text-gray-500 block mt-1">Target: <?= strtoupper($row['account_target']) ?> <?= $row['full_name'] ? '('.$row['full_name'].')':'' ?></span>
                                    </td>
                                    <td class="p-4 font-semibold text-gray-800"><?= $row['category'] ?></td>
                                    <td class="p-4 font-bold <?= $row['type']=='income' ? 'text-emerald-600':'text-rose-600' ?>">
                                        <?= $row['type']=='income' ? '+ ':'- ' ?> Rp <?= number_format($row['amount'], 0, ',', '.') ?>
                                    </td>
                                    <td class="p-4 text-gray-600 text-xs truncate max-w-xs"><?= $row['description'] ?: '-' ?></td>
                                    <td class="p-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <!-- Tombol Lihat Detail (Semua Role Bisa) -->
                                            <button @click="selectedTx = {
                                                date: '<?= $row['created_at'] ?>',
                                                type: '<?= strtoupper($row['type']) ?>',
                                                target: '<?= strtoupper($row['account_target']) ?> <?= $row['full_name'] ? '('.addslashes($row['full_name']).')':'' ?>',
                                                category: '<?= addslashes($row['category']) ?>',
                                                amount: 'Rp <?= number_format($row['amount'], 0, ',', '.') ?>',
                                                desc: '<?= addslashes($row['description']) ?>',
                                                proof: '<?= $row['proof_file'] ? "../../assets/uploads/".$row['proof_file'] : "" ?>'
                                            }; showModal = true;" class="text-xs bg-blue-50 text-blue-600 px-3 py-1.5 rounded-lg font-bold hover:bg-blue-100 shadow-sm transition">
                                                <i class="fa-solid fa-eye"></i> Detail
                                            </button>

                                            <!-- FITUR EDIT & HAPUS KHUSUS SUPERADMIN (ROLE 1) -->
                                            <?php if (isset($_SESSION['role_id']) && $_SESSION['role_id'] == 1): ?>
                                                <a href="edit_transaction.php?id=<?= $row['id'] ?>&ref=history" class="text-xs bg-amber-50 text-amber-600 px-3 py-1.5 rounded-lg font-bold hover:bg-amber-100 shadow-sm transition inline-flex items-center gap-1" title="Edit Transaksi">
                                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                                </a>

                                                <button @click="deleteUrl = '../../actions/delete_transaction.php?id=<?= $row['id'] ?>&ref=history'; confirmText = ''; showDeleteModal = true;" class="text-xs bg-rose-50 text-rose-600 px-3 py-1.5 rounded-lg font-bold hover:bg-rose-100 shadow-sm transition">
                                                    <i class="fa-solid fa-trash"></i> Hapus
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-8 text-gray-400 italic">Belum ada riwayat transaksi.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </main>
    </div>

    <!-- MODAL DETAIL TRANSAKSI -->
    <div x-show="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4" style="display: none;" @keydown.escape.window="showModal = false">
        <div class="bg-white rounded-2xl p-6 max-w-lg w-full shadow-2xl space-y-4" @click.away="showModal = false">
            <div class="flex justify-between items-center pb-3 border-b">
                <h3 class="font-bold text-gray-800 text-base"><i class="fa-solid fa-receipt text-blue-600 mr-2"></i> Rincian Detail Transaksi</h3>
                <button @click="showModal = false" class="text-gray-400 hover:text-red-500 font-bold text-lg">&times;</button>
            </div>
            
            <div class="space-y-3 text-sm">
                <div class="flex justify-between bg-gray-50 p-2.5 rounded-lg">
                    <span class="text-gray-500">Waktu Transaksi</span>
                    <span class="font-bold text-gray-800" x-text="selectedTx.date"></span>
                </div>
                <div class="flex justify-between bg-gray-50 p-2.5 rounded-lg">
                    <span class="text-gray-500">Jenis & Target</span>
                    <span class="font-bold text-blue-600" x-text="selectedTx.type + ' (' + selectedTx.target + ')'"></span>
                </div>
                <div class="flex justify-between bg-gray-50 p-2.5 rounded-lg">
                    <span class="text-gray-500">Kategori</span>
                    <span class="font-bold text-gray-800" x-text="selectedTx.category"></span>
                </div>
                <div class="flex justify-between bg-gray-50 p-2.5 rounded-lg">
                    <span class="text-gray-500">Nominal</span>
                    <span class="font-black text-emerald-600 text-base" x-text="selectedTx.amount"></span>
                </div>
                <div>
                    <span class="text-gray-500 text-xs font-bold uppercase block mb-1">Keterangan / Catatan</span>
                    <p class="bg-gray-50 p-3 rounded-lg text-gray-700 text-xs" x-text="selectedTx.desc || 'Tidak ada catatan'"></p>
                </div>
                
                <template x-if="selectedTx.proof">
                    <div>
                        <span class="text-gray-500 text-xs font-bold uppercase block mb-1">Bukti Transfer Terlampir</span>
                        <div class="bg-gray-900 rounded-xl p-2 flex justify-center max-h-48 overflow-hidden">
                            <img :src="selectedTx.proof" class="max-h-44 object-contain rounded-lg">
                        </div>
                    </div>
                </template>
            </div>

            <div class="flex justify-end pt-2">
                <button @click="showModal = false" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-4 py-2 rounded-xl text-xs transition">Tutup</button>
            </div>
        </div>
    </div>

    <!-- MODAL KONFIRMASI HAPUS TRANSAKSI -->
    <div x-show="showDeleteModal" class="fixed inset-0 z-[60] flex items-center justify-center bg-black/80 p-4" style="display: none;" @keydown.escape.window="showDeleteModal = false">
        <div class="bg-white rounded-3xl p-6 max-w-sm w-full shadow-2xl text-center space-y-4" @click.away="showDeleteModal = false">
            <div class="w-16 h-16 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center mx-auto mb-2">
                <i class="fa-solid fa-triangle-exclamation text-3xl"></i>
            </div>
            <h3 class="font-extrabold text-gray-900 text-xl">Hapus Transaksi?</h3>
            <p class="text-gray-500 text-sm leading-relaxed">Data transaksi ini beserta file bukti transfernya (jika ada) akan dihapus secara permanen dan tidak dapat dikembalikan.</p>
            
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