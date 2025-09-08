<?php
require_once __DIR__ . '/../config/koneksi.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $pesan = mysqli_real_escape_string($conn, trim($_POST['pesan']));
    $user_id = $_SESSION['user_id']; // Ambil user_id dari session

    // Pastikan user_id valid
    if ($user_id === NULL) {
        echo "<p style='color:red;'>Anda harus login untuk mengirim aspirasi.</p>";
        exit();
    }

    // Simpan aspirasi dengan status 'Dikirim'
    $query = "INSERT INTO saran (user_id, nama, email, pesan, upvote, tanggal, status) VALUES (?, ?, ?, ?, 0, NOW(), 'Dikirim')";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("isss", $user_id, $nama, $email, $pesan);

    if ($stmt->execute()) {
        echo "<p style='color:green;'>Aspirasi berhasil dikirim!</p>";
        header("Location: /views/user/user_dashboard.php");
        exit();
    } else {
        echo "<p style='color:red;'>Gagal mengirim aspirasi: " . mysqli_error($conn) . "</p>";
    }
}
?>