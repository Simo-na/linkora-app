document.addEventListener('DOMContentLoaded', () => {
  const providerPortrait = document.querySelector('.provider-profile-view .profile-portrait');
  const providerSidebarImage = document.querySelector('.sidebar-user .sidebar-avatar img');
  if (providerPortrait && providerSidebarImage) {
    providerPortrait.innerHTML = '';
    const image = providerSidebarImage.cloneNode(true);
    image.alt = 'Provider profile picture';
    providerPortrait.appendChild(image);
  }

  const toggle = document.querySelector('.menu-toggle');
  const nav = document.querySelector('.site-nav');
  if (!toggle || !nav) return;
  toggle.addEventListener('click', () => {
    const isOpen = nav.classList.toggle('is-open');
    toggle.setAttribute('aria-expanded', String(isOpen));
    toggle.querySelector('i').className = isOpen ? 'fa-solid fa-xmark' : 'fa-solid fa-bars';
  });
  nav.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => {
    nav.classList.remove('is-open'); toggle.setAttribute('aria-expanded', 'false');
  }));
});
