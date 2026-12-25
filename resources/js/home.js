const root = document.documentElement;
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
const phoneQuery = window.matchMedia('(max-width: 720px)');

const word = document.querySelector('.home-word');
const pill = document.querySelector('[data-hero-pill]');
const video = document.querySelector('[data-hero-video]');
const toggle = document.querySelector('[data-hero-toggle]');
const nav = document.querySelector('[data-home-nav]');
const foot = document.querySelector('.home-hero-foot');
const rule = document.querySelector('[data-hero-rule]');
const paper = document.querySelector('.home-hero .home-paper');
const kicker = document.querySelector('.home-kicker');
const icons = document.querySelectorAll('.home-pill-icon, .home-pill-toggle');

const DURATION = 2100;
let introAnims = [];
let introBusy = false;

if (reduceMotion.matches) {
    root.classList.add('intro-done');
    window.clearTimeout(window.__introTimer);
}

/* ---- hero film: play / pause ---- */

function syncToggle() {
    if (!video || !toggle) return;
    const paused = video.paused;
    toggle.classList.toggle('is-paused', paused);
    toggle.setAttribute('aria-label', paused ? 'Play the film' : 'Pause the film');
}

if (video && toggle) {
    if (reduceMotion.matches) video.pause();
    video.addEventListener('play', syncToggle);
    video.addEventListener('pause', syncToggle);
    toggle.addEventListener('click', (event) => {
        event.stopPropagation();
        if (video.paused) video.play().catch(() => {});
        else video.pause();
        syncToggle();
    });
    video.play().catch(() => {});
    syncToggle();
}

/* ---- hero intro: hairline → slit → circle → pill ---- */

function buildIntro() {
    const stacked = phoneQuery.matches;
    const fs = parseFloat(getComputedStyle(word).fontSize) || 64;
    const em = (value) => value * fs;
    const finalW = stacked ? word.clientWidth : em(3.62);
    const finalH = stacked ? Math.min(finalW / 1.85, window.innerHeight * 0.44) : em(1.81);

    const items = [];
    const add = (el, keyframes) => { if (el) items.push({ el, keyframes }); };

    const geometry = stacked
        ? [
            { height: '1.5px', offset: 0, easing: 'linear' },
            { height: '1.5px', offset: 0.14, easing: 'cubic-bezier(.5,0,.3,1)' },
            { height: `${finalH * 0.10}px`, offset: 0.30, easing: 'cubic-bezier(.45,0,.3,1)' },
            { height: `${finalH * 0.55}px`, offset: 0.58, easing: 'cubic-bezier(.4,0,.2,1)' },
            { height: `${finalH}px`, offset: 1 },
        ]
        : [
            { width: `${em(0.012)}px`, offset: 0, easing: 'linear' },
            { width: `${em(0.012)}px`, offset: 0.14, easing: 'cubic-bezier(.5,0,.3,1)' },
            { width: `${em(0.16)}px`, offset: 0.30, easing: 'cubic-bezier(.45,0,.3,1)' },
            { width: `${em(1.81)}px`, offset: 0.58, easing: 'cubic-bezier(.4,0,.2,1)' },
            { width: `${finalW}px`, offset: 1 },
        ];
    add(pill, geometry);

    const clipFrom = stacked ? 'inset(0 50% 0 50%)' : 'inset(50% 0 50% 0)';
    add(pill, [
        { clipPath: clipFrom, offset: 0, easing: 'cubic-bezier(.4,0,.2,1)' },
        { clipPath: 'inset(0 0 0 0)', offset: 0.14 },
        { clipPath: 'inset(0 0 0 0)', offset: 1 },
    ]);

    const gaps = stacked ? [0.03, 0.03, 0.07, 0.10] : [0.026, 0.026, 0.05, 0.085];
    add(word, [
        { gap: `${em(gaps[0])}px`, offset: 0, easing: 'linear' },
        { gap: `${em(gaps[1])}px`, offset: 0.14, easing: 'cubic-bezier(.5,0,.3,1)' },
        { gap: `${em(gaps[2])}px`, offset: 0.58, easing: 'cubic-bezier(.4,0,.2,1)' },
        { gap: `${em(gaps[3])}px`, offset: 1 },
    ]);

    add(pill ? pill.querySelector('.home-pill-line') : null, [
        { opacity: 1, offset: 0, easing: 'linear' },
        { opacity: 1, offset: 0.14, easing: 'ease-out' },
        { opacity: 0, offset: 0.30 },
        { opacity: 0, offset: 1 },
    ]);

    add(paper, [
        { opacity: 0, offset: 0, easing: 'linear' },
        { opacity: 0, offset: 0.45, easing: 'ease-out' },
        { opacity: 1, offset: 0.78 },
        { opacity: 1, offset: 1 },
    ]);

    add(kicker, [
        { opacity: 0, transform: 'translateY(10px)', offset: 0, easing: 'linear' },
        { opacity: 0, transform: 'translateY(10px)', offset: 0.46, easing: 'cubic-bezier(.22,1,.36,1)' },
        { opacity: 1, transform: 'translateY(0)', offset: 0.74 },
        { opacity: 1, transform: 'translateY(0)', offset: 1 },
    ]);

    add(nav, [
        { transform: 'translateY(-140%)', offset: 0, easing: 'linear' },
        { transform: 'translateY(-140%)', offset: 0.50, easing: 'cubic-bezier(.2,.8,.2,1)' },
        { transform: 'translateY(0)', offset: 0.86 },
        { transform: 'translateY(0)', offset: 1 },
    ]);

    add(foot, [
        { transform: 'translateY(170%)', offset: 0, easing: 'linear' },
        { transform: 'translateY(170%)', offset: 0.52, easing: 'cubic-bezier(.2,.8,.2,1)' },
        { transform: 'translateY(0)', offset: 0.90 },
        { transform: 'translateY(0)', offset: 1 },
    ]);

    add(rule, [
        { transform: 'scaleX(0)', offset: 0, easing: 'linear' },
        { transform: 'scaleX(0)', offset: 0.40, easing: 'cubic-bezier(.4,0,.2,1)' },
        { transform: 'scaleX(1)', offset: 0.95 },
        { transform: 'scaleX(1)', offset: 1 },
    ]);

    icons.forEach((icon) => add(icon, [
        { opacity: 0, offset: 0, easing: 'linear' },
        { opacity: 0, offset: 0.80, easing: 'ease-out' },
        { opacity: 1, offset: 1 },
    ]));

    return items;
}

function runIntro() {
    if (!pill || !word || reduceMotion.matches) {
        root.classList.add('intro-done');
        return;
    }
    introAnims = buildIntro().map(({ el, keyframes }) => el.animate(keyframes, { duration: DURATION, fill: 'both' }));
    introBusy = true;
    window.clearTimeout(window.__introTimer);
    Promise.all(introAnims.map((a) => a.finished.catch(() => null))).then(() => {
        introBusy = false;
        root.classList.add('intro-done');
        introAnims.forEach((a) => a.cancel());
        introAnims = [];
    });
}

function replayIntro() {
    if (!pill || !word || reduceMotion.matches || introBusy) return;
    const list = buildIntro().map(({ el, keyframes }) => el.animate(keyframes, { duration: DURATION, fill: 'both' }));
    introBusy = true;
    window.clearTimeout(window.__introTimer);
    list.forEach((a) => { a.currentTime = DURATION; a.pause(); });
    root.classList.remove('intro-done', 'intro-failsafe');
    list.forEach((a) => { a.playbackRate = -1; a.play(); });
    Promise.all(list.map((a) => a.finished.catch(() => null)))
        .then(() => {
            list.forEach((a) => { a.playbackRate = 1; a.currentTime = 0; a.play(); });
            return Promise.all(list.map((a) => a.finished.catch(() => null)));
        })
        .then(() => {
            introBusy = false;
            root.classList.add('intro-done');
            list.forEach((a) => a.cancel());
        });
}

if (pill) {
    pill.addEventListener('click', (event) => {
        if (event.target.closest('[data-hero-toggle]')) return;
        replayIntro();
    });
}

window.addEventListener('resize', () => {
    if (!introAnims.length) return;
    introAnims.forEach((a) => a.cancel());
    introAnims = [];
    introBusy = false;
    root.classList.add('intro-done');
});

if (document.fonts && document.fonts.ready) {
    Promise.race([
        document.fonts.ready,
        new Promise((resolve) => window.setTimeout(resolve, 900)),
    ]).then(runIntro);
} else {
    window.setTimeout(runIntro, 60);
}

/* ---- nav: solid glass once the page moves ---- */

if (nav) {
    const syncNav = () => nav.classList.toggle('is-scrolled', window.scrollY > 24);
    window.addEventListener('scroll', syncNav, { passive: true });
    syncNav();
}

/* ---- mobile menu ---- */

const burger = document.querySelector('.home-burger');
const menu = document.getElementById('home-menu');

if (burger && menu) {
    const isOpen = () => document.body.classList.contains('menu-open');
    const setMenu = (open) => {
        document.body.classList.toggle('menu-open', open);
        burger.setAttribute('aria-expanded', String(open));
        burger.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        menu.inert = !open;
        if (open) {
            const first = menu.querySelector('a');
            if (first) first.focus({ preventScroll: true });
        }
    };
    menu.inert = true;
    burger.addEventListener('click', () => setMenu(!isOpen()));
    menu.addEventListener('click', (event) => {
        if (event.target.closest('a') || event.target === menu) setMenu(false);
    });
    window.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && isOpen()) {
            setMenu(false);
            burger.focus();
        }
    });
    const desktop = window.matchMedia('(min-width: 901px)');
    const onChange = (event) => { if (event.matches && isOpen()) setMenu(false); };
    if (desktop.addEventListener) desktop.addEventListener('change', onChange);
    else if (desktop.addListener) desktop.addListener(onChange);
}

/* ---- scroll reveals ---- */

const reveals = document.querySelectorAll('[data-reveal]');

if (!reduceMotion.matches && 'IntersectionObserver' in window && reveals.length) {
    root.classList.add('reveal-armed');
    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-in');
            io.unobserve(entry.target);
        });
    }, { threshold: 0.15, rootMargin: '0px 0px -8% 0px' });
    reveals.forEach((el) => io.observe(el));
}
