<?php
// actions/delete_participant.php
session_start();
require '../config/middleware.php';
require '../config/koneksi.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // 1. Ambil user_id terlebih dahulu dari tabel participants sebelum dihapus
    $stmt_get = $conn->prepare("SELECT user_id FROM participants WHERE id = ?");
    $stmt_get->bind_param("i", $id);
    $stmt_get->execute();
    $res = $stmt_get->get_result()->fetch_assoc();
    $user_id = $res ? $res['user_id'] : null;

    // 2. Hapus file foto/dokumen fisik dari folder uploads
    $photos = $conn->query("SELECT file_name FROM photos WHERE participant_id = $id");
    while ($p = $photos->fetch_assoc()) {
        $filepath = '../assets/uploads/' . $p['file_name'];
        if (file_exists($filepath)) {
            @unlink($filepath);
        }
    }

    // 3. Hapus file bukti transaksi keuangan terkait peserta jika ada
    $finances = $conn->query("SELECT proof_file FROM finance_transactions WHERE participant_id = $id");
    while ($f = $finances->fetch_assoc()) {
        if (!empty($f['proof_file'])) {
            $fpath = '../assets/uploads/' . $f['proof_file'];
            if (file_exists($fpath)) {
                @unlink($fpath);
            }
        }
    }

    // 4. Hapus data dari tabel relasi (photos & finance_transactions)
    $conn->query("DELETE FROM photos WHERE participant_id = $id");
    $conn->query("DELETE FROM finance_transactions WHERE participant_id = $id");

    // 5. Hapus data utama peserta di tabel participants
    $stmt = $conn->prepare("DELETE FROM participants WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    // 6. Hapus akun login terkait di tabel users berdasarkan user_id peserta tersebut
    if ($user_id) {
        $stmt_user = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt_user->bind_param("i", $user_id);
        $stmt_user->execute();
    }
}

header("Location: ../pages/admin/participants.php?msg=deleted");
exit();

