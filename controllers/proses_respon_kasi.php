<?php
session_start();
include __DIR__ . '/../config/koneksi.php';

// Pastikan KASI sudah login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'kasi') {
    header("Location: login_admin_kasi.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $aspirasi_id = $_POST['aspirasi_id'];
    $respon = mysqli_real_escape_string($conn, $_POST['respon']);

    // Update status dan respon KASI
    $query = "UPDATE saran SET status = 'Ditanggapi KASI', kasi_respon = ?, tanggal_respon = NOW() WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("si", $respon, $aspirasi_id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Respon berhasil diberikan!";
    } else {
        $_SESSION['error'] = "Gagal memberikan respon: " . mysqli_error($conn);
    }

    header("Location: /views/kasi/kasi_dashboard.php"); // Kembali ke dashboard KASI
    exit();
}
?>