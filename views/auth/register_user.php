<?php
session_start(); // Pastikan session_start() ada di paling atas
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi User</title>
    <link rel="stylesheet" href="../../assets/bootstrap/login.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center min-vh-100 px-5">
        <div class="row border rounded-4 p-3 bg-white shadow box-area row align-items-center">
            <div class="header-text mt-4 mb-4 d-flex justify-content-center align-items-center">
                <h2 class="fw-bold">Registrasi</h2>
            </div>

            <!-- Tampilkan pesan error/sukses -->
            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>
            
            <?php if(isset($_SESSION['success'])): ?>
                <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>

            <form method="POST" action="../../controllers/proses_register_user.php">
                <div class="input-group mb-4">
                    <input class="form-control bg-light" name="username" type="text" placeholder="Username" required>
                </div>
                <div class="input-group mb-4">
                    <input class="form-control bg-light" name="nik" type="text" placeholder="NIK (16 Digit)" required>
                </div>
                <div class="input-group mb-4">
                    <input class="form-control bg-light" name="password" type="password" placeholder="Password" required>
                </div>
                <button type="submit" class="btn btn-lg btn-danger w-100 fs-6 mb-2 fw-bold">Register</button>
                <p>Sudah punya akun? <a href="../auth/login_user.php" class="fw-bold">Login</a></p>
            </form>
        </div>
    </div>
</body>
</html>