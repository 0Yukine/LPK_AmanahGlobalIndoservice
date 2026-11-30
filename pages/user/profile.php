<?php
// pages/user/profile.php
session_start();
require '../../config/middleware.php';
require '../../config/koneksi.php';

$user_id = $_SESSION['user_id'] ?? 0;

// Ambil data peserta yang sedang login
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
if ($pid > 0) {
    $q_foto = $conn->query("SELECT file_name FROM photos WHERE participant_id = $pid AND photo_type = 'profile' ORDER BY id DESC LIMIT 1");
    if ($q_foto && $q_foto->num_rows > 0) {
        $f_data = $q_foto->fetch_assoc();
        $foto_path = '../../assets/uploads/' . $f_data['file_name'];
    }
}

$page_title = "Profil & Dokumen Saya - LPK Kapibara";
$page_header = "Kelola Data Diri & Keamanan Akun";
$active_menu = "profile";

include '../../components/header.php';
?>

<!-- APP SHELL UTAMA -->
<div x-data="{ mobileSidebar: false }" class="flex h-screen w-full overflow-hidden bg-gray-50">
    
    <!-- SIDEBAR USER -->
    <?php include '../../components/sidebar_user.php'; ?>

    <!-- KONTEN KANAN -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        
        <!-- NAVBAR USER -->
        <?php include '../../components/navbar.php'; ?>

        <!-- AREA UTAMA DENGAN SCROLL -->
        <main class="flex-1 overflow-y-auto scroll-smooth">
            <div class="w-full max-w-4xl mx-auto px-3 py-4 sm:px-6 lg:px-8 pb-16">
                
                <!-- Notifikasi Status -->
                <?php if(isset($_GET['status'])): ?>
                    <?php if($_GET['status'] == 'success'): ?>
                        <div class="bg-emerald-50 text-emerald-700 p-4 rounded-xl mb-5 text-sm font-medium border border-emerald-200 flex items-center shadow-sm">
                            <i class="fa-solid fa-circle-check mr-2 text-lg"></i> Perubahan profil dan keamanan berhasil disimpan!
                        </div>
                    <?php elseif($_GET['status'] == 'error_auth'): ?>
                        <div class="bg-rose-50 text-rose-700 p-4 rounded-xl mb-5 text-sm font-medium border border-rose-200 flex items-center shadow-sm">
                            <i class="fa-solid fa-triangle-exclamation mr-2 text-lg"></i> Password saat ini salah! Perubahan ditolak.
                        </div>
                    <?php elseif($_GET['status'] == 'error_match'): ?>
                        <div class="bg-amber-50 text-amber-700 p-4 rounded-xl mb-5 text-sm font-medium border border-amber-200 flex items-center shadow-sm">
                            <i class="fa-solid fa-triangle-exclamation mr-2 text-lg"></i> Konfirmasi password baru tidak cocok.
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 sm:p-8">
                    
                    <!-- KARTU HEADER DENGAN FOTO PROFIL -->
                    <div class="flex flex-col sm:flex-row items-center gap-5 pb-6 mb-6 border-b border-gray-100 text-center sm:text-left">
                        <img src="<?= $foto_path ?>" alt="Foto Profil" class="w-20 h-20 sm:w-24 sm:h-24 rounded-full object-cover border-2 border-blue-500 shadow-sm shrink-0">
                        <div>
                            <h2 class="text-lg sm:text-xl font-extrabold text-gray-800"><?= htmlspecialchars($participant['full_name'] ?? '') ?></h2>
                            <p class="text-xs text-gray-500 mt-1">Credential ID Anda: <strong class="text-blue-600"><?= $participant['credential_code'] ?? '-' ?></strong> (Tidak dapat diubah).</p>
                        </div>
                    </div>

                    <form action="../../actions/update_user_profile.php" method="POST" enctype="multipart/form-data" class="space-y-6">
                        
                        <!-- Informasi Biodata -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Nama Lengkap (Read-only)</label>
                                <input type="text" value="<?= htmlspecialchars($participant['full_name'] ?? '') ?>" class="w-full px-4 py-2.5 bg-gray-100 border border-gray-200 rounded-xl text-sm text-gray-600 cursor-not-allowed" disabled>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Nomor HP / WhatsApp</label>
                                <input type="text" name="phone" value="<?= htmlspecialchars($participant['phone'] ?? '') ?>" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Asal Kota</label>
                                <input type="text" name="origin_city" value="<?= htmlspecialchars($participant['origin_city'] ?? '') ?>" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Alamat Lengkap</label>
                                <input type="text" name="address" value="<?= htmlspecialchars($participant['address'] ?? '') ?>" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-blue-500">
                            </div>
                        </div>

                        <hr class="border-gray-100">

                        <!-- Bagian Ganti Password (Opsional) -->
                        <div class="bg-purple-50/50 p-4 sm:p-5 rounded-2xl border border-purple-100 space-y-4">
                            <h3 class="text-sm font-bold text-purple-900 flex items-center">
                                <i class="fa-solid fa-key mr-2"></i> Ganti Password Akun (Opsional)
                            </h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Password Baru</label>
                                    <input type="password" name="new_password" placeholder="Kosongkan jika tidak ingin mengubah" class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-purple-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Konfirmasi Password Baru</label>
                                    <input type="password" name="confirm_password" placeholder="Ulangi password baru" class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-purple-500">
                                </div>
                            </div>
                        </div>

                        <!-- Bagian Unggah Berkas Mandiri -->
                        <div class="bg-blue-50/50 p-4 sm:p-5 rounded-2xl border border-blue-100 space-y-4">
                            <h3 class="text-sm font-bold text-blue-900 flex items-center">
                                <i class="fa-solid fa-cloud-arrow-up mr-2"></i> Unggah Dokumen / Sertifikat / Foto Mandiri
                            </h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Tipe Berkas</label>
                                    <select name="document_type" class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-blue-500">
                                        <option value="profile">Foto Profil</option>
                                        <option value="ktp">Scan KTP / KK</option>
                                        <option value="sertifikat">Sertifikat Pelatihan</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Pilih File (JPG, PNG, PDF)</label>
                                    <input type="file" name="document_file" class="w-full text-xs text-gray-500 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-blue-600 file:text-white file:font-semibold">
                                </div>
                            </div>
                        </div>

                        <hr class="border-gray-100">

                        <!-- Wajib Masukkan Password Saat Ini untuk Otorisasi -->
                        <div class="bg-amber-50/60 p-4 sm:p-5 rounded-2xl border border-amber-200">
                            <label class="block text-xs font-extrabold text-amber-900 uppercase mb-1">
                                <i class="fa-solid fa-lock text-amber-600 mr-1"></i> Masukkan Password Saat Ini (Wajib untuk menyimpan perubahan)
                            </label>
                            <input type="password" name="current_password" placeholder="Masukkan password akun Anda saat ini..." class="w-full sm:w-1/2 px-4 py-2.5 bg-white border border-amber-300 rounded-xl text-sm focus:outline-none focus:border-amber-600" required>
                        </div>

                        <div class="flex justify-end pt-2">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3 rounded-xl shadow-md transition text-sm flex items-center space-x-2">
                                <i class="fa-solid fa-floppy-disk"></i>
                                <span>Simpan & Perbarui Profil</span>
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