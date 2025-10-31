import './bootstrap';

import Alpine from 'alpinejs';


import AOS from 'aos';
import 'aos/dist/aos.css';

AOS.init();

window.Alpine = Alpine;

Alpine.start();


document.addEventListener('DOMContentLoaded', () => {
    const themeSwitcher = document.getElementById('theme-switcher');
    const themeIcon = document.getElementById('theme-icon');
    const html = document.documentElement;

    // Function to set the theme
    const setTheme = (theme) => {
        if (theme === 'dark') {
            html.classList.add('dark');
            localStorage.setItem('color-theme', 'dark');
            if (themeIcon) {
                // Show moon icon, hide sun icon
                themeIcon.querySelector('.moon-icon').classList.remove('hidden');
                themeIcon.querySelector('.sun-icon').classList.add('hidden');
            }
        } else {
            html.classList.remove('dark');
            localStorage.setItem('color-theme', 'light');
            if (themeIcon) {
                // Show sun icon, hide moon icon
                themeIcon.querySelector('.sun-icon').classList.remove('hidden');
                themeIcon.querySelector('.moon-icon').classList.add('hidden');
            }
        }
    };

    // Initialize theme based on saved preference or system setting
    const currentTheme = localStorage.getItem('color-theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    setTheme(currentTheme);

    // Add click event listener to the switcher button
    if (themeSwitcher) {
        themeSwitcher.addEventListener('click', () => {
            const newTheme = html.classList.contains('dark') ? 'light' : 'dark';
            setTheme(newTheme);
        });
    }
});