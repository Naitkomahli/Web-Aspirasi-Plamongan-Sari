<?php
session_start();
include __DIR__ . '/../../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

function sanitizeOutput($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// Ambil data pengguna dari database
$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();


$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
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
            <span class="fw-semibold">Selamat datang, <?php echo sanitizeOutput($_SESSION['username']); ?> </span>
            <div class="dropdown">
                <a href="#" class="d-block link-dark text-decoration-none dropdown-toggle" 
                id="dropdownUser " data-bs-toggle="dropdown" aria-expanded="false">
                <img src="../../assets/profile_pictures/<?= htmlspecialchars($user['profile_picture'] ?? 'default.png') ?>?t=<?= time() ?>" 
                        alt="Foto Profil" 
                        class="rounded-circle" 
                        width="40" 
                        height="40"
                        style="object-fit: cover;">
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownUser ">
                    <li><a class="dropdown-item" href="profile.php">Profil</a></li>
                    <li><a class="dropdown-item" href="../../views/auth/logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
    
    <!-- Navbar Bawah -->
    <div class="container-fluid bg-danger text-white d-flex justify-content align-items-center py-2 shadow">
        <div class="d-flex gap-4 align-items-center">
            <img src="" alt="">
            <div><i class="bi bi-telephone-fill"></i>✆ (024) 6733131</div>
            <div><i class="bi bi-envelope-fill"></i>🖂 kelurahanplasa@gmail.com</div>
        </div>
    </div>

    <!-- Slideshow -->
    <div class="container">
        <div class="row border rounded-4 p-3 bg-white shadow box-area row align-items-center mt-4 mb-4">
        <div id="carouselExampleInterval" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active" data-bs-interval="3000">
                    <img src="../../assets/img/semarang_hebat.jpg" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item" data-bs-interval="3000">
                    <img src="../../assets/img/profil_lurah.png" class="d-block w-100" alt="..." height="400">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
            </div>
        </div>
    </div>
    
    <!-- Sambutan Lurah -->
    <div class="container mt-4">
    <section class="row border rounded-4 p-3 bg-white shadow box-area align-items-center">
        <div class="col-12 text-center"> <!-- Centering the title -->
            <h2 class="mb-4 mt-4 fw-bold">SAMBUTAN LURAH PLAMONGANSARI</h2>
        </div>
        <!-- Left Side: Animated GIF -->
        <div class="col-md-6 text-center">
            <img src="../../assets/img/animasi.gif" alt="Sambutan Lurah" class="img-fluid" />
        </div>
        
        <!-- Right Side: Greeting Message -->
        <div class="col-md-6">
            <p>Assalamualaikum Warahmatullahi Wabarakaatuh,</p>
            <p>Pertama-tama kami panjatkan puji syukur atas limpahan rahmat-Nya, sehingga situs web <a href="http://www.plamongansari.semarangkota.go.id" target="_blank">www.plamongansari.semarangkota.go.id</a> ini dapat kami selesaikan dengan baik. Tak lupa kami ucapkan terima kasih kepada jajaran Dinas Komunikasi, Informatika, Statistik Dan Persandian Kota Semarang yang membantu kami sehingga situs web ini tersedia.</p>
            <p>Situs web <a href="http://www.plamongansari.semarangkota.go.id" target="_blank">www.plamongansari.semarangkota.go.id</a> ini sebagai wujud komitmen kami dalam memberikan informasi seluas-seluasnya kepada masyarakat. Pada situs web ini kami isi dengan berita-berita seputar wilayah Kelurahan Plamongansari. Tak kalah menariknya, di situs web ini senantiasa kami update info-info terbaru dan penting yang perlu diketahui oleh masyarakat. Oleh karena itu, masyarakat perlu sering melihat situs web ini agar tidak ketinggalan informasi penting khususnya untuk layanan administrasi di Kelurahan Plamongansari. Kritik dan saran selalu kami nantikan, agar penyajian informasi di situs web ini dapat memberikan manfaat yang sebesar-besarnya bagi masyarakat.</p>
            <p>Wassalamualaikum warahmatullahi wabarakaatuh,</p>
            <p><strong>WENI SULISTYORINI WIJAYA, S.Sos, M.Pd</strong></p>
        </div>
    </section>
</div>

    <!-- Struktur organisasi -->
    <div class="container">
        <div class="row border rounded-4 p-3 bg-white shadow box-area row align-items-center mt-4 mb-4">
            <h2 class="mb-4 mt-4 fw-bold">Struktur Organisasi</h2>
            <img src="../../assets/img/struktur_organisasi.png" alt="">
        </div>
    </div>
    <!-- Form container -->
    <div class="container">
        <section class="row border rounded-4 p-3 bg-white shadow box-area row align-items-center mt-4 mb-4">
            <h2 class="mb-4 mt-4 fw-bold">Berikan Saran Anda</h2>
            <form action="/controllers/proses_saran.php" method="post" class="mb-4">
                <input type="hidden" name="user_id" value="<?php echo sanitizeOutput($user_id); ?>">
                
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Anda</label>
                    <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama Anda" required>
                </div>
                
                <div class="mb-3">
                    <label for="email" class="form-label">Email Anda</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan email Anda" required>
                </div>
                
                <div class="mb-3">
                    <label for="pesan">Saran Anda</label>
                    <textarea id="pesan" class="form-control" name="pesan" placeholder="Tulis saran Anda di sini..." rows="5" required></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">Kirim Saran</button>
            </form>
        </section>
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
        <section class="row border rounded-4 p-3 bg-white shadow box-area row align-items-center mt-4 mb-4">
            <div class="suggestion-container">
            <h2 class="mb-4 mt-4 fw-bold">Daftar Aspirasi</h2>
                <table class="table table-striped table-hover">
                    <thead class="bg-my-danger p-3">
                        <tr>
                            <th>Nama</th>
                            <th>Tanggal</th>
                            <th>Pesan</th>
                            <th>Respon KASI</th>
                            <th>Status</th>
                            <th></th>
                            <th>Upvote</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // PERBAIKAN DI BAWAH INI
                        $saranQuery = "SELECT * FROM saran ORDER BY tanggal DESC";
                        $saranResult = mysqli_query($conn, $saranQuery); // Sebelumnya salah variabel
                        
                        if (!$saranResult) {
                            die("Query error: " . mysqli_error($conn));
                        }
                        
                        while ($row = mysqli_fetch_assoc($saranResult)) {
                            $namaLengkap = htmlspecialchars($row['nama']);
                        $namaParts = explode(' ', trim($namaLengkap));
                        $namaTampil = $namaParts[0];
                        
                        if (count($namaParts) > 1) {
                            $namaTampil .= ' ***';
                        }
                        
                        echo "<tr>
                                <td>$namaTampil</td>
                                    <td>" . htmlspecialchars($row['tanggal']) . "</td>
                                    <td class='saran-message'>" . nl2br(htmlspecialchars($row['pesan'])) . "</td>
                                    <td>
                                        " . (!empty($row['kasi_respon']) ? 
                                        '<span class="badge bg-success">Sudah direspon</span>' : 
                                        '<span class="badge bg-warning text-dark">Belum direspon</span>') . "
                                    </td>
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
                                        <button class='btn btn-info btn-sm' 
                                            data-bs-toggle='modal' 
                                            data-bs-target='#responModal' 
                                            data-respon='" . htmlspecialchars($row['kasi_respon'] ?? 'Belum ada respon') . "'>
                                            Detail
                                        </button>
                                    </td>
                                    <td class='upvote-count'>" . htmlspecialchars($row['upvote']) . "</td>
                                    <td>
                                        <form action='/controllers/upvote.php' method='post' style='display:inline;'>
                                            <input type='hidden' name='saran_id' value='" . htmlspecialchars($row['id']) . "'>
                                            <button type='submit' class='btn btn-outline-danger btn-sm'>Upvote</button>
                                        </form>
                                    </td>
                            </tr>";
                            echo "<tr>

                                </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Modal untuk menampilkan detail respon KASI -->
    <div class="modal fade" id="responModal" tabindex="-1" aria-labelledby="responModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="responModalLabel">Detail Respon KASI</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="responDetail">Belum ada respon.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Script untuk mengisi modal dengan respon KASI
        const responModal = document.getElementById('responModal');
        responModal.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget; // Tombol yang diklik
            const respon = button.getAttribute('data-respon'); // Ambil respon dari data attribute
            const modalBody = responModal.querySelector('#responDetail');
            modalBody.textContent = respon; // Set isi modal dengan respon KASI
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>