<?php
// pages/admin/edit_participant.php
session_start();
require '../../config/middleware.php';
require '../../config/koneksi.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$stmt = $conn->prepare("SELECT * FROM participants WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$participant = $stmt->get_result()->fetch_assoc();

if (!$participant) {
    echo "Data peserta tidak ditemukan!";
    exit();
}

$countries = $conn->query("SELECT * FROM countries");
$sponsors = $conn->query("SELECT * FROM sponsors");
$workplaces = $conn->query("SELECT * FROM workplaces ORDER BY id ASC");

$page_title = "Edit Peserta - LPK Kapibara";
$page_header = "Edit Biodata Peserta";
$active_menu = "peserta";

include '../../components/header.php';
?>

<!-- APP SHELL UTAMA (Perbaikan State Mobile Sidebar & Layout Sejajar) -->
<div x-data="{ mobileSidebar: false }" class="flex h-screen w-full overflow-hidden bg-gray-50">
    
    <!-- SIDEBAR ADMIN -->
    <?php include '../../components/sidebar_admin.php'; ?>

    <!-- KONTEN KANAN -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        
        <!-- NAVBAR ADMIN -->
        <?php include '../../components/navbar.php'; ?>

        <!-- AREA UTAMA DENGAN SCROLL -->
        <main class="flex-1 overflow-y-auto scroll-smooth">
            <div class="w-full max-w-4xl mx-auto px-3 py-4 sm:px-6 md:px-8 md:py-7 pb-20">

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6 md:p-8">
                    <h2 class="text-base sm:text-lg font-bold text-gray-800 mb-5 flex items-center">
                        <i class="fa-solid fa-pen-to-square text-amber-500 mr-2"></i> Perbarui Biodata & Kredensial Peserta
                    </h2>

                    <form action="../../actions/update_participant.php" method="POST" class="space-y-5">
                        <input type="hidden" name="id" value="<?= $participant['id'] ?>">

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap Peserta</label>
                                <input type="text" name="full_name" value="<?= htmlspecialchars($participant['full_name']) ?>" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500" required>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">NIK (Nomor Induk Kependudukan)</label>
                                <input type="text" name="nik" value="<?= htmlspecialchars($participant['nik'] ?? '') ?>" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Tempat Lahir</label>
                                <input type="text" name="birth_place" value="<?= htmlspecialchars($participant['birth_place'] ?? '') ?>" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Lahir</label>
                                <input type="date" name="birth_date" value="<?= $participant['birth_date'] ?? '' ?>" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Asal Kota</label>
                                <input type="text" name="origin_city" value="<?= htmlspecialchars($participant['origin_city'] ?? '') ?>" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">No HP / WhatsApp</label>
                                <input type="text" name="phone" value="<?= htmlspecialchars($participant['phone'] ?? '') ?>" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Tujuan Negara</label>
                                <select name="destination_country_id" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500" required>
                                    <option value="">Pilih Negara Tujuan</option>
                                    <?php 
                                    $countries->data_seek(0);
                                    while ($c = $countries->fetch_assoc()): 
                                    ?>
                                        <option value="<?= $c['id'] ?>" <?= $participant['destination_country_id'] == $c['id'] ? 'selected' : '' ?>><?= $c['name'] ?> (<?= $c['code'] ?>)</option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Tempat Kerja / Pabrik</label>
                                <select name="workplace_id" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500" required>
                                    <option value="0">-- Belum Ada Penempatan (Kode ID: 00) --</option>
                                    <?php 
                                    while ($w = $workplaces->fetch_assoc()): 
                                    ?>
                                        <option value="<?= $w['id'] ?>" <?= ($participant['workplace_id'] ?? 0) == $w['id'] ? 'selected' : '' ?>><?= $w['name'] ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Sponsor / Agen</label>
                                <select name="sponsor_id" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500" required>
                                    <option value="0">-- Tanpa Sponsor / Mandiri (Kode ID: 00) --</option>
                                    <?php 
                                    while ($s = $sponsors->fetch_assoc()): 
                                    ?>
                                        <option value="<?= $s['id'] ?>" <?= ($participant['sponsor_id'] ?? 0) == $s['id'] ? 'selected' : '' ?>><?= $s['name'] ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat Lengkap</label>
                            <textarea name="address" rows="2" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500"><?= htmlspecialchars($participant['address'] ?? '') ?></textarea>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-4">
                            <a href="participant_detail.php?id=<?= $id ?>" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold px-5 py-2.5 rounded-xl text-sm transition">Batal</a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-2.5 rounded-xl shadow transition flex items-center space-x-2 text-sm">
                                <i class="fa-solid fa-floppy-disk"></i>
                                <span>Simpan Perubahan</span>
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