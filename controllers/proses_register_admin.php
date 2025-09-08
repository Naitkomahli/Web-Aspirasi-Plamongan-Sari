<?php
include __DIR__ . '../../config/koneksi.php';
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Akses ditolak! Halaman ini hanya untuk admin.'); window.location='../../views/auth/login.php';</script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Enkripsi password
    $role = "admin"; // Set otomatis sebagai admin

    $sql = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $username, $password, $role);

    if ($stmt->execute()) {
        echo "<script>alert('Admin berhasil didaftarkan!'); window.location='/../../views/admin/admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Gagal mendaftar. Username mungkin sudah terdaftar.'); window.location='/../saran/views/admin/register_admin.php';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
