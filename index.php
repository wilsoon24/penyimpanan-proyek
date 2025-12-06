<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Storage Project | Login</title>
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:"Poppins",sans-serif;}
body{
  height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  background:#0d1117; /* Dark bg sesuai dashboard */
  overflow:hidden;
  transition:0.3s;
}

/* Container utama */
.container{
  width:850px;
  height:520px;
  background:#161b22; /* card color dashboard */
  border-radius:30px;
  display:flex;
  position:relative;
  overflow:hidden;
  box-shadow:0 0 40px rgba(88,166,255,0.35); /* accent shadow */
}

/* Panel kiri (login/register) */
.form-container{
  width:50%;
  height:100%;
  background:#161b22; /* card color */
  padding:50px;
  position:absolute;
  left:0;
  transition:0.7s ease;
  color:#c9d1d9; /* text color */
}
.form-container h2{
  margin-bottom:20px;
  color:#58a6ff; /* accent color */
  font-size:32px;
  font-weight:700;
}
.input-group{
  position:relative;
}
.form-container input{
  width:100%;
  padding:12px 40px 12px 14px; /* space untuk icon mata */
  margin:10px 0;
  border-radius:10px;
  outline:none;
  border:1px solid rgba(255,255,255,0.1);
  background:rgba(255,255,255,0.05);
  color:#c9d1d9;
  font-size:15px;
  transition:.3s ease;
}
.form-container input:focus{
  border-color:#58a6ff;
  box-shadow:0 0 8px #58a6ff;
}
.form-container .toggle-password{
  position:absolute;
  top:50%;
  right:12px;
  transform:translateY(-50%);
  cursor:pointer;
  color:#58a6ff;
  font-size:1.2rem;
}

/* Button */
button{
  width:100%;
  padding:13px;
  margin-top:18px;
  border:none;
  border-radius:10px;
  background:#58a6ff;
  color:white;
  font-size:17px;
  cursor:pointer;
  transition:0.3s;
  font-weight:600;
  box-shadow:0 0 10px rgba(88,166,255,0.4);
}
button:hover{ background:#1f6feb; }

/* Panel kanan dekorasi */
.side-panel{
  width:50%;
  height:100%;
  background:linear-gradient(135deg,#0d1117,#161b22);
  color:#c9d1d9;
  padding:40px;
  position:absolute;
  right:0;
  display:flex;
  justify-content:center;
  align-items:center;
  flex-direction:column;
  text-align:center;
  transition:0.7s ease;
}
.side-panel h1{ font-size:36px; margin-bottom:10px; color:#58a6ff; }
.side-panel p{ max-width:300px; margin-bottom:20px; opacity:0.9; font-weight:300; }
.side-panel button{
  width:auto;
  padding:12px 30px;
  border-radius:30px;
  background:#58a6ff;
  color:white;
  font-weight:700;
  box-shadow:0 0 10px rgba(88,166,255,0.4);
}
.side-panel button:hover{ background:#1f6feb; }

/* REGISTER MODE */
.container.active .form-container{ left:50%; }
.container.active .side-panel{ right:50%; }

/* ALERT */
#alertContainer{position:fixed;top:20px;right:20px;z-index:9999;}
.alert{
  padding:12px 20px;
  margin-top:10px;
  border-radius:12px;
  box-shadow:0 4px 12px rgba(0,0,0,0.5);
  color:#fff;
  font-weight:600;
  min-width:220px;
  max-width:300px;
  transition:0.3s ease, opacity 0.3s ease, transform 0.3s ease;
  cursor:pointer;
  opacity:0;
  transform:translateY(-20px);
}
.alert.success{background:#12d47c;} /* hijau sukses */
.alert.error{background:#ff5c5c;}   /* merah error */
</style>
</head>
<body>

<div class="container" id="panel">
  <!-- LOGIN FORM -->
  <div class="form-container" id="loginForm">
    <h2>Login</h2>
    <form action="proses_login.php" method="POST">
      <div class="input-group">
        <input type="text" name="username" placeholder="Username" required>
      </div>
      <div class="input-group">
        <input type="password" name="password" placeholder="Password" id="passwordInput" required>
        <i class='bx bx-show toggle-password' onclick="togglePassword()"></i>
      </div>
      <button type="submit">Masuk</button>
    </form>
  </div>

  <!-- SLIDER PANEL -->
  <div class="side-panel">
    <h1>Halo, Selamat Datang!</h1>
    <p>Belum punya akun? Klik tombol di bawah untuk membuat akun baru.</p>
    <button onclick="showSignUp()">Sign Up →</button>
  </div>
</div>

<!-- Tempat alert -->
<div id="alertContainer"></div>

<script>
// Slide register
function showSignUp(){
  document.getElementById("panel").classList.toggle("active");
  const loginForm = document.getElementById("loginForm");
  if(document.getElementById("panel").classList.contains("active")){
    setTimeout(() => {
      loginForm.innerHTML = `
        <h2>Buat Akun</h2>
        <form action="proses_register.php" method="POST">
          <div class="input-group">
            <input type="text" name="username" placeholder="Username" required>
          </div>
          <div class="input-group">
            <input type="email" name="email" placeholder="Email" required>
          </div>
          <div class="input-group">
            <input type="password" name="password" placeholder="Password" id="passwordInput" required>
            <i class='bx bx-show toggle-password' onclick="togglePassword()"></i>
          </div>
          <button type="submit">Register</button>
        </form>
      `;
    }, 300);
  } else {
    setTimeout(() => {
      loginForm.innerHTML = `
        <h2>Login</h2>
        <form action="proses_login.php" method="POST">
          <div class="input-group">
            <input type="text" name="username" placeholder="Username" required>
          </div>
          <div class="input-group">
            <input type="password" name="password" placeholder="Password" id="passwordInput" required>
            <i class='bx bx-show toggle-password' onclick="togglePassword()"></i>
          </div>
          <button type="submit">Masuk</button>
        </form>
      `;
    }, 300);
  }
}

// Toggle password
function togglePassword(){
  const input = document.getElementById('passwordInput');
  const icon = document.querySelector('.toggle-password');
  if(input.type === 'password'){
    input.type = 'text';
    icon.classList.replace('bx-show','bx-hide');
  } else{
    input.type = 'password';
    icon.classList.replace('bx-hide','bx-show');
  }
}

// Fungsi alert
function showAlert(message, type='success', duration=3000){
  const container = document.getElementById('alertContainer');
  const alertEl = document.createElement('div');
  alertEl.className = 'alert ' + type;
  alertEl.textContent = message;
  alertEl.addEventListener('click', ()=>alertEl.remove());
  container.appendChild(alertEl);
  setTimeout(()=>{ alertEl.style.opacity='1'; alertEl.style.transform='translateY(0)'; },50);
  setTimeout(()=>{ alertEl.style.opacity='0'; alertEl.style.transform='translateY(-20px)'; setTimeout(()=>alertEl.remove(),300); },duration);
}

// Tampilkan alert dari URL
window.addEventListener('DOMContentLoaded', ()=>{
  const urlParams = new URLSearchParams(window.location.search);
  const msg = urlParams.get('msg');
  if(msg === 'wrong'){
    showAlert('Username atau password salah!', 'error');
  } else if(msg === 'empty'){
    showAlert('Harap isi semua kolom!', 'error');
  } else if(msg === 'success'){
    showAlert('Login berhasil!', 'success');
  }
});
</script>

</body>
</html>
