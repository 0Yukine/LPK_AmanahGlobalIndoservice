<?php
// actions/reset_password.php
session_start();
require '../config/middleware.php';
require '../config/koneksi.php';

// Pastikan hanya Superadmin yang boleh reset
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../pages/admin/dashboard.php?error=restricted_access");
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // Kembalikan ke password default: 123456
    $default_pw = password_hash('123456', PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
    $stmt->bind_param("si", $default_pw, $id);
    $stmt->execute();
}

header("Location: ../pages/admin/manage_users.php?msg=pw_reset");
exit();