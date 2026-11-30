<?php
// pages/admin/participant_detail.php
session_start();
require '../../config/middleware.php';
require '../../config/koneksi.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$query = "
    SELECT 
        p.*, 
        c.credential_code, 
        co.name as country_name, 
        s.name as sponsor_name,
        w.name as workplace_name
    FROM participants p
    LEFT JOIN credentials c ON p.credential_id = c.id
    LEFT JOIN countries co ON p.destination_country_id = co.id
    LEFT JOIN sponsors s ON p.sponsor_id = s.id
    LEFT JOIN workplaces w ON c.workplace_id = w.id
    WHERE p.id = ?
";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$data_detail = $stmt->get_result()->fetch_assoc();

if (!$data_detail) {
    echo "Data peserta tidak ditemukan!";
    exit();
}

$query_foto = "SELECT * FROM photos WHERE participant_id = ? AND photo_type = 'profile' ORDER BY id DESC LIMIT 1";
$stmt_f = $conn->prepare($query_foto);
$stmt_f->bind_param("i", $id);
$stmt_f->execute();
$foto_data = $stmt_f->get_result()->fetch_assoc();
$foto_path = $foto_data ? '../../assets/uploads/' . $foto_data['file_name'] : 'https://ui-avatars.com/api/?name=' . urlencode($data_detail['full_name']) . '&background=0D8ABC&color=fff&size=150';

$query_docs = "SELECT * FROM photos WHERE participant_id = ? AND photo_type != 'profile' ORDER BY id DESC";
$stmt_d = $conn->prepare($query_docs);
$stmt_d->bind_param("i", $id);
$stmt_d->execute();
$documents = $stmt_d->get_result();

// Data Keuangan hanya relevan jika user adalah Superadmin (opsional, tapi bagus untuk keamanan)
$inc_p = 0;
$exp_p = 0;
$transactions_data = [];

if (isset($_SESSION['role_id']) && $_SESSION['role_id'] == 1) {
    // INVERSI LOGIKA GAJI
    $q_p_fin = $conn->query("SELECT * FROM finance_transactions WHERE participant_id = $id ORDER BY created_at DESC");

    if ($q_p_fin && $q_p_fin->num_rows > 0) {
        while ($row = $q_p_fin->fetch_assoc()) {
            $category = strtolower($row['category']);
            $type = strtolower($row['type']);
            $amount = (float)$row['amount'];

            if ($type === 'expense' && $category === 'gaji') {
                $type_for_participant = 'income';
            } else {
                $type_for_participant = $type;
            }

            if ($type_for_participant === 'income') {
                $inc_p += $amount;
            } else {
                $exp_p += $amount;
            }

            $row['ui_type'] = $type_for_participant;
            $transactions_data[] = $row;
        }
    }
}
$net_p = $inc_p - $exp_p;

$page_title = "Detail Peserta - " . $data_detail['full_name'];
$page_header = "Rekam Jejak Peserta";
$active_menu = "peserta";

include '../../components/header.php';
?>

<!-- APP SHELL UTAMA dengan State Modal dan Sidebar Tergabung -->
<div x-data="{ mobileSidebar: false, activeTab: 'profil', previewUrl: '', showModal: false }" class="flex h-screen w-full overflow-hidden bg-gray-50">

    <!-- SIDEBAR DISINI -->
    <?php include '../../components/sidebar_admin.php'; ?>

    <!-- KONTEN KANAN -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">

        <?php include '../../components/navbar.php'; ?>

        <!-- AREA MAIN BISA DI-SCROLL -->
        <main class="flex-1 overflow-y-auto scroll-smooth">
            <div class="p-4 md:p-8 w-full max-w-7xl mx-auto pb-16">

                <?php if (isset($_GET['upload'])): ?>
                    <?php if ($_GET['upload'] == 'success'): ?>
                        <div class="bg-emerald-50 text-emerald-700 p-3 rounded-xl mb-4 text-sm font-medium border border-emerald-200 w-full">
                            <i class="fa-solid fa-circle-check mr-2"></i> Berkas berhasil diunggah!
                        </div>
                    <?php else: ?>
                        <div class="bg-rose-50 text-rose-700 p-3 rounded-xl mb-4 text-sm font-medium border border-rose-200 w-full">
                            <i class="fa-solid fa-circle-xmark mr-2"></i> Gagal mengunggah file.
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <!-- Header Profil Card -->
                <div class="bg-white rounded-2xl shadow-sm p-4 md:p-6 border border-gray-100 mb-6 flex flex-col md:flex-row items-center justify-between w-full">
                    <div class="flex flex-col md:flex-row items-center space-y-4 md:space-y-0 md:space-x-6 text-center md:text-left w-full md:w-auto">
                        <div class="relative group cursor-pointer shrink-0" @click="previewUrl = '<?= $foto_path ?>'; showModal = true;" title="Klik untuk lihat foto fullscreen">
                            <img src="<?= $foto_path ?>" alt="Foto" class="w-24 h-24 md:w-20 md:h-20 rounded-full object-cover border-2 border-blue-500 shadow group-hover:opacity-90">
                            <div class="absolute inset-0 flex items-center justify-center bg-black/40 rounded-full opacity-0 group-hover:opacity-100 transition text-white text-xs">
                                <i class="fa-solid fa-expand"></i>
                            </div>
                        </div>
                        <div>
                            <div class="flex flex-col md:flex-row items-center space-y-2 md:space-y-0 md:space-x-3">
                                <h1 class="text-xl md:text-2xl font-bold text-gray-800"><?= $data_detail['full_name'] ?></h1>
                                <span class="bg-emerald-50 text-emerald-600 px-3 py-0.5 rounded-full text-[10px] md:text-xs font-semibold"><?= $data_detail['status'] ?></span>
                            </div>
                            <p class="text-xs md:text-sm text-gray-500 mt-1">NIK: <?= $data_detail['nik'] ?? '-' ?> | Asal: <?= $data_detail['origin_city'] ?? '-' ?></p>
                        </div>
                    </div>
                    <div class="mt-4 md:mt-0 flex flex-col items-center md:items-end w-full md:w-auto gap-3">
                        <div class="bg-blue-50 border border-blue-100 px-5 py-3 rounded-xl text-center w-full">
                            <p class="text-[10px] md:text-xs text-blue-500 uppercase tracking-wider font-semibold">Credential ID</p>
                            <p class="text-lg md:text-xl font-black text-blue-700 tracking-wider mt-0.5"><?= $data_detail['credential_code'] ?? 'Belum ada' ?></p>
                        </div>
                        <a href="edit_participant.php?id=<?= $id ?>" class="w-full bg-amber-500 hover:bg-amber-600 text-white text-xs md:text-sm font-bold px-4 py-2.5 rounded-xl shadow-sm transition text-center flex justify-center items-center">
                            <i class="fa-solid fa-pen-to-square mr-2"></i> Edit Data Peserta
                        </a>
                    </div>
                </div>

                <!-- TAB NAVIGASI -->
                <div class="flex flex-nowrap overflow-x-auto md:flex-wrap gap-2 border-b border-gray-200 pb-3 mb-6 w-full hide-scrollbar">
                    <button @click="activeTab = 'profil'" :class="activeTab === 'profil' ? 'bg-blue-600 text-white shadow' : 'bg-white text-gray-600 hover:bg-gray-100'" class="whitespace-nowrap px-4 py-2 rounded-lg font-semibold text-xs md:text-sm transition">Profil</button>
                    <button @click="activeTab = 'credential'" :class="activeTab === 'credential' ? 'bg-blue-600 text-white shadow' : 'bg-white text-gray-600 hover:bg-gray-100'" class="whitespace-nowrap px-4 py-2 rounded-lg font-semibold text-xs md:text-sm transition">Credential</button>
                    <button @click="activeTab = 'dokumen'" :class="activeTab === 'dokumen' ? 'bg-blue-600 text-white shadow' : 'bg-white text-gray-600 hover:bg-gray-100'" class="whitespace-nowrap px-4 py-2 rounded-lg font-semibold text-xs md:text-sm transition">Foto & Dokumen</button>
                    
                    <!-- TAB REKAM JEJAK KEUANGAN HANYA UNTUK SUPERADMIN -->
                    <?php if (isset($_SESSION['role_id']) && $_SESSION['role_id'] == 1): ?>
                        <button @click="activeTab = 'keuangan'" :class="activeTab === 'keuangan' ? 'bg-blue-600 text-white shadow' : 'bg-white text-gray-600 hover:bg-gray-100'" class="whitespace-nowrap px-4 py-2 rounded-lg font-semibold text-xs md:text-sm transition">Rekam Jejak Keuangan</button>
                    <?php endif; ?>
                </div>

                <!-- TAB: PROFIL -->
                <div x-show="activeTab === 'profil'" class="bg-white rounded-xl shadow-sm p-4 md:p-6 border border-gray-100 w-full" x-transition>
                    <h3 class="text-sm md:text-base font-bold text-gray-800 mb-4"><i class="fa-solid fa-user text-blue-500 mr-2"></i> Informasi Biodata</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6 text-sm">
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-400 text-[10px] md:text-xs font-bold uppercase block">Tempat / Tanggal Lahir</span>
                            <span class="font-bold text-gray-800 text-sm md:text-base mt-1 block"><?= $data_detail['birth_place'] ?>, <?= $data_detail['birth_date'] ?></span>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-400 text-[10px] md:text-xs font-bold uppercase block">No Telepon</span>
                            <span class="font-bold text-gray-800 text-sm md:text-base mt-1 block"><?= $data_detail['phone'] ?></span>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-lg md:col-span-2">
                            <span class="text-gray-400 text-[10px] md:text-xs font-bold uppercase block">Alamat Domisili</span>
                            <span class="font-bold text-gray-800 text-sm md:text-base mt-1 block"><?= $data_detail['address'] ?></span>
                        </div>
                    </div>
                </div>

                <!-- TAB: CREDENTIAL -->
                <div x-show="activeTab === 'credential'" class="bg-white rounded-xl shadow-sm p-4 md:p-6 border border-gray-100 w-full" style="display: none;" x-transition>
                    <h3 class="text-sm md:text-base font-bold text-gray-800 mb-4"><i class="fa-solid fa-id-card text-blue-500 mr-2"></i> Penempatan Kerja</h3>
                    <div class="space-y-3 w-full md:max-w-lg text-sm">
                        <div class="flex flex-col md:flex-row md:justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-500 text-xs md:text-sm font-medium mb-1 md:mb-0">Negara Tujuan</span>
                            <span class="font-bold text-gray-800 text-sm"><?= $data_detail['country_name'] ?></span>
                        </div>
                        <div class="flex flex-col md:flex-row md:justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-500 text-xs md:text-sm font-medium mb-1 md:mb-0">Tempat Kerja</span>
                            <span class="font-bold text-gray-800 text-sm"><?= $data_detail['workplace_name'] ?? 'Belum Ada Penempatan (00)' ?></span>
                        </div>
                        <div class="flex flex-col md:flex-row md:justify-between p-3 bg-gray-50 rounded-lg">
                            <span class="text-gray-500 text-xs md:text-sm font-medium mb-1 md:mb-0">Sponsor</span>
                            <span class="font-bold text-gray-800 text-sm"><?= $data_detail['sponsor_name'] ?? 'Mandiri (00)' ?></span>
                        </div>
                    </div>
                </div>

                <!-- TAB: FOTO & DOKUMEN -->
                <div x-show="activeTab === 'dokumen'" class="space-y-6 w-full" style="display: none;" x-transition>
                    <div class="bg-white rounded-xl shadow-sm p-4 md:p-6 border border-gray-100 w-full">
                        <h3 class="text-sm md:text-base font-bold text-gray-800 mb-4"><i class="fa-solid fa-cloud-arrow-up text-blue-500 mr-2"></i> Unggah Berkas Baru</h3>
                        <form action="../../actions/upload_document.php" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                            <input type="hidden" name="participant_id" value="<?= $id ?>">
                            <div>
                                <label class="block text-[10px] md:text-xs font-bold text-gray-500 uppercase mb-1">Pilih File</label>
                                <input type="file" name="document_file" class="w-full text-xs text-gray-500 file:mr-2 file:py-2 file:px-3 file:rounded-lg file:border-0 file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" required>
                            </div>
                            <div>
                                <label class="block text-[10px] md:text-xs font-bold text-gray-500 uppercase mb-1">Tipe Berkas</label>
                                <select name="photo_type" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm">
                                    <option value="profile">Foto Profil</option>
                                    <option value="ktp">Scan KTP / KK</option>
                                    <option value="sertifikat">Sertifikat Pelatihan</option>
                                </select>
                            </div>
                            <button type="submit" class="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold px-4 py-2.5 rounded-lg shadow transition">
                                <i class="fa-solid fa-upload mr-1"></i> Unggah
                            </button>
                        </form>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-4 md:p-6 border border-gray-100 w-full">
                        <h3 class="text-sm md:text-base font-bold text-gray-800 mb-4"><i class="fa-solid fa-folder-open text-blue-500 mr-2"></i> Daftar Dokumen Pendukung</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                            <?php if ($documents->num_rows > 0): ?>
                                <?php while ($doc = $documents->fetch_assoc()):
                                    $file_url = '../../assets/uploads/' . $doc['file_name'];
                                ?>
                                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 flex flex-col justify-between">
                                        <div>
                                            <span class="bg-blue-100 text-blue-700 text-[10px] font-bold px-2 py-0.5 rounded uppercase"><?= $doc['photo_type'] ?></span>
                                            <p class="text-xs md:text-sm font-semibold text-gray-800 truncate mt-2"><?= $doc['file_name'] ?></p>
                                        </div>
                                        <div class="flex items-center justify-between mt-4 pt-3 border-t border-gray-200">
                                            <button @click="previewUrl = '<?= $file_url ?>'; showModal = true;" class="text-xs text-blue-600 font-bold hover:underline flex items-center">
                                                <i class="fa-solid fa-eye mr-1"></i> Preview
                                            </button>
                                            <a href="<?= $file_url ?>" download class="text-xs text-gray-500 hover:text-gray-700" title="Unduh">
                                                <i class="fa-solid fa-download"></i>
                                            </a>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <p class="text-xs md:text-sm text-gray-400 col-span-full italic">Belum ada dokumen pendukung yang diunggah.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- TAB: REKAM JEJAK KEUANGAN (HANYA UNTUK SUPERADMIN) -->
                <?php if (isset($_SESSION['role_id']) && $_SESSION['role_id'] == 1): ?>
                    <div x-show="activeTab === 'keuangan'" class="bg-white rounded-xl shadow-sm p-4 md:p-6 border border-gray-100 w-full" style="display: none;" x-transition>
                        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-2">
                            <h3 class="text-sm md:text-base font-bold text-gray-800">
                                <i class="fa-solid fa-wallet text-emerald-600 mr-2"></i> Rekam Jejak Keuangan
                            </h3>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 md:gap-4 mb-6">
                            <div class="bg-blue-50/50 p-3 md:p-4 rounded-xl border border-blue-100 flex items-center justify-between">
                                <div>
                                    <p class="text-[10px] font-bold text-blue-500 uppercase tracking-wider">Pemasukan</p>
                                    <h4 class="text-sm md:text-lg font-black text-blue-700 mt-0.5 md:mt-1">Rp <?= number_format($inc_p, 0, ',', '.') ?></h4>
                                </div>
                                <div class="w-8 h-8 md:w-10 md:h-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center shrink-0"><i class="fa-solid fa-arrow-trend-up text-xs md:text-base"></i></div>
                            </div>
                            <div class="bg-rose-50/50 p-3 md:p-4 rounded-xl border border-rose-100 flex items-center justify-between">
                                <div>
                                    <p class="text-[10px] font-bold text-rose-500 uppercase tracking-wider">Pengeluaran</p>
                                    <h4 class="text-sm md:text-lg font-black text-rose-700 mt-0.5 md:mt-1">Rp <?= number_format($exp_p, 0, ',', '.') ?></h4>
                                </div>
                                <div class="w-8 h-8 md:w-10 md:h-10 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center shrink-0"><i class="fa-solid fa-arrow-trend-down text-xs md:text-base"></i></div>
                            </div>
                            <div class="bg-emerald-50/50 p-3 md:p-4 rounded-xl border border-emerald-100 flex items-center justify-between">
                                <div>
                                    <p class="text-[10px] font-bold text-emerald-500 uppercase tracking-wider">Saldo Bersih</p>
                                    <h4 class="text-sm md:text-lg font-black text-emerald-700 mt-0.5 md:mt-1">Rp <?= number_format($net_p, 0, ',', '.') ?></h4>
                                </div>
                                <div class="w-8 h-8 md:w-10 md:h-10 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center shrink-0"><i class="fa-solid fa-scale-balanced text-xs md:text-base"></i></div>
                            </div>
                        </div>

                        <div class="overflow-x-auto w-full -mx-4 md:mx-0 px-4 md:px-0">
                            <table class="w-full text-left text-xs md:text-sm whitespace-nowrap md:whitespace-normal">
                                <thead class="bg-gray-50 text-gray-500 uppercase text-[10px] md:text-xs">
                                    <tr>
                                        <th class="p-2 md:p-3">Tanggal</th>
                                        <th class="p-2 md:p-3">Bank</th>
                                        <th class="p-2 md:p-3">Kategori</th>
                                        <th class="p-2 md:p-3">Nominal</th>
                                        <th class="p-2 md:p-3 hidden sm:table-cell">Keterangan</th>
                                        <th class="p-2 md:p-3 text-center">Aksi / Bukti</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <?php if (!empty($transactions_data)): ?>
                                        <?php foreach ($transactions_data as $tf): ?>
                                            <tr class="hover:bg-gray-50/50">
                                                <td class="p-2 md:p-3 text-gray-500 text-[10px] md:text-xs"><?= date('d/m/Y', strtotime($tf['created_at'])) ?></td>
                                                <td class="p-2 md:p-3">
                                                    <span class="bg-blue-100 text-blue-700 text-[10px] font-bold px-2 py-0.5 rounded"><?= $tf['bank_source'] ?? 'BCA' ?></span>
                                                </td>
                                                <td class="p-2 md:p-3 font-semibold text-gray-800 capitalize"><?= htmlspecialchars($tf['category']) ?></td>
                                                <td class="p-2 md:p-3 font-bold <?= $tf['ui_type'] == 'income' ? 'text-emerald-600' : 'text-rose-600' ?>">
                                                    <?= $tf['ui_type'] == 'income' ? '+ ' : '- ' ?> Rp <?= number_format($tf['amount'], 0, ',', '.') ?>
                                                </td>
                                                <td class="p-2 md:p-3 text-gray-600 text-[10px] md:text-xs hidden sm:table-cell max-w-[100px] truncate"><?= htmlspecialchars($tf['description']) ?: '-' ?></td>

                                                <!-- KOLOM AKSI: LIHAT BUKTI, EDIT (SUPERADMIN), DAN HAPUS -->
                                                <td class="p-2 md:p-3 text-center flex flex-col md:flex-row items-center justify-center gap-2">
                                                    <?php if ($tf['proof_file']): ?>
                                                        <button @click="previewUrl = '../../assets/uploads/<?= $tf['proof_file'] ?>'; showModal = true;" class="text-[10px] md:text-xs bg-blue-50 text-blue-600 px-2 md:px-3 py-1.5 rounded-lg font-bold hover:bg-blue-100 transition">
                                                            Lihat Bukti
                                                        </button>
                                                    <?php else: ?>
                                                        <span class="text-[10px] text-gray-400 italic px-2">Tanpa Bukti</span>
                                                    <?php endif; ?>

                                                    <!-- TOMBOL EDIT KHUSUS SUPERADMIN (ROLE 1) -->
                                                    <?php if (isset($_SESSION['role_id']) && $_SESSION['role_id'] == 1): ?>
                                                        <a href="edit_transaction.php?id=<?= $tf['id'] ?>" class="text-[10px] md:text-xs bg-amber-50 text-amber-600 px-2 md:px-3 py-1.5 rounded-lg font-bold hover:bg-amber-100 transition" title="Edit Transaksi (Superadmin)">
                                                            <i class="fa-solid fa-pen-to-square"></i>
                                                        </a>

                                                        <a href="../../actions/delete_transaction.php?id=<?= $tf['id'] ?>&pid=<?= $id ?>" onclick="return confirm('Yakin ingin menghapus riwayat transaksi ini secara permanen?');" class="text-[10px] md:text-xs bg-rose-50 text-rose-600 px-2 md:px-3 py-1.5 rounded-lg font-bold hover:bg-rose-100 transition">
                                                            <i class="fa-solid fa-trash"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center py-6 text-gray-400 italic text-xs md:text-sm">Belum ada catatan transaksi keuangan atas nama peserta ini.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- MODAL FULLSCREEN -->
                <div x-show="showModal" class="fixed inset-0 z-[60] flex items-center justify-center bg-black/80 p-4" style="display: none;" @keydown.escape.window="showModal = false">
                    <div class="relative max-w-4xl w-full bg-white rounded-2xl overflow-hidden shadow-2xl p-3 md:p-4" @click.away="showModal = false">
                        <div class="flex justify-between items-center mb-3 pb-2 border-b">
                            <h4 class="font-bold text-gray-800 text-xs md:text-sm">Pratinjau Berkas</h4>
                            <button @click="showModal = false" class="text-gray-400 hover:text-red-500 text-xl leading-none font-bold px-2">&times;</button>
                        </div>
                        <div class="flex justify-center bg-gray-900 rounded-xl overflow-hidden h-[60vh] md:h-[75vh] p-2">
                            <template x-if="previewUrl.endsWith('.pdf')">
                                <iframe :src="previewUrl" class="w-full h-full rounded-lg bg-white"></iframe>
                            </template>
                            <template x-if="!previewUrl.endsWith('.pdf')">
                                <img :src="previewUrl" class="h-full w-auto object-contain rounded-lg">
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <style>
                .hide-scrollbar::-webkit-scrollbar {
                    display: none;
                }

                .hide-scrollbar {
                    -ms-overflow-style: none;
                    scrollbar-width: none;
                }
            </style>
        </main>
    </div>
</div>
</body>
</html>