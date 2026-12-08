/* =============================================
   main.js — UI interactions
   ============================================= */

// ----- Navbar scroll effect -----
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
  navbar.classList.toggle('scrolled', window.scrollY > 40);
});

// ----- Contact form -----
const form = document.getElementById('contactForm');
const formSuccess = document.getElementById('formSuccess');

form.addEventListener('submit', (e) => {
  e.preventDefault();
  formSuccess.classList.add('visible');
  form.reset();
  setTimeout(() => formSuccess.classList.remove('visible'), 5000);
});

// ----- Footer year -----
document.getElementById('year').textContent = new Date().getFullYear();
