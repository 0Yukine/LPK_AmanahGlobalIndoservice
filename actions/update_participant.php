<?php
// actions/update_participant.php
session_start();
require '../config/middleware.php';
require '../config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['id']);

    // Biodata Peserta
    $full_name = trim($_POST['full_name']);
    $nik = trim($_POST['nik']);
    $phone = trim($_POST['phone']);
    $birth_place = trim($_POST['birth_place']);
    $birth_date = !empty($_POST['birth_date']) ? $_POST['birth_date'] : NULL;
    $origin_city = trim($_POST['origin_city']);
    $address = trim($_POST['address']);

    // Penempatan & Sponsor
    $new_country_id = intval($_POST['destination_country_id']);
    $posted_workplace_id = intval($_POST['workplace_id']);
    $sponsor_id = intval($_POST['sponsor_id']);
    $status = trim($_POST['status'] ?? 'Aktif');

    $conn->begin_transaction();

    try {
        // 1. Ambil data lama peserta & credential terkait
        $stmt_old = $conn->prepare("
            SELECT p.credential_id, p.destination_country_id, p.user_id, 
                   c.workplace_id as old_workplace_id, c.credential_code, c.credential_number
            FROM participants p
            LEFT JOIN credentials c ON p.credential_id = c.id
            WHERE p.id = ?
        ");
        $stmt_old->bind_param("i", $id);
        $stmt_old->execute();
        $old_data = $stmt_old->get_result()->fetch_assoc();

        if (!$old_data) {
            throw new Exception("Data peserta tidak ditemukan.");
        }

        $credential_id = intval($old_data['credential_id'] ?? 0);
        $old_country_id = intval($old_data['destination_country_id'] ?? 0);
        $old_workplace_id = intval($old_data['old_workplace_id'] ?? 0);
        $user_id = intval($old_data['user_id'] ?? 0);
        $old_number = $old_data['credential_number'] ?? '01';

        // 2. Proteksi Tempat Kerja: Jika dari form bernilai 0, gunakan tempat kerja lama
        $effective_workplace_id = ($posted_workplace_id > 0) ? $posted_workplace_id : $old_workplace_id;

        // 3. Update data di tabel participants
        $db_sponsor_id = ($sponsor_id <= 0) ? NULL : $sponsor_id;

        $stmt = $conn->prepare("UPDATE participants SET 
            full_name = ?, 
            nik = ?, 
            phone = ?, 
            birth_place = ?, 
            birth_date = ?, 
            origin_city = ?, 
            address = ?, 
            destination_country_id = ?, 
            sponsor_id = ?, 
            status = ? 
            WHERE id = ?");

        $stmt->bind_param(
            "ssssssssisi",
            $full_name,
            $nik,
            $phone,
            $birth_place,
            $birth_date,
            $origin_city,
            $address,
            $new_country_id,
            $db_sponsor_id,
            $status,
            $id
        );
        $stmt->execute();

        // 4. Rebuild Credential ID secara konsisten
        if ($credential_id > 0) {
            // Ambil Kode Negara
            $stmt_c = $conn->prepare("SELECT code FROM countries WHERE id = ?");
            $stmt_c->bind_param("i", $new_country_id);
            $stmt_c->execute();
            $country_res = $stmt_c->get_result()->fetch_assoc();
            $country_code = strtoupper($country_res['code'] ?? 'ID');

            // Cek apakah negara berubah
            if ($old_country_id > 0 && $new_country_id !== $old_country_id) {
                // Hitung nomor urut baru untuk negara baru
                $stmt_count = $conn->prepare("SELECT COUNT(*) as total FROM credentials WHERE country_id = ?");
                $stmt_count->bind_param("i", $new_country_id);
                $stmt_count->execute();
                $total_in_country = $stmt_count->get_result()->fetch_assoc()['total'];

                $next_number = $total_in_country + 1;
                $formatted_number = str_pad($next_number, 2, '0', STR_PAD_LEFT);
            } else {
                // Pertahankan nomor urut lama (2 digit)
                $formatted_number = str_pad(intval($old_number), 2, '0', STR_PAD_LEFT);
            }

            // Format Workplace ID (2 digit)
            $workplace_code_str = str_pad($effective_workplace_id, 2, '0', STR_PAD_LEFT);

            // Rebuild Credential Code: CPYBR + [Kode Negara] + - + [Tempat Kerja] + - + [Nomor Urut]
            $new_credential_code = 'CPYBR' . $country_code . '-' . $workplace_code_str . '-' . $formatted_number;

            // Update tabel credentials
            $final_workplace_fk = ($effective_workplace_id <= 0) ? NULL : $effective_workplace_id;
            $stmt_upd_cred = $conn->prepare("UPDATE credentials SET country_id = ?, workplace_id = ?, credential_number = ?, credential_code = ? WHERE id = ?");
            $stmt_upd_cred->bind_param("iissi", $new_country_id, $final_workplace_fk, $formatted_number, $new_credential_code, $credential_id);
            $stmt_upd_cred->execute();

            // Update username di tabel users agar sinkron untuk login
            if ($user_id > 0) {
                $stmt_upd_user = $conn->prepare("UPDATE users SET username = ? WHERE id = ?");
                $stmt_upd_user->bind_param("si", $new_credential_code, $user_id);
                $stmt_upd_user->execute();
            }
        }

        $conn->commit();
        header("Location: ../pages/admin/participant_detail.php?id=$id&update=success");
    } catch (Exception $e) {
        $conn->rollback();
        header("Location: ../pages/admin/edit_participant.php?id=$id&update=error");
    }

    exit();
}
?>