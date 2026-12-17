// Alpine ships with Livewire. This file adds smooth scrolling, the scroll reveals, the number counters, the header's scrolled state
// and the back-to-top button. Without JS, or with reduced motion, content is simply visible.

import Lenis from 'lenis';
import 'lenis/dist/lenis.css';

const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const inBuilder = new URLSearchParams(window.location.search).has('builder'); // the page builder needs a still page

/** Wrap each word of a heading in a mask so it can rise into view. Keeps nested markup such as the gold gradient spans. */
function splitWords(el) {
    let count = 0;
    const walk = (node, gradient) => {
        [...node.childNodes].forEach((child) => {
            if (child.nodeType === 3) {
                const frag = document.createDocumentFragment();
                child.textContent.split(/(\s+)/).forEach((part) => {
                    if (!part) return;
                    if (/^\s+$/.test(part)) { frag.append(' '); return; }
                    const mask = document.createElement('span');
                    mask.className = 'w-mask';
                    const inner = document.createElement('span');
                    inner.className = `w-inner ${gradient || ''}`.trim();
                    inner.style.setProperty('--w', count++);
                    inner.textContent = part;
                    mask.append(inner);
                    frag.append(mask);
                });
                child.replaceWith(frag);
            } else if (child.nodeType === 1 && child.tagName !== 'BR') {
                const own = ['gold-text', 'gold-text-deep'].find((c) => child.classList.contains(c));
                if (own) child.classList.remove(own); // the gradient moves onto each word, or the mask would hide it
                walk(child, own || gradient);
            }
        });
    };
    walk(el);
    return count;
}

/** Scroll reveals: headings rise word by word, cards and columns fade up one after another, photos open like a curtain. */
function setupReveals() {
    if (reduced || inBuilder || !document.querySelector('.site-header') || !('IntersectionObserver' in window)) return;

    const roots = document.querySelectorAll('#main > section:not(:first-child), #main > article > :not(:first-child), #main > :first-child ~ div, body > footer');
    const targets = [];
    const dynamic = (el) => el.closest('[wire\\:id], .marquee, [role="dialog"], template') || [...el.attributes].some((a) => /^(x-|:|@)/.test(a.name));

    roots.forEach((root) => {
        root.querySelectorAll('.eyebrow, .eyebrow-light, h2, [class*="grid"] > *, .prose-site > *').forEach((el) => {
            if (dynamic(el)) return;
            if (targets.some((t) => t.contains(el))) return; // nothing animates twice
            targets.push(el);
        });
    });

    const land = (el) => {
        el.classList.add('is-in');
        // Once it has landed, drop the reveal classes so hover transitions are not held back by the stagger delay.
        const wait = el.classList.contains('sr-words') ? 1300 + el.querySelectorAll('.w-inner').length * 50 : 1700 + (parseInt(el.style.getPropertyValue('--d'), 10) || 0);
        setTimeout(() => {
            if (el.classList.contains('sr-words')) return; // word masks stay; they are inert once shown
            el.classList.remove('sr', 'sr-clip', 'is-in');
            el.style.removeProperty('--d');
        }, wait);
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            observer.unobserve(entry.target);
            land(entry.target);
        });
    }, { threshold: 0, rootMargin: '0px 0px -12% 0px' });

    targets.forEach((el) => {
        if (el.tagName === 'H2' && !el.querySelector('[x-text], [x-html], a')) {
            splitWords(el);
            el.classList.add('sr-words');
        } else {
            const index = el.parentElement ? [...el.parentElement.children].indexOf(el) : 0;
            el.style.setProperty('--d', `${Math.min(index, 6) * 100}ms`);
            el.classList.add('sr');
            if (el.tagName === 'IMG') el.classList.add('sr-clip');
        }
        observer.observe(el);
    });

    // Safety net: never leave anything hidden if the observer misses it.
    window.addEventListener('load', () => setTimeout(() => {
        targets.forEach((el) => { if (!el.classList.contains('is-in') && (el.classList.contains('sr') || el.classList.contains('sr-words')) && el.getBoundingClientRect().top < window.innerHeight) land(el); });
    }, 1200));
}

let lenis = null;

/** Smooth, weighted wheel scrolling on the public site (Lenis). Touch scrolling stays native. */
function setupSmoothScroll() {
    if (reduced || inBuilder || !document.querySelector('.site-header')) return;

    lenis = new Lenis({
        lerp: 0.09,
        autoRaf: true,
        anchors: true, // in-page links glide; the page's scroll-padding keeps them clear of the navbar
        prevent: (node) => !!node.closest?.('[role="dialog"], [aria-label="Menu"], .mega-panel'),
    });

    // Pause while a popup or the photo viewer locks the page (they set overflow: hidden on <html>), and resume after.
    const root = document.documentElement;
    const sync = () => (getComputedStyle(root).overflowY === 'hidden' ? lenis.stop() : lenis.start());
    new MutationObserver(sync).observe(root, { attributes: true, attributeFilter: ['style', 'class'] });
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
    const top = document.querySelector('[data-back-to-top]');
    const header = document.querySelector('.site-header');
    if (!top && !header) return;

    let queued = false;
    const update = () => {
        queued = false;
        const y = window.scrollY;
        if (top) top.classList.toggle('is-visible', y > 700);
        if (header) header.classList.toggle('is-scrolled', y > 40);
    };
    window.addEventListener('scroll', () => { if (!queued) { queued = true; requestAnimationFrame(update); } }, { passive: true });
    update();

    top?.addEventListener('click', () => (lenis ? lenis.scrollTo(0, { duration: 1.4 }) : window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' })));
}

const boot = () => { setupSmoothScroll(); setupReveals(); setupCounters(); setupScrollChrome(); };
document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', boot) : boot();
