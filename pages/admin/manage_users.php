<?php
// pages/admin/manage_users.php
session_start();
require '../../config/middleware.php';
require '../../config/koneksi.php';

// PROTEKSI GANDA: Pastikan hanya Superadmin (Role 1)
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    header("Location: dashboard.php?error=restricted_access");
    exit();
}

$sql = "
    SELECT u.*, p.full_name 
    FROM users u 
    LEFT JOIN participants p ON u.participant_id = p.id 
    ORDER BY u.role_id ASC, u.id DESC
";
$users = $conn->query($sql);

$page_title = "Manajemen Akun - LPK Kapibara";
$page_header = "Daftar Seluruh Akun Sistem";
$active_menu = "manage_users";

include '../../components/header.php';
?>

<div x-data="{ mobileSidebar: false }" class="flex h-screen w-full overflow-hidden bg-gray-50">
    <?php include '../../components/sidebar_admin.php'; ?>
    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        <?php include '../../components/navbar.php'; ?>

        <main class="flex-1 overflow-y-auto scroll-smooth">
            <div class="w-full max-w-7xl mx-auto px-3 py-4 sm:px-6 lg:px-8 pb-16">
                
                <!-- Notifikasi Reset Password -->
                <?php if(isset($_GET['msg']) && $_GET['msg'] == 'pw_reset'): ?>
                    <div class="bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded-xl mb-6 flex items-center shadow-sm text-sm font-medium">
                        <i class="fa-solid fa-key mr-2"></i> Password akun berhasil di-reset ke bawaan (123456).
                    </div>
                <?php endif; ?>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6 mb-6">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
                        <div>
                            <h2 class="text-lg font-bold text-gray-800 flex items-center">
                                <i class="fa-solid fa-users-gear text-blue-600 mr-2"></i> Kelola Seluruh Akun Sistem
                            </h2>
                            <p class="text-xs sm:text-sm text-gray-500 mt-1">Daftar semua pengguna yang memiliki hak akses login beserta kontrol keamanan.</p>
                        </div>
                        <a href="add_admin.php" class="bg-purple-600 hover:bg-purple-700 text-white font-bold px-4 py-2.5 rounded-xl text-xs sm:text-sm shadow transition flex items-center gap-2">
                            <i class="fa-solid fa-user-plus"></i> Tambah Admin Baru
                        </a>
                    </div>

                    <!-- TABEL DATA AKUN -->
                    <div class="overflow-x-auto w-full">
                        <table class="w-full text-left text-xs sm:text-sm whitespace-nowrap">
                            <thead class="bg-gray-50 text-gray-500 uppercase text-[10px] sm:text-xs">
                                <tr>
                                    <th class="p-4">Username / Kredensial</th>
                                    <th class="p-4">Role Akses</th>
                                    <th class="p-4">Terhubung Ke</th>
                                    <th class="p-4 text-center">Keamanan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php if ($users && $users->num_rows > 0): ?>
                                    <?php while($row = $users->fetch_assoc()): ?>
                                        <tr class="hover:bg-gray-50/50 transition-colors">
                                            <td class="p-4">
                                                <div class="font-bold text-gray-800 text-sm"><?= htmlspecialchars($row['username']) ?></div>
                                                <div class="text-[10px] text-gray-500 mt-0.5">Sandi default: 123456</div>
                                            </td>
                                            <td class="p-4">
                                                <?php 
                                                    $role_bg = 'bg-gray-100 text-gray-700';
                                                    if ($row['role_id'] == 1) $role_bg = 'bg-blue-100 text-blue-700 border border-blue-200';
                                                    if ($row['role_id'] == 2) $role_bg = 'bg-purple-100 text-purple-700 border border-purple-200';
                                                    if ($row['role_id'] == 3) $role_bg = 'bg-emerald-100 text-emerald-700 border border-emerald-200';
                                                ?>
                                                <span class="px-3 py-1 rounded-full text-[10px] sm:text-xs font-black uppercase tracking-wider <?= $role_bg ?>">
                                                    <?php 
                                                        if ($row['role_id'] == 1) echo '<i class="fa-solid fa-chess-king mr-1"></i> Superadmin';
                                                        elseif ($row['role_id'] == 2) echo '<i class="fa-solid fa-user-shield mr-1"></i> Admin';
                                                        elseif ($row['role_id'] == 3) echo '<i class="fa-solid fa-user-graduate mr-1"></i> Peserta';
                                                    ?>
                                                </span>
                                            </td>
                                            <td class="p-4 text-gray-600 font-medium">
                                                <?php if($row['role_id'] == 3 && $row['full_name']): ?>
                                                    <i class="fa-solid fa-link text-emerald-500 mr-1"></i> Peserta: <?= htmlspecialchars($row['full_name']) ?>
                                                <?php elseif($row['role_id'] == 1): ?>
                                                    <span class="text-blue-500"><i class="fa-solid fa-key mr-1"></i> Akses Penuh Sistem</span>
                                                <?php else: ?>
                                                    <span class="text-purple-500"><i class="fa-solid fa-pen-to-square mr-1"></i> Operator / Staf</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="p-4 text-center">
                                                <a href="../../actions/reset_password.php?id=<?= $row['id'] ?>" onclick="return confirm('Reset password akun <?= htmlspecialchars($row['username']) ?> ke 123456?');" class="text-[10px] sm:text-xs bg-slate-100 text-slate-600 px-3 py-1.5 rounded-lg font-bold hover:bg-rose-100 hover:text-rose-600 transition border border-slate-200 shadow-sm inline-flex items-center gap-1.5">
                                                    <i class="fa-solid fa-rotate-left"></i> Reset PW
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-8 text-gray-400 italic">Belum ada data akun yang ditemukan.</td>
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