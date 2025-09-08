<?php
session_start();
include __DIR__ . '/../../config/koneksi.php';

// Periksa login dan role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit();
}

// Fungsi untuk mencegah XSS
function sanitizeOutput($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// Ambil semua saran
$saranQuery = "SELECT * FROM saran ORDER BY tanggal DESC";
$saranResult = mysqli_query($conn, $saranQuery);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title> 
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
            <span class="fw-semibold">Selamat datang, <?php echo sanitizeOutput($_SESSION['username']); ?></span>
            <a href="../../views/auth/logout_admin_kasi.php" class="btn btn-danger fw-bold">Logout</a>
        </div>
    </div>
    
    <!-- Navbar Bawah -->
    <div class="container-fluid bg-danger text-white d-flex justify-content align-items-center py-2 shadow">
        <div class="d-flex gap-4 align-items-center">
            <img src="" alt="">
            <div><i class="bi bi-telephone-fill"></i> (024) 6733131</div>
            <div><i class="bi bi-envelope-fill"></i> kelurahanplasa@gmail.com</div>
        </div>
    </div>

    <!-- Form container untuk mengirim aspirasi ke KASI -->
    <div class="container">
        <section class="row border rounded-4 p-3 bg-white shadow box-area row align-items-center mt-4 mb-4">
            <h2 class="mb-4 mt-4 fw-bold">Kirim Aspirasi ke KASI</h2>
            <form action="/controllers/proses_kirim_aspirasi.php" method="post" class="mb-4">
                <div class="mb-3">
                    <label for="aspirasi_id" class="form-label">ID Aspirasi</label>
                    <input type="number" class="form-control" id="aspirasi_id" name="aspirasi_id" placeholder="Masukkan ID Aspirasi" required>
                </div>
                <button type="submit" class="btn btn-primary">Kirim ke KASI</button>
            </form>
        </section>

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

        <!-- Daftar Saran -->
        <section class="row border rounded-4 p-3 bg-white shadow box-area row align-items-center mt-4 mb-4">
            <div class="suggestion-container">
                <h2 class="mb-4 mt-4 fw-bold">Daftar Saran</h2>
                <table class="table table-striped table-hover">
                    <thead class="bg-my-danger p-3">
                        <tr>
                            <th>ID Aspirasi</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Tanggal</th>
                            <th>Pesan</th>
                            <th>Upvote</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($row = mysqli_fetch_assoc($saranResult)) {
                            echo "<tr>
                                    <td>" . sanitizeOutput($row['id']) . "</td> <!-- Menampilkan ID Aspirasi -->
                                    <td>" . sanitizeOutput($row['nama']) . "</td>
                                    <td>" . sanitizeOutput($row['email']) . "</td>
                                    <td>" . sanitizeOutput($row['tanggal']) . "</td>
                                    <td class='saran-message'>" . nl2br(sanitizeOutput($row['pesan'])) . "</td>
                                    <td class='upvote-count'>" . sanitizeOutput($row['upvote']) . "</td>
                                    <td>
                                        " . (function() use ($row) {
                                            $status = sanitizeOutput($row['status']);
                                            $badgeColor = match ($status) {
                                                'Dikirim' => 'bg-secondary',
                                                'Diterima Admin' => 'bg-primary',
                                                'Ditanggapi KASI' => 'bg-success',
                                                default => 'bg-secondary'
                                            };
                                            return "<span class='badge $badgeColor'>$status</span>";
                                        })() . "
                                    </td>
                                    <td>
                                        <form action='/saran/controllers/delete_saran.php' method='post' style='display:inline;'>
                                            <input type='hidden' name='saran_id' value='" . sanitizeOutput($row['id']) . "'>
                                            <button type='submit' class='btn btn-outline-danger btn-sm' onclick='return confirm(\"Yakin hapus saran ini?\")'>Hapus</button>
                                        </form>
                                    </td>
                                </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</body>
</html>