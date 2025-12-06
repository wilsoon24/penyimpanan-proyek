<?php
session_start();
require 'config.php';

if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("UPDATE users SET remember_token = NULL WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
}

session_destroy();
setcookie("remember_token", "", time() - 3600, "/");

header("Location: login.php");
exit;
?>
