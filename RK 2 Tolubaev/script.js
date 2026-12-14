const slides = document.querySelectorAll('.slide');
const dots = document.querySelectorAll('.dot');
const slider = document.querySelector('.slider');
let current = 0;
let timer;
let paused = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function showSlide(index) {
    current = (index + slides.length) % slides.length;
    slides.forEach((slide, i) => {
        slide.hidden = i !== current;
        slide.classList.toggle('shown', i === current);
        dots[i].classList.toggle('active', i === current);
        dots[i].setAttribute('aria-pressed', i === current);
    });
}

function start() {
    clearInterval(timer);
    if (!paused && !document.hidden && !slider.matches(':hover') && !slider.contains(document.activeElement)) {
        timer = setInterval(() => showSlide(current + 1), 5000);
    }
}

if (slides.length > 1) {
    const pause = document.querySelector('#pause');
    function updatePause() {
        pause.textContent = paused ? '▶' : 'Ⅱ';
        pause.setAttribute('aria-label', paused ? 'Продолжить слайд-шоу' : 'Приостановить слайд-шоу');
    }
    document.querySelector('#prev').addEventListener('click', () => { showSlide(current - 1); start(); });
    document.querySelector('#next').addEventListener('click', () => { showSlide(current + 1); start(); });
    dots.forEach((dot, i) => dot.addEventListener('click', () => { showSlide(i); start(); }));
    pause.addEventListener('click', () => { paused = !paused; updatePause(); start(); });
    slider.addEventListener('mouseenter', () => clearInterval(timer));
    slider.addEventListener('mouseleave', start);
    slider.addEventListener('focusin', () => clearInterval(timer));
    slider.addEventListener('focusout', () => setTimeout(start, 0));
    slider.addEventListener('keydown', event => {
        if (event.key === 'ArrowRight' || event.key === 'ArrowLeft') {
            event.preventDefault();
            showSlide(current + (event.key === 'ArrowRight' ? 1 : -1));
        }
    });
    document.addEventListener('visibilitychange', start);
    updatePause();
    start();
}

const login = document.querySelector('#login');
if (login) {
    function openLogin() {
        login.open = true;
        login.querySelector('input[type="email"]').focus();
    }
    document.querySelectorAll('.open-login').forEach(link => {
        link.addEventListener('click', event => {
            event.preventDefault();
            window.scrollTo({ top: 0, behavior: 'instant' });
            openLogin();
        });
    });
    if (location.hash === '#login') openLogin();
}

document.addEventListener('click', event => {
    document.querySelectorAll('.account-menu[open]').forEach(menu => {
        if (!menu.contains(event.target) && !event.target.closest('.open-login')) menu.open = false;
    });
});
document.addEventListener('keydown', event => {
    if (event.key === 'Escape') {
        document.querySelectorAll('.account-menu[open]').forEach(menu => { menu.open = false; });
    }
});
