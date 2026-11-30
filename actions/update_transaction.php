<?php
// actions/update_transaction.php
session_start();
require '../config/middleware.php';
require '../config/koneksi.php';

// PROTEKSI KETAT: Hanya Superadmin (Role 1)
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../pages/admin/dashboard.php?error=restricted_access");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['id']);
    $participant_id = intval($_POST['participant_id'] ?? 0);
    $ref = trim($_POST['ref'] ?? 'detail');
    $category = trim($_POST['category']);
    $type = trim($_POST['type']); // 'income' atau 'expense'
    $amount = floatval($_POST['amount']);
    $bank_source = trim($_POST['bank_source'] ?? 'Bank BCA');
    $description = trim($_POST['description']);

    // 1. Ambil data transaksi lama untuk penanganan file bukti transfer
    $stmt_old = $conn->prepare("SELECT proof_file FROM finance_transactions WHERE id = ?");
    $stmt_old->bind_param("i", $id);
    $stmt_old->execute();
    $old_res = $stmt_old->get_result()->fetch_assoc();
    $proof_file = $old_res['proof_file'] ?? NULL;

    // 2. Handle upload bukti baru jika diunggah
    if (isset($_FILES['proof_file']) && $_FILES['proof_file']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES['proof_file']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'pdf'])) {
            $new_file = 'proof_edit_' . time() . '_' . rand(10, 99) . '.' . $ext;
            if (move_uploaded_file($_FILES['proof_file']['tmp_name'], '../assets/uploads/' . $new_file)) {
                // Hapus file lama jika ada
                if ($proof_file && file_exists('../assets/uploads/' . $proof_file)) {
                    unlink('../assets/uploads/' . $proof_file);
                }
                $proof_file = $new_file;
            }
        }
    }

    // 3. Update data transaksi di database (termasuk sumber bank baru)
    $stmt = $conn->prepare("UPDATE finance_transactions SET category = ?, type = ?, amount = ?, bank_source = ?, description = ?, proof_file = ? WHERE id = ?");
    $stmt->bind_param("ssdsssi", $category, $type, $amount, $bank_source, $description, $proof_file, $id);

    if ($stmt->execute()) {
        // Redirect berdasarkan asal halaman
        if ($ref === 'history' || $participant_id <= 0) {
            header("Location: ../pages/admin/finance_history.php?update_fin=success");
        } else {
            header("Location: ../pages/admin/participant_detail.php?id=$participant_id&update_fin=success");
        }
    } else {
        header("Location: ../pages/admin/edit_transaction.php?id=$id&ref=$ref&status=error");
    }
    exit();
}