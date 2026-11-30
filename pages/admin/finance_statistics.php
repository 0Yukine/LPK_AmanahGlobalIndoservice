<?php
// pages/admin/finance_statistics.php
session_start();
require '../../config/middleware.php';
require '../../config/koneksi.php';

// Hitung Statistik Kas LPK
$inc_lpk =$conn->query("SELECT SUM(amount) as t FROM finance_transactions WHERE type='income'")->fetch_assoc()['t'] ?? 0;
$exp_lpk =$conn->query("SELECT SUM(amount) as t FROM finance_transactions WHERE type='expense'")->fetch_assoc()['t'] ?? 0;
$kas_lpk = $inc_lpk -$exp_lpk;

// Ambil semua transaksi beserta nama peserta
$all_transactions =$conn->query("SELECT ft.*, p.full_name FROM finance_transactions ft LEFT JOIN participants p ON ft.participant_id = p.id ORDER BY ft.created_at DESC");
$transactions_data = [];
while ($row =$all_transactions->fetch_assoc()) {
    $transactions_data[] =$row;
}

$page_title = "Statistik Keuangan - LPK Kapibara";
$page_header = "Statistik & Rekapitulasi Kas LPK";
$active_menu = "finance_statistics";

include '../../components/header.php';
?>

<!-- APP SHELL UTAMA (Menggabungkan mobileSidebar dengan financeStats) -->
<div class="flex h-screen w-full overflow-hidden bg-gray-50" x-data="financeStats">
    
    <!-- SIDEBAR ADMIN -->
    <?php include '../../components/sidebar_admin.php'; ?>

    <!-- KONTEN KANAN -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        
        <!-- NAVBAR ADMIN -->
        <?php include '../../components/navbar.php'; ?>

        <!-- AREA UTAMA DENGAN SCROLL -->
        <main class="flex-1 overflow-y-auto scroll-smooth">
            <div class="p-3 sm:p-8 w-full max-w-7xl mx-auto pb-16">

                <!-- KARTU STATISTIK KAS TOTAL -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 mb-8 w-full">
                    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white p-5 sm:p-6 rounded-2xl shadow-sm">
                        <p class="text-[10px] sm:text-xs font-semibold uppercase tracking-wider text-blue-100">Total Kas LPK (Saldo Bersih)</p>
                        <h3 class="text-2xl sm:text-3xl font-black mt-2">Rp <?= number_format($kas_lpk, 0, ',', '.') ?></h3>
                        <p class="text-[10px] sm:text-xs text-blue-200 mt-4"><i class="fa-solid fa-shield-halved mr-1"></i> Dikelola oleh Super Admin</p>
                    </div>
                    <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                        <div>
                            <p class="text-[10px] sm:text-xs font-bold text-gray-400 uppercase">Total Pemasukan LPK</p>
                            <p class="text-xl sm:text-2xl font-bold text-emerald-600 mt-1">Rp <?= number_format($inc_lpk, 0, ',', '.') ?></p>
                        </div>
                        <div class="w-11 h-11 sm:w-12 sm:h-12 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center text-lg sm:text-xl"><i class="fa-solid fa-arrow-trend-up"></i></div>
                    </div>
                    <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                        <div>
                            <p class="text-[10px] sm:text-xs font-bold text-gray-400 uppercase">Total Pengeluaran LPK</p>
                            <p class="text-xl sm:text-2xl font-bold text-rose-500 mt-1">Rp <?= number_format($exp_lpk, 0, ',', '.') ?></p>
                        </div>
                        <div class="w-11 h-11 sm:w-12 sm:h-12 bg-rose-50 text-rose-500 rounded-full flex items-center justify-center text-lg sm:text-xl"><i class="fa-solid fa-arrow-trend-down"></i></div>
                    </div>
                </div>

                <!-- REKAPITULASI BERDASARKAN SUMBER BANK -->
                <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 mb-8 w-full">
                    <h3 class="text-base font-bold text-gray-800 mb-2"><i class="fa-solid fa-chart-pie text-blue-500 mr-2"></i> Rekapitulasi Saldo Berdasarkan Sumber Bank / Kas</h3>
                    <p class="text-xs text-gray-400 mb-6">Klik pada salah satu kotak bank di bawah untuk memunculkan daftar riwayat transaksinya.</p>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <?php
                        $banks = [
                            'BCA' => 'Bank BCA',
                            'BNI' => 'Bank BNI',
                            'Mandiri' => 'Bank Mandiri',
                            'BRI' => 'Bank BRI',
                            'Krombank' => 'Krombank',
                            'Cash' => 'Cash / Tunai'
                        ];

                        foreach ($banks as$key => $display_name):$escaped_key = $conn->real_escape_string($key);
                            $b_inc =$conn->query("SELECT SUM(amount) as t FROM finance_transactions WHERE bank_source LIKE '%$escaped_key%' AND type='income'")->fetch_assoc()['t'] ?? 0;
                            $b_exp =$conn->query("SELECT SUM(amount) as t FROM finance_transactions WHERE bank_source LIKE '%$escaped_key%' AND type='expense'")->fetch_assoc()['t'] ?? 0;
                            $b_net = $b_inc -$b_exp;
                        ?>
                            <div @click="selectedBank = '<?= $key ?>'; filterMonth = ''; filterYear = ''; showTableModal = true;"
                                class="p-5 rounded-xl border border-gray-200 bg-gray-50 transition duration-200 cursor-pointer shadow-sm hover:border-blue-400 hover:ring-4 hover:ring-blue-50 hover:bg-white group">
                                <div class="flex justify-between items-center mb-3">
                                    <h4 class="font-bold text-gray-800 text-base group-hover:text-blue-600 transition"><i class="fa-solid fa-building-columns text-blue-500 mr-2"></i> <?= $display_name ?></h4>
                                    <span class="text-[10px] bg-blue-100 text-blue-700 font-bold px-3 py-1 rounded-full group-hover:bg-blue-600 group-hover:text-white transition shadow-sm">
                                        <i class="fa-solid fa-up-right-and-down-left-from-center mr-1"></i> Buka
                                    </span>
                                </div>
                                <div class="space-y-2 text-sm">
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Masuk:</span>
                                        <span class="font-bold text-emerald-600">+ Rp <?= number_format($b_inc, 0, ',', '.') ?></span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Keluar:</span>
                                        <span class="font-bold text-rose-600">- Rp <?= number_format($b_exp, 0, ',', '.') ?></span>
                                    </div>
                                    <hr class="my-2 border-gray-200">
                                    <div class="flex justify-between font-black text-gray-800">
                                        <span>Saldo Bank:</span>
                                        <span class="text-blue-700 text-base">Rp <?= number_format($b_net, 0, ',', '.') ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- 1. POPUP / MODAL BESAR UNTUK TABEL RIWAYAT BANK + FILTER & PRINT (z-40) -->
    <div x-show="showTableModal" class="fixed inset-0 z-40 flex items-center justify-center bg-black/60 p-4 backdrop-blur-sm" style="display: none;" @keydown.escape.window="showTableModal = false">
        <div class="bg-white rounded-2xl w-full max-w-5xl max-h-[90vh] flex flex-col shadow-2xl relative overflow-hidden" @click.away="showTableModal = false">

            <!-- Header Modal Tabel -->
            <div class="p-6 border-b flex justify-between items-center bg-slate-50">
                <h3 class="text-lg font-bold text-gray-800 flex items-center">
                    <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
                        <i class="fa-solid fa-list-ul"></i>
                    </div>
                    Riwayat Mutasi: <span class="text-blue-600 ml-2" x-text="getBankTitle(selectedBank)"></span>
                </h3>
                <button @click="showTableModal = false" class="text-gray-400 hover:text-rose-500 font-bold text-2xl leading-none transition">&times;</button>
            </div>

            <!-- Toolbar: Filter Tanggal & Tombol Cetak -->
            <div class="p-4 bg-white border-b border-gray-100 flex flex-wrap gap-4 items-end">
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Bulan</label>
                    <select x-model="filterMonth" class="bg-gray-50 border border-gray-200 text-sm font-semibold text-gray-700 rounded-lg px-3 py-2 w-32 focus:outline-none focus:ring-2 focus:ring-blue-100">
                        <option value="">Semua Bulan</option>
                        <option value="01">Januari</option>
                        <option value="02">Februari</option>
                        <option value="03">Maret</option>
                        <option value="04">April</option>
                        <option value="05">Mei</option>
                        <option value="06">Juni</option>
                        <option value="07">Juli</option>
                        <option value="08">Agustus</option>
                        <option value="09">September</option>
                        <option value="10">Oktober</option>
                        <option value="11">November</option>
                        <option value="12">Desember</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Tahun</label>
                    <select x-model="filterYear" class="bg-gray-50 border border-gray-200 text-sm font-semibold text-gray-700 rounded-lg px-3 py-2 w-32 focus:outline-none focus:ring-2 focus:ring-blue-100">
                        <option value="">Semua Tahun</option>
                        <?php
                        $currentYear = date("Y");
                        for ($y = $currentYear - 2; $y <= $currentYear + 2; $y++): ?>
                            <option value="<?= $y ?>"><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="ml-auto">
                    <button @click="printLaporan()" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-4 py-2 rounded-lg text-sm shadow transition flex items-center">
                        <i class="fa-solid fa-print mr-2"></i> Cetak Laporan
                    </button>
                </div>
            </div>

            <!-- Body Modal Tabel -->
            <div class="overflow-y-auto w-full flex-1 p-0">
                <table class="w-full text-left text-sm" id="financeTable">
                    <thead class="bg-white sticky top-0 border-b border-gray-100 shadow-sm z-10 text-gray-500 uppercase text-[10px] font-bold">
                        <tr>
                            <th class="p-4">Tanggal & Waktu</th>
                            <th class="p-4">Tipe & Target</th>
                            <th class="p-4">Kategori</th>
                            <th class="p-4">Nominal</th>
                            <th class="p-4">Keterangan</th>
                            <th class="p-4 text-center">Aksi Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php foreach ($transactions_data as$row):
                            $m = date('m', strtotime($row['created_at']));
                            $y = date('Y', strtotime($row['created_at']));
                            $row_bank = addslashes($row['bank_source'] ?? 'BCA');
                        ?>
                            <tr x-show="matchBank(selectedBank, '<?= $row_bank ?>') && (filterMonth === '' || filterMonth === '<?= $m ?>') && (filterYear === '' \vert{}\vert{} filterYear === '<?= $y ?>')" class="hover:bg-blue-50/40 transition">
                                <td class="p-4 text-gray-500 text-xs"><?= $row['created_at'] ?></td>
                                <td class="p-4">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase <?= $row['type'] == 'income' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' ?>">
                                        <?= $row['type'] ?>
                                    </span>
                                    <span class="text-xs font-semibold text-gray-600 block mt-1"><?= $row['full_name'] ? '<i class="fa-solid fa-user text-gray-400 mr-1"></i> ' . htmlspecialchars($row['full_name']) : '<i class="fa-solid fa-building text-gray-400 mr-1"></i> Kas Umum LPK' ?></span>
                                </td>
                                <td class="p-4 font-bold text-gray-700"><?= htmlspecialchars($row['category']) ?></td>
                                <td class="p-4 font-black text-sm <?= $row['type'] == 'income' ? 'text-emerald-600' : 'text-rose-600' ?>">
                                    <?= $row['type'] == 'income' ? '+ ' : '- ' ?> Rp <?= number_format($row['amount'], 0, ',', '.') ?>
                                </td>
                                <td class="p-4 text-gray-500 text-xs truncate max-w-[150px]"><?= htmlspecialchars($row['description']) ?: '-' ?></td>
                                <td class="p-4 text-center">
                                    <button @click="selectedTx = {
                                        date: '<?= $row['created_at'] ?>',
                                        type: '<?= strtoupper($row['type']) ?>',
                                        bank: '<?= addslashes($row['bank_source'] ?? 'BCA') ?>',
                                        target: '<?= $row['full_name'] ? 'Peserta: ' . addslashes($row['full_name']) : 'Kas Umum LPK' ?>',
                                        category: '<?= addslashes($row['category']) ?>',
                                        amount: 'Rp <?= number_format($row['amount'], 0, ',', '.') ?>',
                                        desc: '<?= addslashes($row['description']) ?>',
                                        proof: '<?= $row['proof_file'] ? "../../assets/uploads/" . $row['proof_file'] : "" ?>'
                                    }; showDetailModal = true;" class="text-[11px] bg-blue-100 text-blue-700 px-3 py-1.5 rounded-lg font-bold hover:bg-blue-600 hover:text-white shadow-sm transition">
                                        Detail
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 2. POPUP / MODAL KECIL UNTUK RINCIAN DETAIL & BUKTI TRANSFER (z-50) -->
    <div x-show="showDetailModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4" style="display: none;" @keydown.escape.window="showDetailModal = false">
        <div class="bg-white rounded-2xl p-6 max-w-md w-full shadow-2xl space-y-4" @click.away="showDetailModal = false">
            <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                <h3 class="font-bold text-gray-800 text-base"><i class="fa-solid fa-receipt text-blue-600 mr-2"></i> Rincian Transaksi</h3>
                <button @click="showDetailModal = false" class="text-gray-400 hover:text-red-500 font-bold text-xl leading-none transition">&times;</button>
            </div>

            <div class="space-y-3 text-sm">
                <div class="flex justify-between bg-gray-50 p-3 rounded-lg border border-gray-100">
                    <span class="text-gray-500 text-xs uppercase font-bold">Waktu</span>
                    <span class="font-bold text-gray-800" x-text="selectedTx.date"></span>
                </div>
                <div class="flex justify-between bg-gray-50 p-3 rounded-lg border border-gray-100">
                    <span class="text-gray-500 text-xs uppercase font-bold">Sumber Bank</span>
                    <span class="font-bold text-blue-600" x-text="selectedTx.bank"></span>
                </div>
                <div class="flex justify-between bg-gray-50 p-3 rounded-lg border border-gray-100">
                    <span class="text-gray-500 text-xs uppercase font-bold">Target</span>
                    <span class="font-bold text-gray-700" x-text="selectedTx.target"></span>
                </div>
                <div class="flex justify-between bg-blue-50/50 p-3 rounded-lg border border-blue-100">
                    <span class="text-blue-600 text-xs uppercase font-bold">Nominal</span>
                    <span class="font-black text-blue-700 text-base" x-text="selectedTx.amount"></span>
                </div>
                <div>
                    <span class="text-gray-400 text-[10px] font-bold uppercase block mb-1 mt-2">Keterangan / Catatan</span>
                    <p class="bg-gray-50 p-3 rounded-lg border border-gray-100 text-gray-700 text-xs" x-text="selectedTx.desc || 'Tidak ada catatan'"></p>
                </div>

                <template x-if="selectedTx.proof">
                    <div>
                        <span class="text-gray-400 text-[10px] font-bold uppercase block mb-1 mt-2">Bukti Transfer</span>
                        <div class="bg-gray-900 rounded-xl p-2 flex justify-center max-h-48 overflow-hidden shadow-inner">
                            <img :src="selectedTx.proof" class="max-h-44 object-contain rounded-lg">
                        </div>
                    </div>
                </template>
            </div>

            <div class="flex justify-end pt-3">
                <button @click="showDetailModal = false" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-5 py-2 rounded-xl text-sm shadow-md transition w-full">Tutup Rincian</button>
            </div>
        </div>
    </div>

</div>

<!-- SCRIPT ALPINEJS -->
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('financeStats', () => ({
            mobileSidebar: false,
            selectedBank: '',
            showTableModal: false,
            showDetailModal: false,
            selectedTx: {},
            filterMonth: '',
            filterYear: '',

            // Pencocokan fleksibel antara keyword bank (seperti 'BNI') dan simpanan di DB (seperti 'Bank BNI')
            matchBank(selected, rowBank) {
                if (!selected) return true;
                if (!rowBank) return false;
                let s = selected.toLowerCase().replace('bank ', '').trim();
                let r = rowBank.toLowerCase().replace('bank ', '').trim();
                return r.includes(s) || s.includes(r);
            },

            getBankTitle(bankKey) {
                const map = {
                    'BCA': 'Bank BCA',
                    'BNI': 'Bank BNI',
                    'Mandiri': 'Bank Mandiri',
                    'BRI': 'Bank BRI',
                    'Krombank': 'Krombank',
                    'Cash': 'Cash / Tunai'
                };
                return map[bankKey] || bankKey;
            },

            printLaporan() {
                let table = document.getElementById('financeTable');
                if (!table) return;

                let rows = table.querySelectorAll('tbody tr');
                let rowsHtml = '';

                rows.forEach(row => {
                    if (row.style.display !== 'none') {
                        let cells = row.querySelectorAll('td');
                        rowsHtml += '<tr>';
                        for (let i = 0; i < cells.length - 1; i++) {
                            rowsHtml += '<td>' + cells[i].innerText + '</td>';
                        }
                        rowsHtml += '</tr>';
                    }
                });

                let monthNames = ["", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
                let displayMonth = this.filterMonth ? monthNames[parseInt(this.filterMonth)] : 'Semua Bulan';
                let displayYear = this.filterYear ? this.filterYear : 'Semua Tahun';

                let printWin = window.open('', '_blank');
                printWin.document.write(`
                    <html>
                        <head>
                            <title>Laporan Mutasi - ${this.getBankTitle(this.selectedBank)}</title>
                            <style>
                                body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 40px; color: #333; line-height: 1.5; }
                                .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #222; padding-bottom: 20px; }
                                .header h1 { margin: 0; font-size: 22px; text-transform: uppercase; letter-spacing: 1px; }
                                .header p { margin: 5px 0 0; color: #555; font-size: 13px; }
                                table { width: 100%; border-collapse: collapse; font-size: 12px; margin-top: 20px; }
                                th, td { border: 1px solid #aaa; padding: 10px 12px; text-align: left; }
                                th { background-color: #f0f0f0; font-weight: bold; text-transform: uppercase; font-size: 11px; }
                                tr:nth-child(even) { background-color: #fafafa; }
                                .footer { margin-top: 50px; text-align: right; font-size: 12px; }
                                .ttd-box { display: inline-block; text-align: center; margin-top: 20px; }
                            </style>
                        </head>
                        <body>
                            <div class="header">
                                <h1>Laporan Mutasi Keuangan - LPK Kapibara</h1>
                                <p>Sumber Kas/Bank: <strong>${this.getBankTitle(this.selectedBank)}</strong> | Periode: <strong>${displayMonth} ${displayYear}</strong></p>
                                <p>Dicetak pada: ${new Date().toLocaleString('id-ID')}</p>
                            </div>
                            <table>
                                <thead>
                                    <tr>
                                        <th>Tanggal & Waktu</th>
                                        <th>Tipe & Target</th>
                                        <th>Kategori</th>
                                        <th>Nominal</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${rowsHtml || '<tr><td colspan="5" style="text-align:center; padding: 20px;">Tidak ada data transaksi pada periode ini</td></tr>'}
                                </tbody>
                            </table>
                            <div class="footer">
                                <div class="ttd-box">
                                    <p>Mengetahui,</p>
                                    <br><br><br>
                                    <p><strong>Admin Keuangan</strong></p>
                                </div>
                            </div>
                            <script>
                                window.onload = function() { 
                                    setTimeout(function(){ window.print(); window.close(); }, 500);
                                }
                            <\/script>
                        </body>
                    </html>
                `);
                printWin.document.close();
            }
        }));
    });
</script>
</body>
</html>