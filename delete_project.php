<?php
require 'config.php';
if (!is_logged_in()) header('Location: index.php');

$id = $_GET['id'] ?? null;
if (!$id) die("Project ID tidak valid.");

// delete project
$stmt = $pdo->prepare("DELETE FROM projects WHERE id=? AND user_id=?");
$stmt->execute([$id, $_SESSION['user_id']]);

header("Location: dashboard.php");
exit;
?>
