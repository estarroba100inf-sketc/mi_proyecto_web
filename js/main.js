// ============================================
//   UE INGAVI – main.js
// ============================================
// TODO: Revisar la optimización de este archivo php
document.addEventListener('DOMContentLoaded', () => {

  /* ---- NAVBAR: scroll shadow + active link ---- */
  const navbar  = document.getElementById('navbar');
  const navLinks = document.querySelectorAll('.nav-link');
  const sections = document.querySelectorAll('section[id]');

  window.addEventListener('scroll', () => {
    // shadow
    navbar.classList.toggle('scrolled', window.scrollY > 30);

    // back-to-top
    document.getElementById('backTop').classList.toggle('visible', window.scrollY > 400);

    // active nav link
    let current = '';
    sections.forEach(sec => {
      if (window.scrollY >= sec.offsetTop - 100) current = sec.id;
    });
    navLinks.forEach(link => {
      link.classList.remove('active');
      if (link.getAttribute('href') === `#${current}`) link.classList.add('active');
    });
  });

  /* ---- MOBILE MENU ---- */
  const toggle  = document.getElementById('navToggle');
  const navMenu = document.getElementById('navMenu');

  toggle.addEventListener('click', () => {
    navMenu.classList.toggle('open');
    toggle.querySelector('i').className =
      navMenu.classList.contains('open') ? 'fas fa-times' : 'fas fa-bars';
  });

  // close menu on link click
  navLinks.forEach(link => {
    link.addEventListener('click', () => {
      navMenu.classList.remove('open');
      toggle.querySelector('i').className = 'fas fa-bars';
    });
  });

  /* ---- CONTACT FORM ---- */
  const form    = document.getElementById('contactForm');
  const success = document.getElementById('formSuccess');

  if (form) {
    form.addEventListener('submit', e => {
      e.preventDefault();
      form.style.display  = 'none';
      success.style.display = 'block';
    });
  }

  /* ---- SCROLL REVEAL (Intersection Observer) ---- */
  const revealEls = document.querySelectorAll(
    '.module-card, .news-card, .doc-card, .schedule-item, .about-card, .contact-item'
  );

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity    = '1';
        entry.target.style.transform  = 'translateY(0)';
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12 });

  revealEls.forEach((el, i) => {
    el.style.opacity   = '0';
    el.style.transform = 'translateY(28px)';
    el.style.transition = `opacity .55s ease ${i * 0.07}s, transform .55s ease ${i * 0.07}s`;
    observer.observe(el);
  });

  /* ---- BACK TO TOP ---- */
  document.getElementById('backTop').addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });

  /* ---- ACTIVE year in footer (auto-update) ---- */
  const yr = document.querySelector('.footer-bottom-inner span');
  if (yr) yr.textContent = yr.textContent.replace('2026', new Date().getFullYear());

});
