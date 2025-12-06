<?php
require 'config.php';
if (!is_logged_in()) header("Location: index.php");

$id = $_GET['id'] ?? null;
if (!$id) die("ID tidak ditemukan.");

$stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$project = $stmt->fetch();

if (!$project) die("Project tidak ditemukan.");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Project</title>

<style>
    body {
        margin: 0;
        padding: 0;
        font-family: "Inter", "Poppins", sans-serif;
        background: #0d1117;          /* warna gelap dashboard */
        color: #e6e6e6;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .card-detail {
        width: 480px;
        background: #111827;          /* card gaya dashboard */
        padding: 30px;
        border-radius: 16px;
        border: 1px solid rgba(255,255,255,0.06);
        box-shadow: 0px 4px 14px rgba(0,0,0,0.4);
        animation: fade .35s ease-out;
    }

    @keyframes fade {
        from { opacity: 0; transform: translateY(15px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    h2 {
        margin: 0 0 20px;
        font-size: 22px;
        color: #dce7ff;
        letter-spacing: .3px;
    }

    .label {
        margin-top: 12px;
        margin-bottom: 5px;
        font-size: 14px;
        font-weight: 600;
        color: #9eb8dd;
    }

    .value {
        background: #0f172a;
        padding: 12px;
        border-radius: 10px;
        border: 1px solid rgba(255,255,255,0.05);
        font-size: 15px;
        color: #dfe7f3;
        word-break: break-word;
    }

    .value a {
        color: #7db2ff;
        text-decoration: none;
        font-weight: 500;
    }

    .value a:hover {
        color: #a9cdff;
    }

    .btn-back {
        display: inline-block;
        margin-top: 25px;
        background: #3b82f6;
        padding: 10px 18px;
        color: white;
        font-weight: 600;
        border-radius: 10px;
        text-decoration: none;
        transition: 0.2s;
    }

    .btn-back:hover {
        background: #2563eb;
        box-shadow: 0 0 10px rgba(59,130,246,0.35);
    }
</style>
</head>
<body>

<div class="card-detail">

    <h2><?= htmlspecialchars($project['title']) ?></h2>

    <div class="label">Link Project</div>
    <div class="value">
        <a href="<?= htmlspecialchars($project['link']) ?>" target="_blank">
            <?= htmlspecialchars($project['link']) ?>
        </a>
    </div>

    <div class="label">Deskripsi / Catatan</div>
    <div class="value">
        <?= nl2br(htmlspecialchars($project['note'] ?: "— Tidak ada catatan —")) ?>
    </div>

    <a class="btn-back" href="dashboard.php">← Kembali</a>

</div>

</body>
</html>
