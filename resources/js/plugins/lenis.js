import Lenis from 'lenis';

let lenisInstance = null;

export function startSmoothScroll() {
    if (lenisInstance) return lenisInstance;
    if (typeof window === 'undefined') return null;

    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduced) return null;

    lenisInstance = new Lenis({
        duration: 1.15,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        smoothWheel: true,
        smoothTouch: false,
        wheelMultiplier: 1.0,
    });

    function raf(time) {
        lenisInstance.raf(time);
        requestAnimationFrame(raf);
    }
    requestAnimationFrame(raf);

    return lenisInstance;
}

export function stopSmoothScroll() {
    if (lenisInstance) {
        lenisInstance.destroy();
        lenisInstance = null;
    }
}

export function getLenis() {
    return lenisInstance;
}
