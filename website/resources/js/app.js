import { initEntrance, initSectionMotion } from './motion/doors';

const menuButton = document.querySelector('.menu-toggle');
const navigation = document.querySelector('#main-navigation');
const triggers = [...navigation.querySelectorAll('.nav-trigger')];

// Open state lives in aria-expanded; CSS reads it, so the menus also work unstyled by JS.
function closeSubmenus(except = null) {
    triggers.forEach(trigger => {
        if (trigger !== except) trigger.setAttribute('aria-expanded', 'false');
    });
}

function closeMenu(restoreFocus = false) {
    closeSubmenus();
    navigation.classList.remove('is-open');
    menuButton.setAttribute('aria-expanded', 'false');
    if (restoreFocus) menuButton.focus();
}

menuButton.addEventListener('click', () => {
    const open = menuButton.getAttribute('aria-expanded') !== 'true';
    navigation.classList.toggle('is-open', open);
    menuButton.setAttribute('aria-expanded', String(open));
    if (!open) closeSubmenus();
});

triggers.forEach(trigger => {
    trigger.addEventListener('click', () => {
        const open = trigger.getAttribute('aria-expanded') !== 'true';
        closeSubmenus(trigger);
        trigger.setAttribute('aria-expanded', String(open));
    });
});

navigation.querySelectorAll('a').forEach(link => link.addEventListener('click', () => closeMenu()));

document.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    const openTrigger = triggers.find(trigger => trigger.getAttribute('aria-expanded') === 'true');
    if (openTrigger) {
        closeSubmenus();
        openTrigger.focus();
        return;
    }
    if (navigation.classList.contains('is-open')) closeMenu(true);
});

document.addEventListener('click', event => {
    if (!event.target.closest('.header-inner')) closeMenu();
});

window.matchMedia('(min-width: 801px)').addEventListener('change', () => closeMenu());

initEntrance();
initSectionMotion();
