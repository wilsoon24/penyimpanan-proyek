// overlay controls
const container = document.getElementById('container');
const registerBtn = document.getElementById('register');
const loginBtn = document.getElementById('login');

if (registerBtn) registerBtn.addEventListener('click', () => container.classList.add("right-panel-active"));
if (loginBtn) loginBtn.addEventListener('click', () => container.classList.remove("right-panel-active"));

// lamp toggle
const lamp = document.getElementById('lamp');
function applyMode(mode){
  if(mode === 'light'){
    document.body.classList.remove('dark');
    lamp.querySelector('.bulb').style.filter = 'drop-shadow(0 6px 16px rgba(56, 195, 185, .24))';
  } else {
    document.body.classList.add('dark');
    lamp.querySelector('.bulb').style.filter = 'none';
  }
  localStorage.setItem('mode', mode);
}
lamp.addEventListener('click', ()=>{
  const mode = document.body.classList.contains('dark') ? 'light' : 'dark';
  applyMode(mode);
});
// init
const saved = localStorage.getItem('mode') || 'dark';
applyMode(saved);
