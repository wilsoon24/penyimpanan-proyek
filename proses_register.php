<?php
include "config.php";

// Ambil data dari form
$username = trim($_POST['username']);
$email    = trim($_POST['email']);
$password = $_POST['password'];

// Validasi sederhana
if (empty($username) || empty($email) || empty($password)) {
    header("Location: index.php?msg=empty");
    exit;
}

try {
    // Cek apakah username atau email sudah ada
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $email]);
    if ($stmt->fetch()) {
        header("Location: index.php?msg=exists");
        exit;
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Simpan user baru
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->execute([$username, $email, $hashedPassword]);

    // Jika berhasil, redirect
    header("Location: index.php?msg=registered");
    exit;

} catch (PDOException $e) {
    // Jika terjadi error, tampilkan (sementara untuk debug)
    die("Database Error: " . $e->getMessage());
}
?>
