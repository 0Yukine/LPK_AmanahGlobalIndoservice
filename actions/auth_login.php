<?php
// CAPYBARA/actions/auth_login.php
session_start();
require '../config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        header("Location: ../index.php?error=empty");
        exit();
    }

    // Gunakan Prepared Statement untuk mencegah SQL Injection
    $stmt = $conn->prepare("SELECT id, username, password, role_id FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Verifikasi password hash
        if (password_verify($password, $user['password'])) {
            // SET SESSION
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role_id'] = $user['role_id'];
            $_SESSION['username'] = $user['username'];

            // Cek role untuk diarahkan ke dashboard yang benar
            // 1 = Super Admin, 2 = Admin, 3 = User
            if ($user['role_id'] == 1 || $user['role_id'] == 2) {
                header("Location: ../pages/admin/dashboard.php");
            } else {
                header("Location: ../pages/user/dashboard.php");
            }
            exit();
        }
    }
    
    // Jika gagal
    header("Location: ../index.php?error=wrong");
    exit();
}
?>