<?php
session_start();
include __DIR__ . '/../config/koneksi.php';

// Validasi Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Akses ditolak: Hanya admin");
}

// Validasi ID
if (!isset($_POST['aspirasi_id']) || !ctype_digit($_POST['aspirasi_id'])) {
    die("ID tidak valid");
}

$aspirasi_id = (int)$_POST['aspirasi_id'];

// Update status aspirasi menjadi 'Diterima Admin'
$query = "UPDATE saran SET status = 'Diterima Admin' WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $aspirasi_id);

if ($stmt->execute()) {
    $_SESSION['success'] = "Aspirasi berhasil dikirim ke KASI!";
} else {
    $_SESSION['error'] = "Gagal mengirim aspirasi: " . $conn->error;
}

header("Location: /views/admin/admin_dashboard.php");
exit();
?>