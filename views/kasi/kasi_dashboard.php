<?php
session_start();
include __DIR__ . '/../../config/koneksi.php';

// Pastikan KASI sudah login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'kasi') {
    header("Location: login_admin_kasi.php");
    exit();
}

// Ambil aspirasi yang statusnya 'Diterima Admin' untuk ditanggapi
$query = "SELECT * FROM saran WHERE status = 'Diterima Admin' ORDER BY tanggal DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard KASI</title>
    <link rel="stylesheet" href="../../assets/bootstrap/dashboard.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar Atas -->
    <div class="navbar navbar-light container-fluid bg-white d-flex justify-content-between align-items-center p-3">
        <div class="d-flex align-items-center ms-4">
            <img src="../../assets/img/plamongansari.png" alt="Logo" style="height: 60px; margin-right: 10px;">
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="fw-semibold">Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="../../views/auth/logout_admin_kasi.php" class="btn btn-danger fw-bold">Logout</a>
        </div>
    </div>

    <!-- Navbar Bawah -->
    <div class="container-fluid bg-danger text-white d-flex justify-content align-items-center py-2 rounded-bottom-3 shadow">
        <div class="d-flex gap-4 align-items-center">
            <div><i class="bi bi-telephone-fill"></i> (024) 6733131</div>
            <div><i class="bi bi-envelope-fill"></i> kelurahanplasa@gmail.com</div>
        </div>
    </div>

    <!-- Daftar Aspirasi yang Diterima -->
    <div class="container">
        <section class="row border rounded-4 p-3 bg-white shadow box-area row align-items-center mt-4 mb-4">
            <h2 class="mb-4 mt-4 fw-bold">Aspirasi yang Diterima</h2>
            <table class="table table-striped table-hover">
                <thead class="bg-my-danger p-3">
                    <tr>
                        <th>Tanggal</th>
                        <th>Aspirasi</th>
                        <th>Status</th>
                        <th>Respon KASI</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['tanggal']); ?></td>
                            <td><?php echo nl2br(htmlspecialchars($row['pesan'])); ?></td>
                            <td><?php echo htmlspecialchars($row['status']); ?></td>
                            <td><?php echo htmlspecialchars($row['kasi_respon'] ?? 'Belum ada respon'); ?></td>
                            <td>
                                <form action="/controllers/proses_respon_kasi.php" method="POST">
                                    <input type="hidden" name="aspirasi_id" value="<?php echo $row['id']; ?>">
                                    <textarea name="respon" placeholder="Tulis respon di sini..." rows="5"  required></textarea>
                                    <button type="submit" class="btn btn-primary">Kirim Respon</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>
    </div>
</body>
</html>