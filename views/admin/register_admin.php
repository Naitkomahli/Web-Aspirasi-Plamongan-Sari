<?php
session_start();
include __DIR__ . '/../../config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $hashed_password = password_hash($password, PASSWORD_DEFAULT); // Enkripsi password

    // Simpan admin dengan role 'admin'
    $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$hashed_password', 'admin')";

    if (mysqli_query($conn, $sql)) {
        echo "Admin berhasil ditambahkan!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Admin</title>
    <link rel="stylesheet" href="../../assets/style.css">
</head>
<body>
    <div class="container">
        <div class="form-box" id="login-form">
            <h2>Register Admin</h2>
            <form method="POST" action="../../controllers/proses_register_admin.php" class="input-group">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Register</button>
            </form>
            <p><a href="../../views/admin/admin_dashboard.php">Kembali ke Dashboard</a></p>
        </div>
    </div>
</body>
</html>
