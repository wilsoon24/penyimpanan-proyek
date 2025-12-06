<?php
session_start();

/* -----------------------------
   Database Connection
------------------------------ */
$db_host = 'localhost';
$db_name = 'projects_db';
$db_user = 'root';
$db_pass = '';

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO(
        "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4",
        $db_user,
        $db_pass,
        $options
    );
} catch (Exception $e) {
    die("DB Connection failed: " . $e->getMessage());
}

/* -----------------------------
   AUTO LOGIN WITH COOKIE
------------------------------ */

// Jika belum login tetapi ada remember_token
if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_token'])) {

    $token = $_COOKIE['remember_token'];

    // Ambil user berdasarkan token
    $stmt = $pdo->prepare("SELECT id FROM users WHERE remember_token = ? LIMIT 1");
    $stmt->execute([$token]);
    $user = $stmt->fetch();

    if ($user) {
        // Set session auto-login
        $_SESSION['user_id'] = $user['id'];
    }
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}
function current_user($pdo) {
    if (!is_logged_in()) return null;

    $stmt = $pdo->prepare("SELECT id, username, email, profile_pic FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);

    return $stmt->fetch();
}
?>
