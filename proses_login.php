<?php
session_start();
require 'config.php';

if (empty($_POST['username']) || empty($_POST['password'])) {
    header("Location: login.php?msg=empty");
    exit;
}

$username = trim($_POST['username']);
$password = trim($_POST['password']);

$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {

    // SIMPAN SESSION
    $_SESSION['user_id'] = $user['id'];

    // GENERATE TOKEN UNIK
    $token = bin2hex(random_bytes(32));

    // SIMPAN KE DATABASE
    $update = $pdo->prepare("UPDATE users SET remember_token = ? WHERE id = ?");
    $update->execute([$token, $user['id']]);

    // SIMPAN COOKIE 30 HARI
    setcookie("remember_token", $token, time() + (86400 * 30), "/", "", false, true);

    header("Location: dashboard.php");
    exit;

} else {
    header("Location: login.php?msg=wrong");
    exit;
}
?>
