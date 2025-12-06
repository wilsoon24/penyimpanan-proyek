<?php
require 'config.php';
if (!is_logged_in()) header('Location: index.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $link  = trim($_POST['link'] ?? '');
    $note  = trim($_POST['note'] ?? '');   // <-- benar

    if ($title === '' || $link === '') {
        die("Judul dan link wajib diisi.");
    }

    $stmt = $pdo->prepare("INSERT INTO projects (user_id, title, link, note, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmt->execute([$_SESSION['user_id'], $title, $link, $note]);

    header("Location: dashboard.php");
    exit;
}
?>
