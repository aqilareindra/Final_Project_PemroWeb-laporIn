import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('themeManager', () => ({
    darkMode: false,

    initTheme() {
        const savedTheme = localStorage.getItem('theme');

        if (savedTheme === 'dark') {
            this.darkMode = true;
        } else if (savedTheme === 'light') {
            this.darkMode = false;
        } else {
            this.darkMode = window.matchMedia(
                '(prefers-color-scheme: dark)'
            ).matches;
        }
    },

    toggleTheme() {
        this.darkMode = !this.darkMode;

        localStorage.setItem(
            'theme',
            this.darkMode ? 'dark' : 'light'
        );
    }
}));

Alpine.start();