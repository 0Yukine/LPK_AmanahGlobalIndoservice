<?php
// actions/delete_transaction.php
session_start();
require '../config/middleware.php';
require '../config/koneksi.php';

// PROTEKSI KETAT: Hanya Superadmin (Role 1) yang boleh menghapus transaksi
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../pages/admin/dashboard.php?error=restricted_access");
    exit();
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $participant_id = isset($_GET['pid']) ? intval($_GET['pid']) : 0;
    
    // Cek parameter ref untuk menentukan halaman kembali
    $ref = isset($_GET['ref']) ? $_GET['ref'] : '';

    // Ambil info file bukti transfer (jika ada) untuk dihapus dari folder
    $stmt_file = $conn->prepare("SELECT proof_file FROM finance_transactions WHERE id = ?");
    $stmt_file->bind_param("i", $id);
    $stmt_file->execute();
    $res = $stmt_file->get_result()->fetch_assoc();
    
    if ($res && !empty($res['proof_file'])) {
        $file_path = '../assets/uploads/' . $res['proof_file'];
        if (file_exists($file_path)) {
            unlink($file_path); // Hapus file fisik
        }
    }

    // Hapus data dari database
    $stmt = $conn->prepare("DELETE FROM finance_transactions WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        // Logika Pengalihan Halaman (Redirect)
        if ($participant_id > 0) {
            header("Location: ../pages/admin/participant_detail.php?id=$participant_id&msg=tx_deleted");
        } elseif ($ref == 'history') {
            // Jika dihapus dari halaman Riwayat Transaksi (finance_history.php)
            header("Location: ../pages/admin/finance_history.php?msg=tx_deleted");
        } else {
            // Default kembali ke statistik keuangan
            header("Location: ../pages/admin/finance_statistics.php?msg=tx_deleted");
        }
    } else {
        echo "Gagal menghapus transaksi.";
    }
    exit();
}
?>