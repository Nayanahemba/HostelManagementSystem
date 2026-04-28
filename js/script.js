/* ──────────────────────────────────────────────────────────────
   SCRIPT.JS  –  Smooth scroll, navbar, misc UI
   ────────────────────────────────────────────────────────────── */

// Smooth Scrolling
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href === '#') return; // let modal-trigger anchors pass
        const target = document.querySelector(href);
        if (target) {
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});

// Active nav on scroll
const navLinks = document.querySelectorAll('.nav-link');
const sections = document.querySelectorAll('section');

window.addEventListener('scroll', () => {
    let current = '';
    sections.forEach(section => {
        if (scrollY >= section.offsetTop - 200) current = section.getAttribute('id');
    });
    navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href')?.includes(current)) link.classList.add('active');
    });
});

// Mobile hamburger
const hamburger = document.querySelector('.hamburger');
const navMenu   = document.querySelector('.nav-menu');
if (hamburger) {
    hamburger.addEventListener('click', () => navMenu.classList.toggle('active'));
    navLinks.forEach(link => link.addEventListener('click', () => navMenu.classList.remove('active')));
}

// Minimum check-in date = today
const checkInDate = document.getElementById('checkIn');
if (checkInDate) checkInDate.setAttribute('min', new Date().toISOString().split('T')[0]);