<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

// Validasi Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Akses ditolak: Hanya admin");
}

// Validasi ID
if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("ID tidak valid");
}

$id = (int)$_GET['id'];

// Mulai transaksi
mysqli_begin_transaction($conn);

try {
    // 1. Hapus upvote log terkait
    $delete_logs = "DELETE FROM upvote_log WHERE saran_id = ?";
    $stmt = $conn->prepare($delete_logs);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    // 2. Hapus saran
    $delete_saran = "DELETE FROM saran WHERE id = ?";
    $stmt = $conn->prepare($delete_saran);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    mysqli_commit($conn);
    $_SESSION['success'] = "Saran berhasil dihapus!";
} catch (Exception $e) {
    mysqli_rollback($conn);
    $_SESSION['error'] = "Gagal menghapus: " . $e->getMessage();
}

header("Location: /saran/views/admin/admin_dashboard.php");
exit();
?>