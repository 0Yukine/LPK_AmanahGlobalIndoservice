<?php
// actions/save_participant.php
session_start();
require '../config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST['full_name']);
    $nik = trim($_POST['nik']);
    $birth_place = trim($_POST['birth_place']);
    $birth_date = !empty($_POST['birth_date']) ? $_POST['birth_date'] : NULL;
    $origin_city = trim($_POST['origin_city']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $destination_country_id = intval($_POST['destination_country_id']);
    
    $workplace_id = intval($_POST['workplace_id']);
    $sponsor_id = intval($_POST['sponsor_id']);

    $conn->begin_transaction();

    try {
        // 1. Ambil Kode Negara dari tabel countries (Contoh: JP untuk Jepang)
        $stmt_c = $conn->prepare("SELECT code FROM countries WHERE id = ?");
        $stmt_c->bind_param("i", $destination_country_id);
        $stmt_c->execute();
        $res_c = $stmt_c->get_result()->fetch_assoc();
        
        if (!$res_c) {
            throw new Exception("Negara tujuan tidak valid.");
        }
        $country_code = strtoupper($res_c['code']);

        // 2. Hitung nomor urut pendaftaran berdasarkan negara tujuan
        $stmt_count = $conn->prepare("SELECT COUNT(*) as total FROM credentials WHERE country_id = ?");
        $stmt_count->bind_param("i", $destination_country_id);
        $stmt_count->execute();
        $total_in_country = $stmt_count->get_result()->fetch_assoc()['total'];
        
        $next_number = $total_in_country + 1;
        $formatted_number = str_pad($next_number, 2, '0', STR_PAD_LEFT); // Format 2 digit (01, 02, dst.)

        // 3. Buatkan Akun Login dengan Username Sementara Dahulu di tabel users
        $temp_username = "temp_" . time() . rand(10, 99);
        $email = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', explode(' ', $full_name)[0])) . rand(10,99) . '@lpk.com';
        
        // Password bawaan peserta baru adalah: 123456
        $default_password = password_hash('123456', PASSWORD_DEFAULT);
        $role_user_id = 3; // Role ID Peserta

        $stmt_user = $conn->prepare("INSERT INTO users (username, email, password, role_id, status) VALUES (?, ?, ?, ?, 'active')");
        $stmt_user->bind_param("sssi", $temp_username, $email, $default_password, $role_user_id);
        $stmt_user->execute();
        $new_user_id = $conn->insert_id; 

        // 4. Susun Format Credential Code Baru: CPYBR + [Kode Negara] + - + [Workplace ID] + - + [Nomor Urut]
        // Jika workplace_id kosong/0, set default ke 00 (Sesuai master data)
        $db_workplace_id = ($workplace_id <= 0) ? 0 : $workplace_id;
        $workplace_code_str = str_pad($db_workplace_id, 2, '0', STR_PAD_LEFT);
        
        // Hasil akhir contoh: CPYBRJP-03-01
        $credential_code = 'CPYBR' . $country_code . '-' . $workplace_code_str . '-' . $formatted_number;

        // 5. UPDATE USERNAME MENJADI CREDENTIAL CODE (Agar peserta bisa login menggunakan Credential ID baru)
        $stmt_upd = $conn->prepare("UPDATE users SET username = ? WHERE id = ?");
        $stmt_upd->bind_param("si", $credential_code, $new_user_id);
        $stmt_upd->execute();

        // 6. Insert ke tabel credentials
        $stmt_cred = $conn->prepare("INSERT INTO credentials (country_id, workplace_id, credential_number, credential_code, status) VALUES (?, ?, ?, ?, 'active')");
        $stmt_cred->bind_param("iiss", $destination_country_id, $db_workplace_id, $formatted_number, $credential_code);
        $stmt_cred->execute();
        $credential_id_fk = $conn->insert_id;

        // 7. Insert ke tabel participants
        $db_sponsor_id = ($sponsor_id == 0) ? NULL : $sponsor_id;
        $stmt_part = $conn->prepare("
            INSERT INTO participants 
            (user_id, credential_id, full_name, nik, birth_date, birth_place, origin_city, phone, address, sponsor_id, destination_country_id, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Aktif')
        ");
        $stmt_part->bind_param("iisssssssii", $new_user_id, $credential_id_fk, $full_name, $nik, $birth_date, $birth_place, $origin_city, $phone, $address, $db_sponsor_id, $destination_country_id);
        $stmt_part->execute();

        $conn->commit();
        header("Location: ../pages/admin/add_participant.php?status=success");
        exit();

    } catch (Exception $e) {
        $conn->rollback();
        header("Location: ../pages/admin/add_participant.php?status=error");
        exit();
    }
}
?>