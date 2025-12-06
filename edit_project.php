<?php
require 'config.php';
if (!is_logged_in()) header('Location: index.php');

$id = $_GET['id'] ?? null;
if (!$id) die("Project ID tidak valid.");

// Ambil data project
$stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$project = $stmt->fetch();
if (!$project) die("Project tidak ditemukan.");

// Jika submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $link  = trim($_POST['link'] ?? '');
    $note  = trim($_POST['note'] ?? '');

    if ($title === '' || $link === '') die("Judul dan link wajib diisi.");

    $stmt = $pdo->prepare("UPDATE projects SET title=?, link=?, note=? WHERE id=? AND user_id=?");
    $stmt->execute([$title, $link, $note, $id, $_SESSION['user_id']]);

    header("Location: dashboard.php");
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Edit Project</title>

<style>
    body{
        margin:0;
        padding:0;
        background:#0d0d10;
        font-family:Arial;
        display:flex;
        align-items:center;
        justify-content:center;
        height:100vh;
        color:#fff;
    }

    .card{
        background:#15151a;
        width:420px;
        padding:30px;
        border-radius:18px;
        box-shadow:0 0 25px rgba(0,0,0,0.4);
        animation:fade 0.4s ease;
    }

    @keyframes fade {
        from{opacity:0; transform:translateY(20px);}
        to{opacity:1; transform:translateY(0);}
    }

    h2{
        text-align:center;
        margin-bottom:25px;
        font-size:24px;
    }

    label{
        font-size:14px;
        opacity:0.9;
    }

    input, textarea{
        width:100%;
        padding:12px;
        margin-top:6px;
        margin-bottom:18px;
        border:none;
        border-radius:10px;
        background:#1f1f25;
        color:#fff;
        outline:none;
        font-size:14px;
    }

    textarea{
        height:100px;
        resize:none;
    }

    .btn-save{
        width:100%;
        padding:12px;
        border:none;
        border-radius:10px;
        background:#4b7cff;
        color:white;
        cursor:pointer;
        font-size:15px;
        margin-bottom:12px;
        transition:0.25s;
    }

    .btn-save:hover{
        background:#3c64cc;
    }

    .btn-back{
        display:block;
        text-align:center;
        padding:10px;
        color:#bbb;
        text-decoration:none;
        transition:0.25s;
    }

    .btn-back:hover{
        color:#fff;
    }
</style>
</head>

<body>

<div class="card">
    <h2>Edit Project</h2>

    <form method="post">
        <label>Judul Project</label>
        <input type="text" name="title" value="<?= htmlspecialchars($project['title']) ?>" required>

        <label>Link Project</label>
        <input type="text" name="link" value="<?= htmlspecialchars($project['link']) ?>" required>

        <label>Catatan (opsional)</label>
        <textarea name="note"><?= htmlspecialchars($project['note'] ?? '') ?></textarea>

        <button class="btn-save" type="submit">Simpan Perubahan</button>
        <a class="btn-back" href="dashboard.php">Kembali</a>
    </form>
</div>

</body>
</html>
