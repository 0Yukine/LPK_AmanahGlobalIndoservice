<?php
// pages/admin/add_participant.php
session_start();
require '../../config/middleware.php';
require '../../config/koneksi.php';

$countries = $conn->query("SELECT * FROM countries");
$sponsors = $conn->query("SELECT * FROM sponsors");
$workplaces = $conn->query("SELECT * FROM workplaces ORDER BY id ASC");

$page_title = "Tambah Peserta - LPK Kapibara";
$page_header = "Formulir Pendaftaran Peserta Baru";
$active_menu = "tambah_peserta";

include '../../components/header.php';
?>

<!-- APP SHELL UTAMA -->
<div x-data="{ mobileSidebar: false }" class="flex h-screen w-full overflow-hidden bg-gray-50">
    
    <!-- SIDEBAR DISINI -->
    <?php include '../../components/sidebar_admin.php'; ?>

    <!-- KONTEN KANAN -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        
        <?php include '../../components/navbar.php'; ?>

        <!-- AREA MAIN BISA DI-SCROLL -->
        <main class="flex-1 overflow-y-auto scroll-smooth">
            <div class="w-full max-w-4xl mx-auto px-3 py-4 sm:px-6 md:px-8 md:py-7 pb-20">

                <?php if (isset($_GET['status'])): ?>
                    <?php if ($_GET['status'] == 'success'): ?>
                        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-5 text-sm font-medium">
                            <i class="fa-solid fa-circle-check mr-2"></i> Peserta baru berhasil ditambahkan dan Credential ID otomatis telah digenerate!
                        </div>
                    <?php else: ?>
                        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl mb-5 text-sm font-medium">
                            <i class="fa-solid fa-circle-xmark mr-2"></i> Gagal menyimpan data peserta. Silakan coba lagi.
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6 md:p-8">
                    <h2 class="text-base sm:text-lg font-bold text-gray-800 mb-5 flex items-center">
                        <i class="fa-solid fa-user-plus text-blue-600 mr-2"></i> Input Biodata & Kredensial Peserta
                    </h2>

                    <form action="../../actions/save_participant.php" method="POST" class="space-y-5">

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap Peserta</label>
                                <input type="text" name="full_name" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500" placeholder="Contoh: Budi Santoso" required>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">NIK (Nomor Induk Kependudukan)</label>
                                <input type="text" name="nik" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500" placeholder="3374xxxxxx">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Tempat Lahir</label>
                                <input type="text" name="birth_place" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500" placeholder="Semarang">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Lahir</label>
                                <input type="date" name="birth_date" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Asal Kota</label>
                                <input type="text" name="origin_city" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500" placeholder="Semarang">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">No HP / WhatsApp</label>
                                <input type="text" name="phone" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500" placeholder="08123456789">
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Tujuan Negara</label>
                                <select name="destination_country_id" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500" required>
                                    <option value="">Pilih Negara Tujuan</option>
                                    <?php
                                    $countries_list = $conn->query("SELECT * FROM countries");
                                    while ($c = $countries_list->fetch_assoc()):
                                    ?>
                                        <option value="<?= $c['id'] ?>"><?= $c['name'] ?> (<?= $c['code'] ?>)</option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Tempat Kerja / Pabrik</label>
                                <select name="workplace_id" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500" required>
                                    <option value="0">-- Belum Ada Penempatan (Kode ID: 00) --</option>
                                    <?php
                                    $workplaces_list = $conn->query("SELECT * FROM workplaces ORDER BY id ASC");
                                    while ($w = $workplaces_list->fetch_assoc()):
                                    ?>
                                        <option value="<?= $w['id'] ?>"><?= $w['name'] ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Sponsor / Agen</label>
                                <select name="sponsor_id" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500" required>
                                    <option value="0">-- Tanpa Sponsor / Mandiri (Kode ID: 00) --</option>
                                    <?php
                                    $sponsors_list = $conn->query("SELECT * FROM sponsors");
                                    while ($s = $sponsors_list->fetch_assoc()):
                                    ?>
                                        <option value="<?= $s['id'] ?>"><?= $s['name'] ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat Lengkap</label>
                            <textarea name="address" rows="2" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500" placeholder="Alamat domisili peserta..."></textarea>
                        </div>

                        <div class="flex justify-end pt-4">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3 rounded-xl shadow transition flex items-center space-x-2 text-sm">
                                <i class="fa-solid fa-floppy-disk"></i>
                                <span>Simpan Peserta & Generate ID</span>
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