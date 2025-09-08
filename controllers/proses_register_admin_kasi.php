<?php
session_start();
include __DIR__ . '/../config/koneksi.php';

// Cek apakah request method adalah POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role = $_POST['role']; // Ambil role dari form

    // Cek apakah username sudah ada
    $checkQuery = "SELECT * FROM users WHERE username = ?";
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->bind_param("s", $username);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();

    if ($checkResult->num_rows > 0) {
        // Username sudah ada
        $_SESSION['error'] = "Username sudah terdaftar. Silakan gunakan username lain.";
        header("Location: ../../views/auth/register_admin_kasi.php");
        exit();
    }

    // Enkripsi password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Simpan admin atau KASI ke database
    $sql = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $username, $hashed_password, $role);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Registrasi berhasil! Silakan login.";
        header("Location: ../views/auth/login_admin_kasi.php");
    } else {
        $_SESSION['error'] = "Gagal mendaftar. Terjadi kesalahan saat menyimpan data.";
        header("Location: ../views/auth/register_admin_kasi.php");
    }

    $stmt->close();
    $checkStmt->close();
    $conn->close();
}
?>