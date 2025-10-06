// Activate top tabs (visual only)
document.querySelectorAll('#topTabs .nav-link').forEach(link=>{
  link.addEventListener('click', (e)=>{
    e.preventDefault();
    document.querySelectorAll('#topTabs .nav-link').forEach(a=>a.classList.remove('active'));
    link.classList.add('active');
  });
});

// Enable Send button
const input = document.getElementById('chatInput');
const send  = document.getElementById('btnSend');
function updateSend(){
  if(!input || !send) return;
  const enabled = input.value.trim().length > 0;
  send.disabled = !enabled;
  send.classList.toggle('enabled', enabled);
}
input?.addEventListener('input', updateSend);
updateSend();

send?.addEventListener('click', ()=>{
  if(send.disabled) return;
  input.value = '';
  updateSend();
});

// Sidebar collapse (visual toggle)
const collapseBtn = document.getElementById('btnCollapse');
const sidebar = document.getElementById('sidebar');
collapseBtn?.addEventListener('click', (e)=>{
  e.preventDefault();
  if(!sidebar) return;
  sidebar.classList.toggle('collapsed');
});


document.addEventListener('click', function (e) {
  const btn = e.target.closest('#btnCollapse');
  if (!btn) return;
  e.preventDefault();

  const sidebar = document.getElementById('sidebar');
  if (!sidebar) return;

  const collapsed = sidebar.classList.toggle('collapsed');
  sidebar.setAttribute('aria-expanded', collapsed ? 'false' : 'true');

  // remember state (optional)
  localStorage.setItem('sidebarCollapsed', collapsed ? '1' : '0');
});

// restore state on load
(function(){
  const sidebar = document.getElementById('sidebar');
  if (!sidebar) return;
  const collapsed = localStorage.getItem('sidebarCollapsed') === '1';
  if (collapsed) {
    sidebar.classList.add('collapsed');
    sidebar.setAttribute('aria-expanded', 'false');
  }
})();
