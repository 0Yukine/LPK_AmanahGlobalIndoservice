<?php
// pages/user/my_finance.php
session_start();
require '../../config/middleware.php';
require '../../config/koneksi.php';

$user_id = $_SESSION['user_id'] ?? 0;

// Ambil data peserta berdasarkan user yang login
$stmt_p = $conn->prepare("SELECT id, full_name FROM participants WHERE user_id = ?");
$stmt_p->bind_param("i", $user_id);
$stmt_p->execute();
$participant = $stmt_p->get_result()->fetch_assoc();
$pid = $participant ? $participant['id'] : 0;

$transactions = [];
$total_net = 0;
if ($pid > 0) {
    $trans_res = $conn->query("SELECT * FROM finance_transactions WHERE participant_id = $pid ORDER BY created_at DESC");
    while ($t = $trans_res->fetch_assoc()) {
        $transactions[] = $t;
        if ($t['type'] == 'income') {
            $total_net += $t['amount'];
        } else {
            $total_net -= $t['amount'];
        }
    }
}

$page_title = "Keuangan Saya - LPK Kapibara";
$page_header = "Portal Keuangan Pribadi";
$active_menu = "my_finance";

include '../../components/header.php';
?>

<!-- APP SHELL UTAMA (Layout Sejajar & Mobile Sidebar) -->
<div x-data="{ mobileSidebar: false }" class="flex h-screen w-full overflow-hidden bg-gray-50">
    
    <!-- SIDEBAR USER -->
    <?php include '../../components/sidebar_user.php'; ?>

    <!-- KONTEN KANAN -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        
        <!-- NAVBAR USER -->
        <?php include '../../components/navbar.php'; ?>

        <!-- AREA UTAMA DENGAN SCROLL -->
        <main class="flex-1 overflow-y-auto scroll-smooth">
            <div class="w-full max-w-7xl mx-auto px-3 py-4 sm:px-6 lg:px-8 pb-16">
                
                <!-- KARTU INFORMASI KEUANGAN -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 sm:p-6 mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <h2 class="text-lg font-bold text-gray-800">Keuangan <?= htmlspecialchars($participant['full_name'] ?? 'Peserta') ?></h2>
                        <p class="text-xs sm:text-sm text-gray-500 mt-0.5">Pantau seluruh riwayat mutasi pembayaran dan bukti transfer dari LPK.</p>
                    </div>
                    <div class="bg-blue-50/50 border border-blue-100 p-4 rounded-xl text-left md:text-right min-w-[200px]">
                        <p class="text-[10px] font-bold text-blue-500 uppercase tracking-wider">Saldo / Net Transaksi</p>
                        <p class="text-xl sm:text-2xl font-black text-blue-700 mt-0.5">Rp <?= number_format($total_net, 0, ',', '.') ?></p>
                    </div>
                </div>

                <!-- TABEL RIWAYAT MUTASI -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-4 sm:p-5 border-b border-gray-100 flex items-center space-x-3">
                        <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
                            <i class="fa-solid fa-wallet"></i>
                        </div>
                        <h3 class="text-sm sm:text-base font-bold text-gray-800">Riwayat Mutasi & Bukti Transfer Anda</h3>
                    </div>

                    <div class="overflow-x-auto w-full">
                        <table class="w-full text-left text-xs sm:text-sm whitespace-nowrap">
                            <thead class="bg-gray-50 text-gray-500 uppercase text-[10px] sm:text-xs">
                                <tr>
                                    <th class="p-4">Tanggal</th>
                                    <th class="p-4">Kategori</th>
                                    <th class="p-4">Nominal</th>
                                    <th class="p-4">Keterangan</th>
                                    <th class="p-4 text-center">Bukti Transfer</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php if (!empty($transactions)): ?>
                                    <?php foreach ($transactions as $row): ?>
                                        <tr class="hover:bg-gray-50/50 transition">
                                            <td class="p-4 text-gray-500 text-xs"><?= $row['created_at'] ?></td>
                                            <td class="p-4 font-bold text-gray-800"><?= htmlspecialchars($row['category']) ?></td>
                                            <td class="p-4 font-black <?= $row['type'] == 'income' ? 'text-emerald-600' : 'text-rose-600' ?>">
                                                <?= $row['type'] == 'income' ? '+ ' : '- ' ?> Rp <?= number_format($row['amount'], 0, ',', '.') ?>
                                            </td>
                                            <td class="p-4 text-gray-600 text-xs"><?= htmlspecialchars($row['description'] ?: '-') ?></td>
                                            <td class="p-4 text-center">
                                                <?php if (!empty($row['proof_file'])): ?>
                                                    <a href="../../assets/uploads/<?= $row['proof_file'] ?>" target="_blank" class="inline-flex items-center gap-1 px-3 py-1 bg-blue-50 text-blue-600 rounded-lg text-xs font-bold hover:bg-blue-100 transition">
                                                        <i class="fa-solid fa-image"></i> Lihat Bukti
                                                    </a>
                                                <?php else: ?>
                                                    <span class="text-gray-400 text-xs italic">Tidak ada</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-10 text-gray-400 italic">Belum ada catatan transaksi atau bukti transfer untuk akun Anda.</td>
                                    </tr>
                                <?php endif; ?>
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