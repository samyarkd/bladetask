import Alpine from 'alpinejs';

declare global {
    interface Window {
        Alpine: typeof Alpine;
    }
}

window.Alpine = Alpine;

// Initialize Alpine.js once the script loads.
window.Alpine.start();
