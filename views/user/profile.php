<?php
session_start();
require_once __DIR__ . '/../../config/koneksi.php';

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../views/auth/login_user.php");
    exit();
}

// Ambil data pengguna dari database
$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Fungsi untuk sanitasi output
function sanitizeOutput($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// Handle form submission untuk update nomor telepon
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone_number = mysqli_real_escape_string($conn, $_POST['phone_number']);
    
    $update_query = "UPDATE users SET phone_number = ? WHERE id = ?";
    $update_stmt = $conn->prepare($update_query);
    $update_stmt->bind_param("si", $phone_number, $user_id);
    
    if ($update_stmt->execute()) {
        $_SESSION['phone_number'] = $phone_number;
        $_SESSION['success'] = "Profile updated successfully!";
        header("Refresh:0");
        exit();
    } else {
        $_SESSION['error'] = "Gagal update profile: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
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
                    <img src="../../assets/profile_pictures/<?= htmlspecialchars($user['profile_picture'] ?? 'default.png') ?>" 
                        alt="Foto Profil" 
                        class="rounded-circle" 
                        width="40" 
                        height="40"
                        style="object-fit: cover;">
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownUser ">
                    <li><a class="dropdown-item" href="profile.php">Profil</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="../../views/auth/logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
    
    <!-- Navbar Bawah -->
    <div class="container-fluid bg-danger text-white d-flex align-items-center py-2 rounded-bottom-3 shadow">
        <div class="d-flex gap-4 align-items-center">
            <div><i class="bi bi-telephone-fill"></i> (024) 6733131</div>
            <div><i class="bi bi-envelope-fill"></i> kelurahanplasa@gmail.com</div>
        </div>
    </div>

    <div class="container mt-4">
        <section class="row border rounded-4 p-3 bg-white shadow box-area">
            <h2 class="mb-4 fw-bold">Profil Pengguna</h2>
            
            <!-- Bagian Kiri - Foto Profil -->
            <div class="col-md-4 text-center">
                <?php
                $cache_buster = '?t=' . time();
                $profile_pic = $_SESSION['profile_picture'] ?? 'default.png';
                $profile_path = '../../assets/profile_pictures/' . $profile_pic . $cache_buster;
                ?>
                
                <img src="<?= $profile_path ?>" 
                    class="img-thumbnail rounded-circle mb-3" 
                    style="width: 200px; height: 200px; object-fit: cover;" 
                    alt="Foto Profil"
                    id="currentProfilePic">
                
                <form id="uploadForm" enctype="multipart/form-data">
                    <div class="mb-3">
                        <input type="file" 
                            class="form-control" 
                            name="profile_picture" 
                            accept="image/*"
                            id="fileInput"
                            required>
                        <div class="invalid-feedback" id="fileError"></div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100" id="uploadButton">
                        <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                        Ubah Foto Profile
                    </button>
                </form>
            </div>

            <!-- Bagian Kanan - Data Profil -->
            <div class="col-md-8">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" 
                            class="form-control" 
                            value="<?= sanitizeOutput($user['username']) ?>" 
                            readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">NIK</label>
                        <input type="text" 
                            class="form-control" 
                            value="<?= sanitizeOutput($user['nik']) ?>" 
                            readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nomor HP</label>
                        <input type="tel" 
                            class="form-control" 
                            name="phone_number" 
                            pattern="08[0-9]{9,12}"  
                            title="Format: 08xxxxxxxxxx" 
                            value="<?= sanitizeOutput($user['phone_number'] ?? '') ?>"
                            required>
                    </div>

                    <button type="submit" class="btn btn-danger w-100">Simpan Perubahan</button>
                    
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <a href="../user/user_dashboard.php" class="btn btn-outline-danger">
                                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </div>

    <!-- Script untuk Upload Profil AJAX -->
    <script>
    document.getElementById('uploadForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const fileInput = document.getElementById('fileInput');
    const uploadButton = document.getElementById('uploadButton');
    const spinner = uploadButton.querySelector('.spinner-border');
    const fileError = document.getElementById('fileError');
    
    // Validasi file
    if (!fileInput.files[0]) {
        fileError.textContent = 'Pilih file terlebih dahulu';
        fileInput.classList.add('is-invalid');
        return;
    }

    try {
        uploadButton.disabled = true;
        spinner.classList.remove('d-none');
        
        const formData = new FormData();
        formData.append('profile_picture', fileInput.files[0]);

        const response = await fetch('/saran/controllers/proses_upload_profile.php', {
            method: 'POST',
            body: formData
        });

        const responseText = await response.text();
        const result = responseText.length > 0 ? JSON.parse(responseText) : {};

        if (!response.ok) {
            throw new Error(result.message || responseText);
        }

        if (result.status === 'success') {
            const img = document.getElementById('currentProfilePic');
            img.src = `../../assets/profile_pictures/${result.filename}?t=${new Date().getTime()}`;
            showAlert('success', result.message);
        } else {
            throw new Error(result.message || 'Upload failed');
        }
    } catch (error) {
            console.error('Upload error:', error);
            const errorMessage = error.message.includes('Server error:') ? 
                error.message : 
                'Gagal mengupload file';
            showAlert('danger', errorMessage);
            fileError.textContent = errorMessage;
            fileInput.classList.add('is-invalid');
        } finally {
            uploadButton.disabled = false;
            spinner.classList.add('d-none');
        }
    });

    function showAlert(type, message) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show mt-3`;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        const container = document.querySelector('.container.mt-4');
        container.insertBefore(alertDiv, container.firstChild);
        
        setTimeout(() => alertDiv.remove(), 5000);
    }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>