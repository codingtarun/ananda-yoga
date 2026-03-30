import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

// ── Scroll-reveal ──────────────────────────────────────────────────────
const revealObserver = new IntersectionObserver(
    (entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                revealObserver.unobserve(entry.target);
            }
        });
    },
    { threshold: 0.1, rootMargin: '0px 0px -40px 0px' }
);

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));
});

// ── Alpine components ─────────────────────────────────────────────────
Alpine.data('accordion', () => ({
    active: null,
    toggle(id) { this.active = this.active === id ? null : id; },
    isOpen(id) { return this.active === id; },
}));

Alpine.data('copyLink', () => ({
    copied: false,
    async copy(text) {
        try {
            await navigator.clipboard.writeText(text || window.location.href);
            this.copied = true;
            setTimeout(() => { this.copied = false; }, 2000);
        } catch { this.copied = false; }
    },
}));

Alpine.start();
