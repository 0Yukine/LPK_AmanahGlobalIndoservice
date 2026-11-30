<?php
// pages/admin/finances.php
session_start();
require '../../config/middleware.php';
require '../../config/koneksi.php';

// Proses Simpan Transaksi dengan Bank & Peserta Spesifik
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type = $_POST['type']; 
    $bank_source = $_POST['bank_source']; 
    $category = trim($_POST['category']);
    $amount = floatval($_POST['amount']);
    $description = trim($_POST['description']);
    $target_type = $_POST['target_type']; 
    $participant_id = isset($_POST['participant_id']) && !empty($_POST['participant_id']) ? intval($_POST['participant_id']) : NULL;

    $proof_name = NULL;
    if (isset($_FILES['proof_file']) && $_FILES['proof_file']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES['proof_file']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'pdf'])) {
            $proof_name = 'proof_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['proof_file']['tmp_name'], '../../assets/uploads/' . $proof_name);
        }
    }

    $account_target = 'lpk'; 

    if ($target_type == 'all_participants') {
        $participants = $conn->query("SELECT id FROM participants");
        if ($participants) {
            while ($p = $participants->fetch_assoc()) {
                $pid = $p['id'];
                $stmt = $conn->prepare("INSERT INTO finance_transactions (type, account_target, bank_source, participant_id, category, amount, description, proof_file) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("sssisdss", $type, $account_target, $bank_source, $pid, $category, $amount, $description, $proof_name);
                $stmt->execute();
            }
        }
    } else {
        $pid = ($target_type == 'specific' && $participant_id) ? $participant_id : NULL;
        
        $stmt = $conn->prepare("INSERT INTO finance_transactions (type, account_target, bank_source, participant_id, category, amount, description, proof_file) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssisdss", $type, $account_target, $bank_source, $pid, $category, $amount, $description, $proof_name);
        $stmt->execute();
    }

    header("Location: finances.php?status=success");
    exit();
}

$participants_list = $conn->query("SELECT id, full_name FROM participants");

$page_title = "Input Transaksi - LPK Kapibara";
$page_header = "Formulir Input Kas & Keuangan";
$active_menu = "finances";

include '../../components/header.php';
?>

<!-- APP SHELL UTAMA (Standar Layout Sejajar & Mobile Sidebar) -->
<div x-data="{ mobileSidebar: false }" class="flex h-screen w-full overflow-hidden bg-gray-50">
    
    <!-- SIDEBAR ADMIN -->
    <?php include '../../components/sidebar_admin.php'; ?>

    <!-- KONTEN KANAN -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        
        <!-- NAVBAR ADMIN -->
        <?php include '../../components/navbar.php'; ?>

        <!-- AREA UTAMA DENGAN SCROLL -->
        <main class="flex-1 overflow-y-auto scroll-smooth bg-gray-50/50">
            <div class="w-full max-w-5xl mx-auto px-3 py-4 sm:px-6 md:px-8 md:py-6 pb-16">
                
                <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
                    <div class="bg-emerald-50 text-emerald-700 p-4 rounded-xl mb-5 text-sm font-medium border border-emerald-200 flex items-center shadow-sm">
                        <i class="fa-solid fa-circle-check mr-2 text-lg"></i> Transaksi berhasil dicatat dan disinkronkan ke profil peserta!
                    </div>
                <?php endif; ?>

                <div class="bg-white rounded-2xl shadow-sm p-4 sm:p-6 md:p-8 border border-gray-100">
                    <div class="flex items-center space-x-3 mb-5 pb-4 border-b border-gray-100">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg font-bold">
                            <i class="fa-solid fa-building-columns"></i>
                        </div>
                        <div>
                            <h2 class="text-base sm:text-lg font-bold text-gray-800">Input Transaksi, Bank & Atas Nama Peserta</h2>
                            <p class="text-[11px] sm:text-xs text-gray-500">Catat pemasukan atau pengeluaran kas LPK secara akurat.</p>
                        </div>
                    </div>
                    
                    <form action="finances.php" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-600 uppercase mb-1.5">Jenis Transaksi</label>
                            <select name="type" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-blue-500" required>
                                <option value="expense">Pengeluaran (Outcome)</option>
                                <option value="income">Pemasukan (Income)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-600 uppercase mb-1.5">Sumber Bank / Kas</label>
                            <select name="bank_source" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm font-bold text-blue-700 focus:outline-none focus:border-blue-500" required>
                                <option value="BCA">Bank BCA</option>
                                <option value="BNI">Bank BNI</option>
                                <option value="Mandiri">Bank Mandiri</option>
                                <option value="BRI">Bank BRI</option>
                                <option value="Krombank">Krombank</option>
                                <option value="Cash / Tunai">Cash / Kas Tunai</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-600 uppercase mb-1.5">Target / Distribusi Akun</label>
                            <select name="target_type" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-blue-500" required>
                                <option value="lpk">Kas Umum LPK (Tanpa Peserta)</option>
                                <option value="specific">Peserta Spesifik (Atas Nama Perorangan, cth: Yadi)</option>
                                <option value="all_participants">Broadcast Massal ke Semua Peserta</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-600 uppercase mb-1.5">Pilih Nama Peserta (Jika Perorangan)</label>
                            <select name="participant_id" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-blue-500">
                                <option value="">-- Pilih Peserta (Opsional) --</option>
                                <?php if($participants_list): while($p = $participants_list->fetch_assoc()): ?>
                                    <option value="<?= $p['id'] ?>"><?= $p['full_name'] ?></option>
                                <?php endwhile; endif; ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-600 uppercase mb-1.5">Kategori Transaksi</label>
                            <input type="text" name="category" placeholder="Contoh: Gaji / Cicilan / Biaya Dokumen" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-blue-500" required>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-600 uppercase mb-1.5">Nominal (Rp)</label>
                            <input type="number" name="amount" placeholder="1000000" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-blue-500" required>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-600 uppercase mb-1.5">Bukti Transfer (Opsional)</label>
                            <input type="file" name="proof_file" class="w-full text-xs text-gray-500 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-blue-50 file:text-blue-700 file:font-semibold">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-600 uppercase mb-1.5">Keterangan / Catatan</label>
                            <input type="text" name="description" placeholder="Catatan tambahan..." class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-blue-500">
                        </div>

                        <div class="sm:col-span-2 flex justify-end pt-4">
                            <button type="submit" class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3 rounded-xl shadow-md transition text-sm flex items-center justify-center space-x-2">
                                <i class="fa-solid fa-paper-plane"></i>
                                <span>Simpan Transaksi Bank</span>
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