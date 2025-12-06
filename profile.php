<?php
require 'config.php';
if (!is_logged_in()) header('Location:index.php');
$user = current_user($pdo);
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $new = trim($_POST['username'] ?? '');
        if ($new === '') $msg = "Username tidak boleh kosong.";
        else {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
            $stmt->execute([$new, $user['id']]);
            if ($stmt->fetch()) $msg = "Username sudah dipakai.";
            else {
                $stmt = $pdo->prepare("UPDATE users SET username = ? WHERE id = ?");
                $stmt->execute([$new, $user['id']]);
                $_SESSION['user_id'] = $user['id'];
                $msg = "Profil diperbarui.";
            }
        }

        $old = $_POST['old_password'] ?? '';
        $newp = $_POST['new_password'] ?? '';
        if ($old && $newp) {
            $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->execute([$user['id']]);
            $row = $stmt->fetch();
            if ($row && password_verify($old, $row['password'])) {
                $hash = password_hash($newp, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->execute([$hash, $user['id']]);
                $msg .= " Password diperbarui.";
            } else $msg .= " Password lama salah.";
        }

        if (!empty($_FILES['profile_pic']['name'])) {
            $file = $_FILES['profile_pic'];
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $allowed = ['jpg','jpeg','png','gif'];
            if (in_array(strtolower($ext), $allowed)) {
                $fname = uniqid('pf_').'.'.$ext;
                $dest = __DIR__.'/uploads/'.$fname;
                if (move_uploaded_file($file['tmp_name'], $dest)) {
                    $stmt = $pdo->prepare("UPDATE users SET profile_pic = ? WHERE id = ?");
                    $stmt->execute([$fname, $user['id']]);
                    $msg .= " Foto profil diperbarui.";
                } else $msg .= " Gagal mengupload foto.";
            } else $msg .= " Format gambar tidak diperbolehkan.";
        }

        $user = current_user($pdo);
    }

    if (isset($_POST['save_exit'])) {
        header("Location: dashboard.php");
        exit;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Profil - <?=htmlspecialchars($user['username'])?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
<style>
:root{
  --bg:#0d1117; --card:#161b22; --text:#c9d1d9; --accent:#58a6ff; --muted:#8b949e;
}
body.light{--bg:#f5f6fa; --card:#fff; --text:#222; --accent:#1f6feb; --muted:#666;}
*{box-sizing:border-box;margin:0;padding:0;font-family:'Inter',sans-serif;}
body{background:var(--bg);color:var(--text);transition:0.3s;}
.container{
    max-width:500px;
    margin:50px auto;
    padding:30px;
    background:var(--card);
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.5);
    text-align:center;
    position:relative;
}
h2{font-size:1.8rem;margin-bottom:25px;}
.msg{padding:12px;margin-bottom:20px;border-radius:12px;background:rgba(255,255,255,0.05);}
.profile-pic-wrap{
    position:relative;
    width:140px;height:140px;
    margin:0 auto 25px;
    border-radius:50%;
    overflow:hidden;
    cursor:pointer;
    border:3px solid var(--accent);
}
.profile-pic-wrap img{
    width:100%;height:100%;object-fit:cover;transition:0.3s;
}
.profile-pic-wrap:hover img{transform:scale(1.05);}
.add-overlay{
    position:absolute;inset:0;border-radius:50%;
    background:rgba(0,0,0,0.4);
    display:flex;align-items:center;justify-content:center;
    font-size:2.5rem;color:#fff;opacity:0;transition:0.3s;
}
.profile-pic-wrap:hover .add-overlay{opacity:1;}
input[type=text], input[type=password], input[type=file]{
    width:100%;padding:12px;margin:10px 0;border-radius:12px;border:1px solid rgba(255,255,255,0.1);background:transparent;color:var(--text);
}
button{
    width:48%;padding:12px 0;border-radius:12px;border:none;background:var(--accent);color:#fff;font-weight:600;cursor:pointer;transition:0.3s;margin-top:10px;margin-right:4%;} 
button:last-child{margin-right:0;}
button:hover{opacity:0.85;transform:translateY(-2px);}
.btn-ghost{width:100%;padding:12px;margin-top:15px;text-align:center;border-radius:12px;border:1px solid rgba(255,255,255,0.2);color:var(--text);}

/* tombol X atas kanan */
.close-btn{
    position:absolute;top:15px;right:15px;
    font-size:1.8rem;color:var(--muted);
    cursor:pointer;transition:0.3s;
}
.close-btn:hover{color:var(--accent);}
</style>
</head>
<body>
<div class="container">
  <span class="close-btn" onclick="window.location.href='dashboard.php'"><i class='bx bx-x'></i></span>
  <h2>Profil Akun</h2>
  <?php if($msg): ?><div class="msg"><?=htmlspecialchars($msg)?></div><?php endif; ?>

 <!-- Foto Profil -->
<form method="post" enctype="multipart/form-data" action="ubah_file.php">
  <label class="profile-pic-wrap" style="cursor:pointer; position:relative; display:inline-block;">
    <img src="<?=htmlspecialchars($user['profile_pic'] ? 'uploads/'.$user['profile_pic'] : 'https://via.placeholder.com/140?text=+')?>" 
         alt="Profile" style="border-radius:50%; width:140px; height:140px; object-fit:cover;">
    <?php if(!$user['profile_pic']): ?>
      <div class="add-overlay" style="position:absolute; inset:0; display:flex; justify-content:center; align-items:center; background:rgba(0,0,0,0.3); border-radius:50%;">
        <i class='bx bx-plus' style="color:white; font-size:2rem;"></i>
      </div>
    <?php endif; ?>
    <input type="file" name="profile_pic" accept="image/*" style="display:none;" onchange="this.form.submit()">
  </label>
</form>


    <!-- Username & Password -->
    <input type="text" name="username" value="<?=htmlspecialchars($user['username'])?>" placeholder="Username" required>
    <input type="password" name="old_password" placeholder="Password lama">
    <input type="password" name="new_password" placeholder="Password baru">

    <div style="display:flex;justify-content:space-between;">
      <button type="submit" name="update_profile">Simpan</button>
      <button type="submit" name="save_exit">Simpan & Keluar</button>
    </div>
  </form>
</div>

<script>
document.querySelector('.profile-pic-wrap').addEventListener('click', function(){
  this.querySelector('input[type=file]').click();
});
</script>
</body>
</html>
