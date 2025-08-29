
document.addEventListener('DOMContentLoaded', () => {
  
  const hash = window.location.hash;
  if (hash === '#cta') {
    const formCard = document.querySelector('.rgb-form-card');
    formCard?.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }
});
