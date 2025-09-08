<?php
session_start();
include __DIR__ . '/../../config/koneksi.php';

// Cek apakah admin sudah login
if (isset($_SESSION['admin_id']) || isset($_SESSION['kasi_id'])) {
    header("Location: ../../views/admin/admin_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Admin/KASI</title>
    <link rel="stylesheet" href="../../assets/bootstrap/login.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center min-vh-100 px-5">
        <div class="row border rounded-4 p-3 bg-white shadow box-area row align-items-center">
            <div class="header-text mt-4 mb-4 d-flex justify-content-center align-items-center">
                <h2 class="fw-bold">Register Admin/KASI</h2>
            </div>

            <!-- Menampilkan pesan sukses atau error -->
            <?php
            if (isset($_SESSION['success'])) {
                echo "<div class='alert alert-success'>".$_SESSION['success']."</div>";
                unset($_SESSION['success']);
            }
            if (isset($_SESSION['error'])) {
                echo "<div class='alert alert-danger'>".$_SESSION['error']."</div>";
                unset($_SESSION['error']);
            }
            ?>

            <form method="POST" action="../../controllers/proses_register_admin_kasi.php">
                <div class="input-group mb-4">
                    <input class="form-control bg-light" name="username" type="text" placeholder="Username" required>
                </div>
                <div class="input-group mb-4">
                    <input class="form-control bg-light" name="password" type="password" placeholder="Password" required>
                </div>
                <div class="input-group mb-4">
                    <select class="form-control" name="role" required>
                        <option value="" disabled selected>Pilih Role</option>
                        <option value="admin">Admin</option>
                        <option value="kasi">KASI</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-lg btn-danger w-100 fs-6 mb-2 fw-bold">Register</button>
                <p>Sudah punya akun? <a href="../../views/auth/login_admin_kasi.php" class="fw-bold">Login</a></p>
            </form>
        </div>
    </div>
</body>
</html>