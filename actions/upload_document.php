<?php
// actions/upload_document.php
session_start();
require '../config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $participant_id = intval($_POST['participant_id']);
    $photo_type = $_POST['photo_type'];

    if (isset($_FILES['document_file']) && $_FILES['document_file']['error'] == 0) {
        $file_tmp = $_FILES['document_file']['tmp_name'];
        $original_name = $_FILES['document_file']['name'];
        $file_ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

        // Ekstensi yang diizinkan
        $allowed_ext = ['jpg', 'jpeg', 'png', 'pdf', 'webp'];

        if (in_array($file_ext, $allowed_ext)) {
            // Buat nama file unik agar tidak bertumpuk
            $new_file_name = 'p_' . $participant_id . '_' . time() . '.' . $file_ext;
            $upload_dir = '../assets/uploads/';

            // Pastikan folder uploads ada
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            if (move_uploaded_file($file_tmp, $upload_dir . $new_file_name)) {
                // Simpan path ke tabel photos
                $stmt = $conn->prepare("INSERT INTO photos (participant_id, file_path, file_name, photo_type) VALUES (?, ?, ?, ?)");
                $path_db = 'uploads/' . $new_file_name;
                $stmt->bind_param("isss", $participant_id, $path_db, $new_file_name, $photo_type);
                $stmt->execute();

                header("Location: ../pages/admin/participant_detail.php?id=" . $participant_id . "&upload=success");
                exit();
            }
        }
    }

    header("Location: ../pages/admin/participant_detail.php?id=" . $participant_id . "&upload=error");
    exit();
}
?>