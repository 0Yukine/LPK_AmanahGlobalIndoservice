<?php
// actions/save_admin.php
session_start();
require '../config/middleware.php';
require '../config/koneksi.php';

// PROTEKSI GANDA: Pastikan hanya Superadmin (Role 1) yang bisa mengeksekusi ini
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../pages/admin/dashboard.php?error=restricted_access");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    // 1. Validasi Password
    if ($password !== $password_confirm) {
        header("Location: ../pages/admin/add_admin.php?status=error_password");
        exit();
    }

    // 2. Cek apakah Username atau Email sudah digunakan
    $check = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $check->bind_param("ss", $username, $email);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        header("Location: ../pages/admin/add_admin.php?status=error_duplicate");
        exit();
    }

    // 3. Proses Hash Password & Simpan sebagai Admin (Role 2)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $role = 'admin';
    $role_id = 2; // Role ID untuk Admin Biasa
    $status = 'active';

    $stmt = $conn->prepare("INSERT INTO users (username, email, password, role, role_id, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssis", $username, $email, $hashed_password, $role, $role_id, $status);
    
    if ($stmt->execute()) {
        header("Location: ../pages/admin/add_admin.php?status=success");
    } else {
        header("Location: ../pages/admin/add_admin.php?status=error");
    }
    exit();
}