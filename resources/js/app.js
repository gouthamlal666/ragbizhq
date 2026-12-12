// Alpine ships with Livewire. This file only adds motion: scroll reveals, counters, the scroll progress bar
// and the back-to-top button. Everything is progressive: without JS (or with reduced motion) content is simply visible.

const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function setupReveals() {
    if (reduced || !('IntersectionObserver' in window)) return;

    const roots = document.querySelectorAll('#main > section:not(:first-child), #main > article > :not(:first-child), #main > :first-child ~ div, body > footer');
    const targets = [];

    roots.forEach((root) => {
        // Section labels and headings, then each card / column of a grid. Nested matches are skipped so nothing animates twice.
        root.querySelectorAll('.eyebrow, .eyebrow-light, h2, [class*="grid"] > *, .prose-site > *').forEach((el) => {
            if (el.closest('[wire\\:id]')) return; // Livewire re-renders these; leave them alone
            if (el.closest('.marquee')) return;
            if (targets.some((t) => t.contains(el))) return;
            targets.push(el);
        });
    });

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-in');
            observer.unobserve(entry.target);
        });
    }, { threshold: 0, rootMargin: '0px 0px -10% 0px' });

    targets.forEach((el) => {
        const index = el.parentElement ? [...el.parentElement.children].indexOf(el) : 0;
        el.style.setProperty('--reveal-delay', `${Math.min(index, 6) * 90}ms`);
        el.classList.add('reveal');
        observer.observe(el);
    });

    // Safety net: never leave anything hidden if the observer misses it.
    window.addEventListener('load', () => setTimeout(() => {
        targets.forEach((el) => { if (el.getBoundingClientRect().top < window.innerHeight) el.classList.add('is-in'); });
    }, 1200));
}

function setupCounters() {
    const counters = document.querySelectorAll('[data-countup]');
    if (!counters.length || reduced || !('IntersectionObserver' in window)) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            observer.unobserve(entry.target);
            const el = entry.target;
            const final = el.textContent.trim();
            const value = parseFloat(final.replace(/,/g, ''));
            if (Number.isNaN(value)) return;
            const decimals = (final.split('.')[1] || '').length;
            const format = (n) => n.toLocaleString('en-US', { minimumFractionDigits: decimals, maximumFractionDigits: decimals });
            const started = performance.now();
            const duration = 1600;
            const tick = (now) => {
                const p = Math.min(1, (now - started) / duration);
                const eased = 1 - Math.pow(1 - p, 4);
                el.textContent = p === 1 ? final : format(value * eased);
                if (p < 1) requestAnimationFrame(tick);
            };
            requestAnimationFrame(tick);
        });
    }, { threshold: 0.6 });

    counters.forEach((el) => observer.observe(el));
}

function setupScrollChrome() {
    const bar = document.querySelector('[data-scroll-progress]');
    const top = document.querySelector('[data-back-to-top]');
    const header = document.querySelector('.site-header');
    if (!bar && !top && !header) return;

    let queued = false;
    const update = () => {
        queued = false;
        const max = document.documentElement.scrollHeight - window.innerHeight;
        const y = window.scrollY;
        if (bar) bar.style.transform = `scaleX(${max > 0 ? Math.min(1, y / max) : 0})`;
        if (top) top.classList.toggle('is-visible', y > 700);
        if (header) header.classList.toggle('is-scrolled', y > 40);
    };
    window.addEventListener('scroll', () => { if (!queued) { queued = true; requestAnimationFrame(update); } }, { passive: true });
    update();

    top?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' }));
}

const boot = () => { setupReveals(); setupCounters(); setupScrollChrome(); };
document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', boot) : boot();
