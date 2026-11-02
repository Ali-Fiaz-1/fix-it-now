import { gsap } from 'gsap';

// Shared motion vocabulary for this homepage and future Laravel pages.
export const doorEase = 'power3.inOut';
export const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

export function initEntrance() {
    const root = document.documentElement;
    const loader = document.querySelector('#door-loader');
    const regions = [...document.querySelectorAll('.site-header, main, footer, .mobile-call')];
    let timeline;
    let replay = false;
    const finish = () => {
        timeline?.kill();
        clearTimeout(window.doorFallback);
        root.classList.remove('entrance-running');
        root.classList.add('entrance-finished');
        loader.hidden = true;
        regions.forEach(region => region.inert = false);
        gsap.set(['.hero-copy', '.hero-visual', '.scroll-cue'], { clearProps: 'all' });
        if (replay) document.querySelector('#replay-entrance').focus({ preventScroll: true });
    };
    const play = (isReplay = false) => {
        replay = isReplay;
        if (reducedMotion.matches) return finish();
        timeline?.kill();
        clearTimeout(window.doorFallback);
        if (isReplay) window.scrollTo({ top: 0, behavior: 'instant' });
        root.classList.remove('entrance-finished');
        root.classList.add('entrance-running');
        loader.hidden = false;
        regions.forEach(region => region.inert = true);
        gsap.set(loader, { opacity: 1 });
        gsap.set('.entry-door', { rotationY: 0, xPercent: 0 });
        gsap.set('.entry-handle', { rotation: 0 });
        gsap.set('.loader-light', { opacity: 0 });
        gsap.set(['.loader-caption', '.skip-entrance'], { opacity: 1 });
        gsap.set(['.hero-copy', '.hero-visual'], { opacity: 0, y: 24, scale: .97 });
        gsap.set('.scroll-cue', { opacity: 0 });
        window.doorFallback = setTimeout(finish, 5000);
        timeline = gsap.timeline({ onComplete: finish });
        // The handle points left; a negative rotation lowers its free end.
        timeline.to('.entry-handle', { rotation: -32, duration: .36, ease: 'power2.inOut' }, .25)
            .to('.entry-handle', { rotation: -26, duration: .18, ease: 'power1.out' }, .61)
            .to('.entry-door', { rotationY: -106, duration: 1.3, ease: doorEase }, .8)
            .to('.loader-light', { opacity: 1, duration: .55 }, .85)
            .to(['.loader-caption', '.skip-entrance'], { opacity: 0, duration: .2 }, .8)
            .to(loader, { opacity: 0, duration: .5, ease: 'power2.out' }, 1.65)
            .to(['.hero-copy', '.hero-visual'], { opacity: 1, y: 0, scale: 1, duration: .8, stagger: .09, ease: 'power3.out' }, 1.8)
            .to('.scroll-cue', { opacity: 1, duration: .35 }, 2.25);
    };
    document.querySelector('.skip-entrance').addEventListener('click', finish);
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && root.classList.contains('entrance-running')) finish();
    });
    document.querySelector('#replay-entrance').addEventListener('click', () => play(true));
    reducedMotion.addEventListener('change', event => { if (event.matches) finish(); });
    // A delayed bundle must never reopen a loader already dismissed by the fallback.
    if (root.classList.contains('entrance-finished')) finish(); else play();
}

export function initSectionMotion() {
    const media = gsap.matchMedia();
    media.add('(prefers-reduced-motion: no-preference)', () => {
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                gsap.fromTo(entry.target, { y: 28, opacity: 0 }, { y: 0, opacity: 1, duration: .8, ease: 'power2.out', clearProps: 'all' });
                observer.unobserve(entry.target);
            });
        }, { threshold: .12 });
        document.querySelectorAll('[data-reveal]').forEach(el => observer.observe(el));
        const warehouseObserver = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    gsap.fromTo('.warehouse-shutter', { yPercent: -18 }, { yPercent: -85, duration: 1.5, stagger: .2, ease: doorEase });
                    warehouseObserver.unobserve(entry.target);
                }
            });
        }, { threshold: .7 });
        warehouseObserver.observe(document.querySelector('.warehouse'));
        return () => { observer.disconnect(); warehouseObserver.disconnect(); };
    });
    const button = document.querySelector('.door-demo-button');
    let doorTimeline;
    button.addEventListener('click', () => {
        const open = button.getAttribute('aria-expanded') !== 'true';
        button.setAttribute('aria-expanded', String(open));
        button.innerHTML = `${open ? 'Close the door' : 'Open a little possibility'} <span aria-hidden="true">↗</span>`;
        doorTimeline?.kill();
        if (reducedMotion.matches) {
            gsap.set('.mini-door', { rotationY: open ? -105 : 0 });
            gsap.set('.mini-handle', { rotation: 0 });
            return;
        }
        doorTimeline = gsap.timeline();
        if (open) doorTimeline.to('.mini-handle', { rotation: -30, duration: .25 });
        doorTimeline.to('.mini-door', { rotationY: open ? -105 : 0, duration: 1.1, ease: doorEase })
            .to('.mini-handle', { rotation: 0, duration: .2 });
    });
}
