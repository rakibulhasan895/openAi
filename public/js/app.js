/* =============================================================
File: public/js/app.js
============================================================= */

(function(){
  // Enable tooltips
  document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el=>{
    new bootstrap.Tooltip(el)
  })

  // Theme toggle
  const btn = document.getElementById('btnTheme');
  const html = document.documentElement;
  function setTheme(mode){ html.setAttribute('data-theme', mode); localStorage.setItem('cop-theme', mode); }
  function getTheme(){ return localStorage.getItem('cop-theme') || 'dark'; }
  setTheme(getTheme());
  btn && btn.addEventListener('click', ()=> setTheme(getTheme()==='dark' ? 'light':'dark'))
})();
