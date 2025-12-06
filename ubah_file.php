<?php
require 'config.php';
if (!is_logged_in()) header('Location:index.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_FILES['profile_pic']['name'])) {
    $file = $_FILES['profile_pic'];
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $allowed = ['jpg','jpeg','png','gif'];
    
    if (!in_array(strtolower($ext), $allowed)) {
        die("Format file tidak diperbolehkan.");
    }

    $fname = uniqid('profile_') . '.' . $ext;
    $dest = __DIR__ . '/uploads/' . $fname;

    if (move_uploaded_file($file['tmp_name'], $dest)) {
        // Update foto profil user
        $stmt = $pdo->prepare("UPDATE users SET profile_pic = ? WHERE id = ?");
        $stmt->execute([$fname, $_SESSION['user_id']]);

        // Redirect kembali ke dashboard
        header("Location: dashboard.php");
        exit;
    } else {
        die("Gagal upload file.");
    }
} else {
    die("Tidak ada file yang dipilih.");
}
?>
    