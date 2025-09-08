<?php
session_start();
include __DIR__ . '/../config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $nik = mysqli_real_escape_string($conn, $_POST['nik']);
    $password = $_POST['password'];
    $role = "user";

    // 1. Cek username sudah ada atau belum
    $checkQuery = "SELECT * FROM users WHERE username = ?";
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->bind_param("s", $username);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();

    if ($checkResult->num_rows > 0) {
        $_SESSION['error'] = "Username '$username' sudah digunakan. Silakan pilih username lain.";
        header("Location: ../views/user/register_user.php");
        exit();
    }

    // Cek apakah NIK sudah ada
    $cek = $conn->prepare("SELECT id FROM users WHERE nik = ?");
    $cek->bind_param("s", $nik);
    $cek->execute();
    $cek->store_result();

    if ($cek->num_rows > 0) {
        echo "<script>
            alert('❌ NIK sudah terdaftar. Silakan gunakan NIK lain.');
            window.location.href = '../views/auth/register_user.php';
        </script>";
        exit;
    }

    // 2. Enkripsi password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 3. Simpan ke database
    $sql = "INSERT INTO users (username, nik, password, role) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $username, $nik, $hashed_password, $role);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Registrasi berhasil! Silakan login.";
        header("Location: ../views/auth/login_user.php");
    } else {
        $_SESSION['error'] = "Gagal melakukan registrasi: " . $conn->error;
        header("Location: ../views/user/register_user.php");
    }

    $stmt->close();
    $conn->close();
}
?>