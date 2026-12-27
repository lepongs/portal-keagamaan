import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('mobileNav', () => ({
    open: false,
    toggle() {
        this.open = !this.open;
    },
    close() {
        this.open = false;
    },
}));

Alpine.data('loginModal', () => ({
    open: false,
    show() {
        this.open = true;
    },
    hide() {
        this.open = false;
    },
}));

Alpine.data('heroSlider', (slides = []) => ({
    slides,
    current: 0,
    get active() {
        return this.slides[this.current] ?? {};
    },
    get counter() {
        return `${String(this.current + 1).padStart(2, '0')} / ${String(this.slides.length).padStart(2, '0')}`;
    },
    next() {
        this.current = (this.current + 1) % this.slides.length;
    },
    prev() {
        this.current = (this.current - 1 + this.slides.length) % this.slides.length;
    },
}));

Alpine.data('agendaExplorer', (counts = {}) => ({
    category: 'semua',
    view: 'card',
    counts,
    get visibleCount() {
        return this.category === 'semua'
            ? Object.values(this.counts).reduce((total, count) => total + count, 0)
            : (this.counts[this.category] ?? 0);
    },
}));

Alpine.start();
