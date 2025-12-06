<?php
require 'config.php';
if (!is_logged_in()) header('Location:index.php');
$user = current_user($pdo);

$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE user_id = ? AND title LIKE ? ORDER BY created_at DESC");
    $stmt->execute([$user['id'], "%$q%"]);
} else {
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user['id']]);
}
$projects = $stmt->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard - <?=htmlspecialchars($user['username'])?></title>

<!-- Google Fonts & Icons -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

<style>
:root{
  --bg:#0d1117;
  --text:#c9d1d9;
  --card:#161b22;
  --accent:#58a6ff;
  --muted:#8b949e;
}
body.light{
  --bg:#f5f6fa;
  --text:#222;
  --card:#fff;
  --accent:#1f6feb;
  --muted:#666;
}

/* GLOBAL */
*{box-sizing:border-box;margin:0;padding:0;font-family:'Inter',sans-serif;}
body{background:var(--bg);color:var(--text);transition:0.3s;}
a{text-decoration:none;color:inherit;}

/* NAVBAR */
.navbar{
  position:sticky;
  top:0;
  left:0;
  right:0;
  z-index:999;
  display:flex;
  justify-content:space-between;
  align-items:center;
  flex-wrap:wrap;
  gap:12px;
  padding:12px 24px;
  background: rgba(22,27,34,0.85);
  backdrop-filter: blur(8px);
  transition:0.3s;
}
.navbar.scrolled{
  background: rgba(22,27,34,0.95);
  box-shadow: 0 4px 12px rgba(0,0,0,0.3);
}
.navbar .left{display:flex;align-items:center;gap:12px;}
.profile{display:flex;align-items:center;gap:12px;cursor:pointer;transition:0.3s;}
.profile img{width:52px;height:52px;border-radius:50%;object-fit:cover;border:2px solid rgba(255,255,255,0.1);transition:0.3s;}
.profile:hover img{transform:scale(1.1);}
.profile div{display:flex;flex-direction:column;}
.profile div .username{font-weight:700;font-size:1rem;}
.profile div .project-count{font-size:13px;color:var(--muted);}
.navbar .right{display:flex;align-items:center;gap:14px;flex-wrap:wrap;}
.searchbox input{padding:10px 14px;border-radius:12px;border:1px solid rgba(255,255,255,0.1);background:transparent;color:var(--text);width:240px;transition:0.3s;}
.searchbox input:focus{outline:none;border-color:var(--accent);}
.btn-primary{background:var(--accent);color:#fff;padding:10px 18px;border-radius:12px;border:none;font-weight:600;cursor:pointer;transition:0.3s;}
.btn-primary:hover{opacity:0.85;transform:translateY(-2px);}
.btn-ghost{background:transparent;border:1px solid rgba(255,255,255,0.2);color:var(--text);padding:10px 16px;border-radius:12px;transition:0.3s;}
.btn-ghost:hover{background:rgba(255,255,255,0.05);}
.toggle-mode{cursor:pointer;font-size:1.5rem;color:var(--accent);transition:0.3s;}
.toggle-mode:hover{opacity:0.8;}

/* CARD GRID */
.card-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:20px;margin-top:30px;}
.card{background:var(--card);border-radius:16px;padding:20px;box-shadow:0 10px 25px rgba(0,0,0,0.5);display:flex;flex-direction:column;justify-content:space-between;transition:0.3s;position:relative;}
.card:hover{transform:translateY(-6px);box-shadow:0 18px 35px rgba(0,0,0,0.6);}
.card h3{margin:0 0 8px 0;font-size:1.2rem;}
.card .note{font-size:13px;color:var(--muted);margin-bottom:8px;}
.card .created{font-size:12px;color:var(--muted);}
.card .actions{display:flex;gap:10px;margin-top:12px;flex-wrap:wrap;}

/* FLOATING BUTTONS */
.floating-btn{position:fixed;bottom:20px;right:20px;z-index:999;background:var(--accent);color:#fff;padding:14px 20px;border-radius:50px;cursor:pointer;backdrop-filter:blur(6px);transition:0.3s;}
.floating-btn:hover{opacity:0.95;transform:translateY(-2px);}
.logout-btn{position:fixed;bottom:20px;left:20px;z-index:999;background:rgba(255,255,255,0.1);color:var(--text);padding:12px 20px;border-radius:50px;font-weight:600;backdrop-filter:blur(6px);transition:0.3s;}
.logout-btn:hover{opacity:0.95;transform:translateY(-2px);}

/* MODAL */
.modal-bg{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);align-items:center;justify-content:center;z-index:1000;}
.modal-content{background:var(--card);padding:24px;border-radius:16px;width:90%;max-width:520px;position:relative;transition:0.3s;}
.modal-content input, .modal-content textarea{width:100%;padding:12px;margin:8px 0;border-radius:12px;border:1px solid rgba(255,255,255,0.1);background:transparent;color:var(--text);}
.modal-content textarea{resize:none;}
.modal-actions{display:flex;justify-content:flex-end;gap:8px;margin-top:12px;}
.close-modal{position:absolute;top:12px;right:12px;border:none;background:transparent;font-size:1.5rem;cursor:pointer;color:var(--muted);}
</style>
</head>
<body>

<div class="navbar" id="navbar">
  <div class="left">
    <div class="profile" onclick="location.href='profile.php'">
      <img src="<?= htmlspecialchars($user['profile_pic'] ? 'uploads/'. $user['profile_pic'] : 'https://via.placeholder.com/80?text=User') ?>" alt="profile">
      <div>
        <span class="username"><?=htmlspecialchars($user['username'])?></span>
        <span class="project-count"><?=count($projects)?> project(s)</span>
      </div>
    </div>
  </div>
  <div class="right">
    <form method="get" class="searchbox">
      <input name="q" placeholder="Search project title..." value="<?=htmlspecialchars($q)?>">
    </form>
    <span class="toggle-mode" id="toggleMode" title="Toggle Dark/Light"><i class='bx bx-moon'></i></span>
    <a href="logout.php" class="btn-ghost">Logout</a>
    <button id="addBtn" class="btn-primary">+ Tambah Proyek</button>
  </div>
</div>

<div class="app-wrap">
  <div class="card-grid">
    <?php if(empty($projects)): ?>
      <div style="grid-column:1/-1;color:var(--muted);padding:18px;border-radius:12px;text-align:center;background:rgba(255,255,255,0.03);">
        Belum ada project. Klik "Tambah Proyek" untuk menambah.
      </div>
    <?php else: foreach($projects as $p): ?>
      <div class="card">
        <h3><?=htmlspecialchars($p['title'])?></h3>
        <div class="note"><?=htmlspecialchars($p['note'] ? (strlen($p['note'])>90?substr($p['note'],0,90).'...':$p['note']) : 'Tidak ada catatan')?></div>
        <div class="created">Added: <?=htmlspecialchars($p['created_at'])?></div>
        <div class="actions">
          <a class="btn-primary" href="<?=htmlspecialchars($p['link'])?>" target="_blank">Open</a>
          <a class="btn-ghost" href="detail.php?id=<?= $p['id'] ?>">See More</a>
          <a class="btn-ghost" href="edit_project.php?id=<?= $p['id'] ?>">Edit</a>
          <a class="btn-ghost" href="delete_project.php?id=<?= $p['id'] ?>" onclick="return confirm('Hapus project ini?')">Delete</a>
        </div>
      </div>
    <?php endforeach; endif; ?>
  </div>
</div>

<!-- Floating Logout & Add -->
<a href="logout.php" class="logout-btn">Logout</a>

<!-- Modal Tambah -->
<div class="modal-bg" id="modalAdd">
  <div class="modal-content">
    <h3>Tambah Proyek</h3>
    <form method="post" action="add_project.php">
      <input name="title" placeholder="Judul proyek" required>
      <input name="link" placeholder="Link (https://...)" required>
      <textarea name="note" placeholder="Catatan (opsional)"></textarea>
      <div class="modal-actions">
        <button type="button" onclick="closeModal()" class="btn-ghost">Batal</button>
        <button class="btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Detail Modal -->
<div class="modal-bg" id="detailModal">
  <div class="modal-content" id="detailContent"></div>
</div>

<script>
// Navbar scroll effect
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', ()=>{
  if(window.scrollY > 20) navbar.classList.add('scrolled');
  else navbar.classList.remove('scrolled');
});

// Modal add project
const addBtn = document.getElementById('addBtn');
const addBtnFloating = document.getElementById('addBtnFloating');
const modalAdd = document.getElementById('modalAdd');
function closeModal(){ modalAdd.style.display='none'; }
addBtn.addEventListener('click', ()=>{ modalAdd.style.display='flex'; });
addBtnFloating.addEventListener('click', ()=>{ modalAdd.style.display='flex'; });

// Show project detail
function showDetail(data){
  const el = document.getElementById('detailContent');
  el.innerHTML = `<h3>${escapeHtml(data.title)}</h3>
    <p><strong>Link:</strong> <a href="${escapeHtml(data.link)}" target="_blank">${escapeHtml(data.link)}</a></p>
    <p><strong>Catatan:</strong> ${escapeHtml(data.note || 'Tidak ada')}</p>
    <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:10px">
      <button class="btn-ghost" onclick="document.getElementById('detailModal').style.display='none'">Tutup</button>
    </div>`;
  document.getElementById('detailModal').style.display='flex';
}

// Escape HTML
function escapeHtml(str){ if(!str) return ''; return String(str).replace(/[&<>"']/g,s=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'})[s]); }

// Dark/Light toggle
const toggle = document.getElementById('toggleMode');
toggle.addEventListener('click', ()=>{
  document.body.classList.toggle('light');
  const icon = toggle.querySelector('i');
  icon.classList.toggle('bx-sun');
  icon.classList.toggle('bx-moon');
});
</script>
</body>
</html>
