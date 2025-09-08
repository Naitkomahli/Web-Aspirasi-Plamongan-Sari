<?php
header('Content-Type: application/json');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

session_start();
require_once __DIR__ . '/../config/koneksi.php';

try {
    // [1] Validasi method request
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Hanya menerima request POST", 400);
    }

    // [2] Validasi user login
    if (!isset($_SESSION['user_id'])) {
        throw new Exception("Anda harus login terlebih dahulu", 401);
    }

    // [3] Validasi file upload
    if (!isset($_FILES['profile_picture']) || $_FILES['profile_picture']['error'] !== UPLOAD_ERR_OK) {
        throw new Exception("Terjadi kesalahan saat upload file", 400);
    }

    $user_id = $_SESSION['user_id'];
    $file = $_FILES['profile_picture'];
    
    // [4] Path upload
    $upload_dir = __DIR__ . '/../assets/profile_pictures/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    // [5] Validasi tipe file
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime_type = $finfo->file($file['tmp_name']);
    $allowed_types = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    if (!array_key_exists($mime_type, $allowed_types)) {
        throw new Exception("Format file tidak didukung", 400);
    }

    // [6] Validasi ukuran file
    $max_size = 2 * 1024 * 1024; // 2MB
    if ($file['size'] > $max_size) {
        throw new Exception("Ukuran file melebihi batas 2MB", 400);
    }

    // [7] Generate nama file
    $filename = "profile_{$user_id}_" . hash('crc32', time()) . ".{$allowed_types[$mime_type]}";
    $target_path = $upload_dir . $filename;

    // [8] Upload file
    if (!move_uploaded_file($file['tmp_name'], $target_path)) {
        throw new Exception("Gagal menyimpan file", 500);
    }

    // [9] Update database
    $conn->begin_transaction();
    try {
        $stmt = $conn->prepare("SELECT profile_picture FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $old_filename = $stmt->get_result()->fetch_assoc()['profile_picture'];

        $update_stmt = $conn->prepare("UPDATE users SET profile_picture = ? WHERE id = ?");
        $update_stmt->bind_param("si", $filename, $user_id);
        if (!$update_stmt->execute()) {
            throw new Exception("Gagal update database", 500);
        }

        if ($old_filename && $old_filename !== 'default.png') {
            $old_file = $upload_dir . $old_filename;
            if (file_exists($old_file)) {
                unlink($old_file);
            }
        }

        $conn->commit();
        $_SESSION['profile_picture'] = $filename;
    } catch (Exception $e) {
        $conn->rollback();
        unlink($target_path);
        throw $e;
    }

    // [10] Response
    echo json_encode([
        'status' => 'success',
        'message' => 'Foto profil berhasil diupdate',
        'filename' => $filename,
        'url' => "/assets/profile_pictures/{$filename}?t=" . time()
    ]);

} catch (Exception $e) {
    http_response_code($e->getCode() ?: 500);
    error_log("Upload Error: " . $e->getMessage());
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}

?>