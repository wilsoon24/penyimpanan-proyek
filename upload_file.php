<?php
require 'config.php';
if (!is_logged_in()) header('Location: index.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $project_id = $_POST['project_id'] ?? null;
    if (!$project_id) die("Project ID tidak valid.");

    if (!empty($_FILES['file']['name'])) {
        $file = $_FILES['file'];
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg','jpeg','png','pdf','docx','zip'];
        if (!in_array(strtolower($ext), $allowed)) die("Format file tidak diperbolehkan.");

        $fname = uniqid('file_').'.'.$ext;
        $dest = __DIR__.'/uploads/'.$fname;
        if (move_uploaded_file($file['tmp_name'], $dest)) {
            $stmt = $pdo->prepare("INSERT INTO userfilee (user_id, file_path, created_a) VALUES (?, ?, NOW())");
            $stmt->execute([$_SESSION['user_id'], $fname]);
            header("Location: dashboard.php");
            exit;
        } else {
            die("Gagal upload file.");
        }
    } else {
        die("Tidak ada file yang dipilih.");
    }
}
?>
