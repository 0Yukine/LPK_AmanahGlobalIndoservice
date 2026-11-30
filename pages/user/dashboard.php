<?php
// pages/user/dashboard.php
session_start();
require '../../config/middleware.php';
require '../../config/koneksi.php';

$user_id = $_SESSION['user_id'] ?? 0;

// Ambil data peserta beserta relasinya
$stmt = $conn->prepare("
    SELECT p.*, c.credential_code, co.name as country_name, s.name as sponsor_name, w.name as workplace_name 
    FROM participants p 
    LEFT JOIN credentials c ON p.credential_id = c.id
    LEFT JOIN countries co ON p.destination_country_id = co.id
    LEFT JOIN sponsors s ON p.sponsor_id = s.id
    LEFT JOIN workplaces w ON c.workplace_id = w.id
    WHERE p.user_id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$participant = $stmt->get_result()->fetch_assoc();
$pid = $participant ? $participant['id'] : 0;

// Ambil Foto Profil Peserta
$foto_path = 'https://ui-avatars.com/api/?name=' . urlencode($participant['full_name'] ?? 'User') . '&background=0D8ABC&color=fff&size=150';
$all_documents = [];

if ($pid > 0) {
    // Cek foto profil khusus
    $q_foto = $conn->query("SELECT file_name FROM photos WHERE participant_id = $pid AND photo_type = 'profile' ORDER BY id DESC LIMIT 1");
    if ($q_foto && $q_foto->num_rows > 0) {
        $f_data = $q_foto->fetch_assoc();
        $foto_path = '../../assets/uploads/' . $f_data['file_name'];
    }

    // Ambil seluruh dokumen
    $q_docs = $conn->query("SELECT * FROM photos WHERE participant_id = $pid ORDER BY id DESC");
    while ($doc = $q_docs->fetch_assoc()) {
        $all_documents[] = $doc;
    }

    // Hitung Keuangan Ringkas
    $q_fin = $conn->query("SELECT * FROM finance_transactions WHERE participant_id = $pid");
    $inc_p = 0; $exp_p = 0;
    while ($tf = $q_fin->fetch_assoc()) {
        $cat = strtolower($tf['category']);
        $typ = strtolower($tf['type']);
        $amt = (float)$tf['amount'];
        if ($typ === 'expense' && $cat === 'gaji') {
            $typ = 'income';
        }
        if ($typ === 'income') $inc_p += $amt;
        else $exp_p += $amt;
    }
    $net_p = $inc_p - $exp_p;
}

$page_title = "Dashboard Peserta - LPK Kapibara";
$page_header = "Dashboard Saya";
$active_menu = "user_dashboard";

include '../../components/header.php';
?>

<!-- APP SHELL UTAMA -->
<div x-data="{ mobileSidebar: false, showModal: false, previewUrl: '' }" class="flex h-screen w-full overflow-hidden bg-gray-50">
    
    <!-- SIDEBAR USER -->
    <?php include '../../components/sidebar_user.php'; ?>

    <!-- KONTEN KANAN -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        
        <!-- NAVBAR USER -->
        <?php include '../../components/navbar.php'; ?>

        <!-- AREA UTAMA DENGAN SCROLL -->
        <main class="flex-1 overflow-y-auto scroll-smooth">
            <div class="w-full max-w-7xl mx-auto px-3 py-4 sm:px-6 lg:px-8 pb-16 space-y-6">
                
                <!-- BANNER UTAMA DENGAN FOTO PROFIL -->
                <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-3xl p-6 text-white shadow-lg flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="flex flex-col sm:flex-row items-center text-center sm:text-left gap-5 w-full">
                        <img src="<?= $foto_path ?>" alt="Foto Profil" class="w-20 h-20 sm:w-24 sm:h-24 rounded-full object-cover border-4 border-white/30 shadow-md shrink-0">
                        <div>
                            <span class="px-3 py-1 bg-amber-400 text-amber-950 rounded-full text-[10px] font-black uppercase tracking-wider inline-block mb-2">
                                Status: <?= $participant['status'] ?? 'Aktif' ?>
                            </span>
                            <h1 class="text-2xl sm:text-3xl font-black tracking-tight"><?= htmlspecialchars($participant['full_name'] ?? 'Peserta') ?></h1>
                            <p class="text-blue-100 text-xs sm:text-sm mt-1">Persiapkan diri Anda untuk meraih karir global bersama LPK Kapibara.</p>
                        </div>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md border border-white/20 px-6 py-4 rounded-2xl text-center md:text-right shrink-0 w-full md:w-auto">
                        <p class="text-[10px] font-bold text-blue-200 uppercase tracking-widest">Credential ID Anda</p>
                        <p class="text-lg sm:text-xl font-black tracking-wider mt-0.5"><?= $participant['credential_code'] ?? '-' ?></p>
                    </div>
                </div>

                <!-- GRID INFO & KEUANGAN -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    
                    <!-- Ringkasan Keuangan (2 Kolom) -->
                    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-5 sm:p-6 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center space-x-3 mb-4">
                                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                                    <i class="fa-solid fa-wallet"></i>
                                </div>
                                <h3 class="text-base font-bold text-gray-800">Ringkasan Keuangan Pribadi</h3>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                                <div class="bg-blue-50/50 p-4 rounded-xl border border-blue-100">
                                    <p class="text-[10px] font-bold text-blue-500 uppercase">Pemasukan / Gaji</p>
                                    <p class="text-base sm:text-lg font-black text-blue-700 mt-1">Rp <?= number_format($inc_p, 0, ',', '.') ?></p>
                                </div>
                                <div class="bg-rose-50/50 p-4 rounded-xl border border-rose-100">
                                    <p class="text-[10px] font-bold text-rose-500 uppercase">Pengeluaran</p>
                                    <p class="text-base sm:text-lg font-black text-rose-700 mt-1">Rp <?= number_format($exp_p, 0, ',', '.') ?></p>
                                </div>
                                <div class="bg-emerald-50/50 p-4 rounded-xl border border-emerald-100">
                                    <p class="text-[10px] font-bold text-emerald-500 uppercase">Saldo Bersih</p>
                                    <p class="text-base sm:text-lg font-black text-emerald-700 mt-1">Rp <?= number_format($net_p, 0, ',', '.') ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="text-right">
                            <a href="my_finance.php" class="text-xs font-bold text-blue-600 hover:underline inline-flex items-center gap-1">
                                Lihat Detail Riwayat Keuangan <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Info Penempatan (1 Kolom) -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 sm:p-6">
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
                                <i class="fa-solid fa-plane-departure"></i>
                            </div>
                            <h3 class="text-base font-bold text-gray-800">Info Penempatan</h3>
                        </div>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between p-3 bg-gray-50 rounded-xl">
                                <span class="text-gray-500 text-xs">Negara Tujuan</span>
                                <span class="font-bold text-gray-800"><?= $participant['country_name'] ?? '-' ?></span>
                            </div>
                            <div class="flex justify-between p-3 bg-gray-50 rounded-xl">
                                <span class="text-gray-500 text-xs">Tempat Kerja</span>
                                <span class="font-bold text-gray-800"><?= $participant['workplace_name'] ?? 'Belum Ditentukan' ?></span>
                            </div>
                            <div class="flex justify-between p-3 bg-gray-50 rounded-xl">
                                <span class="text-gray-500 text-xs">Sponsor</span>
                                <span class="font-bold text-gray-800"><?= $participant['sponsor_name'] ?? 'Mandiri' ?></span>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- BAGIAN GALERI DOKUMEN & BERKAS SAYA -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 sm:p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold">
                                <i class="fa-solid fa-folder-open"></i>
                            </div>
                            <h3 class="text-base font-bold text-gray-800">Dokumen & Berkas Saya yang Terunggah</h3>
                        </div>
                        <a href="profile.php" class="text-xs font-bold bg-blue-50 text-blue-600 px-3 py-2 rounded-xl hover:bg-blue-100 transition">
                            <i class="fa-solid fa-upload mr-1"></i> Upload Berkas Baru
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                        <?php if (!empty($all_documents)): ?>
                            <?php foreach ($all_documents as $doc): 
                                $f_url = '../../assets/uploads/' . $doc['file_name'];
                            ?>
                                <div class="bg-gray-50 border border-gray-200 rounded-2xl p-4 flex flex-col justify-between">
                                    <div>
                                        <span class="px-2.5 py-1 bg-blue-100 text-blue-700 text-[10px] font-extrabold uppercase rounded-md">
                                            <?= htmlspecialchars($doc['photo_type'] ?? 'Dokumen') ?>
                                        </span>
                                        <p class="text-xs font-semibold text-gray-700 truncate mt-3"><?= htmlspecialchars($doc['file_name']) ?></p>
                                    </div>
                                    <div class="flex items-center justify-between mt-4 pt-3 border-t border-gray-200">
                                        <button @click="previewUrl = '<?= $f_url ?>'; showModal = true;" class="text-xs text-blue-600 font-bold hover:underline flex items-center">
                                            <i class="fa-solid fa-eye mr-1"></i> Preview
                                        </button>
                                        <a href="<?= $f_url ?>" download class="text-xs text-gray-500 hover:text-gray-700" title="Unduh">
                                            <i class="fa-solid fa-download"></i>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-span-full py-8 text-center text-gray-400 italic text-sm">
                                Belum ada dokumen atau foto yang diunggah. Silakan unggah melalui menu Profil & Dokumen.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- MODAL PRATINJAU / PREVIEW FOTO & PDF -->
    <div x-show="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4 backdrop-blur-sm" style="display: none;" @keydown.escape.window="showModal = false">
        <div class="relative max-w-3xl w-full bg-white rounded-3xl overflow-hidden shadow-2xl p-4" @click.away="showModal = false">
            <div class="flex justify-between items-center mb-3 pb-2 border-b">
                <h4 class="font-bold text-gray-800 text-sm">Pratinjau Berkas</h4>
                <button @click="showModal = false" class="text-gray-400 hover:text-rose-500 text-xl font-bold px-2">&times;</button>
            </div>
            <div class="flex justify-center bg-gray-900 rounded-2xl overflow-hidden h-[65vh] p-2">
                <template x-if="previewUrl.endsWith('.pdf')">
                    <iframe :src="previewUrl" class="w-full h-full rounded-xl bg-white"></iframe>
                </template>
                <template x-if="!previewUrl.endsWith('.pdf')">
                    <img :src="previewUrl" class="h-full w-auto object-contain rounded-xl">
                </template>
            </div>
        </div>
    </div>

</div>
</body>
</html>