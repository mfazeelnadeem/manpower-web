import { initAlpine } from './modules/alpine';
import { renderIcons } from './modules/icons';
import { initMotion } from './modules/motion';

document.documentElement.classList.add('js-enabled');

function bootApplication() {
    initAlpine();
    renderIcons();
    initMotion();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootApplication, { once: true });
} else {
    bootApplication();
}
