<?php
include __DIR__ . '/../config/koneksi.php'; // Perbaiki path include
session_start();

// Pastikan koneksi berhasil
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = trim($_POST['password']);
    $role = $_POST['role']; // Ambil role dari form
    $nik = isset($_POST['nik']) ? mysqli_real_escape_string($conn, trim($_POST['nik'])) : null; // Ambil NIK jika ada

    // Query untuk memeriksa username dan role
    if ($role === 'user') {
        $query = "SELECT * FROM users WHERE username = '$username' AND nik = '$nik'";
    } else {
        $query = "SELECT * FROM users WHERE username = '$username' AND role = '$role'";
    }

    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        // Verifikasi password
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];

            // Arahkan berdasarkan role
            if ($row['role'] == 'admin') {
                header("Location: /saran/views/admin/admin_dashboard.php");
            } elseif ($row['role'] == 'kasi') {
                header("Location: /saran/views/kasi/kasi_dashboard.php"); // Halaman KASI
            } else {
                header("Location: /saran/views/user/user_dashboard.php");
            }
            exit();
        } else {
            echo "<p style='color:red;'>Password salah!</p>";
        }
    } else {
        echo "<p style='color:red;'>Username atau NIK tidak ditemukan!</p>";
    }
}
?>