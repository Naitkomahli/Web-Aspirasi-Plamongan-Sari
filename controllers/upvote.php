<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['saran_id'])) {
    $user_id = $_SESSION['user_id'];
    $saran_id = mysqli_real_escape_string($conn, $_POST['saran_id']);
    
    // Cek apakah user sudah pernah upvote
    $check_query = "SELECT * FROM upvote_log WHERE user_id = '$user_id' AND saran_id = '$saran_id'";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        $_SESSION['error'] = "Anda sudah melakukan upvote pada saran ini";
    } else {
        // Insert log upvote
        $log_query = "INSERT INTO upvote_log (user_id, saran_id) VALUES ('$user_id', '$saran_id')";
        
        if (mysqli_query($conn, $log_query)) {
            // Update jumlah upvote
            $update_query = "UPDATE saran SET upvote = upvote + 1 WHERE id = '$saran_id'";
            mysqli_query($conn, $update_query);
            $_SESSION['success'] = "Upvote berhasil!";
        } else {
            $_SESSION['error'] = "Error: " . mysqli_error($conn);
        }
    }
    
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
}

header("Location: user_dashboard.php");
exit();
?>