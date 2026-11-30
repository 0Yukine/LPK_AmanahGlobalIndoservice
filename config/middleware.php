<?php
// config/middleware.php

// Pastikan session sudah dimulai jika belum
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: /capybara/login.php");
    exit();
}

$role_id = $_SESSION['role_id'] ?? 0;
$current_url = $_SERVER['REQUEST_URI'];

// 2. Proteksi Halaman Admin dari Peserta (Role 3)
// Jika Peserta mencoba mengakses URL yang mengandung '/pages/admin/' atau '/actions/ (kecuali upload)'
if ($role_id == 3) {
    if (strpos($current_url, '/pages/admin/') !== false) {
        header("Location: /capybara/pages/user/dashboard.php");
        exit();
    }
}

// 3. Proteksi Halaman Peserta dari Admin/Superadmin (Opsional tapi direkomendasikan)
if (in_array($role_id, [1, 2])) {
    if (strpos($current_url, '/pages/user/') !== false) {
        header("Location: /capybara/pages/admin/dashboard.php");
        exit();
    }
}

// 4. PENGUNCIAN KHUSUS ADMIN BIASA (Role 2)
// Admin sekarang BISA mengakses keuangan dan detail peserta.
// Yang dilarang HANYA Master Data, Manajemen User (Admin), dan file aksi hapus.
$restricted_for_admin = [
    'finance_statistics.php',
    'master_data.php',        // Tidak boleh ubah master data (Negara, Bank, Sponsor)
    'add_admin.php',          // Tidak boleh menambah admin baru
    'manage_users.php',       // Tidak boleh melihat/mengedit daftar akun
    'delete_participant.php', // Tidak boleh menghapus peserta (backend)
    'delete_transaction.php'  // Tidak boleh menghapus transaksi (backend)
];

if ($role_id == 2) {
    foreach ($restricted_for_admin as $restricted_page) {
        if (strpos($current_url, $restricted_page) !== false) {
            // Jika Admin mencoba memaksa masuk ke master data atau delete, tendang
            header("Location: /capybara/pages/admin/dashboard.php?error=restricted_access");
            exit();
        }
    }
}
?>