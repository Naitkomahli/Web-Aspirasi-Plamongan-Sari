<?php
include __DIR__ . '/../../config/koneksi.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = trim($_POST['password']);

    $query = "SELECT * FROM users WHERE username = '$username'";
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
                header("Location: ../../views/admin/admin_dashboard.php");
            } elseif ($row['role'] == 'kasi') {
                header("Location: ../../views/kasi/kasi_dashboard.php");
            } else {
                echo "<p style='color:red;'>Akses ditolak: Anda bukan admin atau KASI!</p>";
            }
            exit();
        } else {
            echo "<p style='color:red;'>Password salah!</p>";
        }
    } else {
        echo "<p style='color:red;'>Username tidak ditemukan!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin/KASI</title>
    <link rel="stylesheet" href="../../assets/bootstrap/login.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center min-vh-100 px-5">
        <div class="row border rounded-4 p-3 bg-white shadow box-area row align-items-center">
            <div class="header-text mt-4 mb-4 d-flex justify-content-center align-items-center">
                <h2 class="fw-bold">Login Admin/KASI</h2>
            </div>
            <form method="POST" action="login_admin_kasi.php">
                <div class="input-group mb-4">
                    <input class="form-control bg-light" name="username" type="text" placeholder="Username" required>
                </div>
                <div class="input-group mb-4">
                    <input class="form-control bg-light" name="password" type="password" placeholder="Password" required>
                </div>
                <div>
                    <button type="submit" class="btn btn-lg btn-danger w-100 fs-6 mb-2 fw-bold">Login</button>
                    <p>Belum punya akun? <a href="register_admin_kasi.php" class="fw-bold">Daftar</a></p>
                </div>
            </form>
        </div>
    </div>
</body>
</html>