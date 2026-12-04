document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.getElementById('menuToggle');
  const menu = document.getElementById('mainMenu');
  if (!toggle || !menu) return;

  const closeMenu = () => {
    menu.classList.remove('open');
    toggle.classList.remove('open');
    toggle.setAttribute('aria-expanded', 'false');
    toggle.setAttribute('aria-label', 'Abrir menú');
  };

  toggle.addEventListener('click', () => {
    const opened = menu.classList.toggle('open');
    toggle.classList.toggle('open', opened);
    toggle.setAttribute('aria-expanded', String(opened));
    toggle.setAttribute('aria-label', opened ? 'Cerrar menú' : 'Abrir menú');
  });
  menu.querySelectorAll('a').forEach(link => link.addEventListener('click', closeMenu));
  document.addEventListener('keydown', event => { if (event.key === 'Escape') closeMenu(); });
  document.addEventListener('click', event => {
    if (!menu.contains(event.target) && !toggle.contains(event.target)) closeMenu();
  });
});

// Dropdown táctil: abre/cierra submenús sin impedir la navegación en escritorio.
document.querySelectorAll('.drop-trigger').forEach(trigger => {
  trigger.addEventListener('click', event => {
    const parent = trigger.closest('.nav-drop');
    if (window.matchMedia('(max-width: 680px)').matches && parent && parent.querySelector('.dropdown')) {
      event.preventDefault(); parent.classList.toggle('dropdown-open');
    }
  });
});
