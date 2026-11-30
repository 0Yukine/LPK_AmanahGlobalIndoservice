<?php
// actions/update_user_profile.php
session_start();
require '../config/middleware.php';
require '../config/koneksi.php';

$user_id = $_SESSION['user_id'] ?? 0;

if ($_SERVER["REQUEST_METHOD"] == "POST" && $user_id > 0) {
    $current_password = $_POST['current_password'] ?? '';
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $origin_city = trim($_POST['origin_city']);

    // 1. Verifikasi Password Saat Ini dari tabel users
    $stmt_u = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt_u->bind_param("i", $user_id);
    $stmt_u->execute();
    $user_data = $stmt_u->get_result()->fetch_assoc();

    if (!$user_data || !password_verify($current_password, $user_data['password'])) {
        header("Location: ../pages/user/profile.php?status=error_auth");
        exit();
    }

    // 2. Update data teks peserta (No HP, Asal Kota, Alamat)
    $stmt = $conn->prepare("UPDATE participants SET phone = ?, address = ?, origin_city = ? WHERE user_id = ?");
    $stmt->bind_param("sssi", $phone, $address, $origin_city, $user_id);
    $stmt->execute();

    // 3. Handle Perubahan Password (Jika diisi oleh user)
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (!empty($new_password)) {
        if ($new_password === $confirm_password) {
            $hashed_new = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt_pw = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt_pw->bind_param("si", $hashed_new, $user_id);
            $stmt_pw->execute();
        } else {
            header("Location: ../pages/user/profile.php?status=error_match");
            exit();
        }
    }

    // 4. Handle Upload Berkas / Dokumen / Foto Mandiri oleh User
    if (isset($_FILES['document_file']) && $_FILES['document_file']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES['document_file']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'pdf'])) {
            $file_name = 'doc_user_' . $user_id . '_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['document_file']['tmp_name'], '../assets/uploads/' . $file_name)) {
                
                $p_res = $conn->query("SELECT id FROM participants WHERE user_id = $user_id")->fetch_assoc();
                if ($p_res) {
                    $pid = $p_res['id'];
                    $photo_type = trim($_POST['document_type'] ?? 'profile');
                    
                    $stmt_doc = $conn->prepare("INSERT INTO photos (participant_id, file_name, photo_type) VALUES (?, ?, ?)");
                    $stmt_doc->bind_param("iss", $pid, $file_name, $photo_type);
                    $stmt_doc->execute();
                }
            }
        }
    }

    header("Location: ../pages/user/profile.php?status=success");
    exit();
}