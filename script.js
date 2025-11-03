// script.js

document.addEventListener('DOMContentLoaded', () => {
    // 1. Sélectionner les éléments du menu
    const menuToggle = document.querySelector('.menu-toggle');
    const navMenu = document.querySelector('#main-nav');
    const themeToggleButton = document.querySelector('.theme-toggle');

    // Vérification que les éléments existent avant d'ajouter l'écouteur
    if (menuToggle && navMenu) {
        // 2. Écouter l'événement "click" sur le bouton burger
        menuToggle.addEventListener('click', () => {
            // 3. Basculer la classe 'is-active' sur le bouton et le menu
            menuToggle.classList.toggle('is-active');
            navMenu.classList.toggle('is-active');
            
            // 4. Gestion de l'accessibilité (ARIEA)
            const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true' || false;
            menuToggle.setAttribute('aria-expanded', !isExpanded);
        });

        // OPTIONNEL : Fermer le menu si on clique sur un lien (pour les SPA ou les ancres)
        const navLinks = navMenu.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                menuToggle.classList.remove('is-active');
                navMenu.classList.remove('is-active');
                menuToggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    // --- Thème sombre ---
    if (themeToggleButton) {
        const THEME_STORAGE_KEY = 'dailybase-theme';
        const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        const savedTheme = localStorage.getItem(THEME_STORAGE_KEY);

        const applyTheme = (theme) => {
            const body = document.body;
            const isDark = theme === 'dark';
            body.classList.toggle('theme-dark', isDark);
            themeToggleButton.setAttribute('aria-pressed', String(isDark));
            const icon = themeToggleButton.querySelector('.theme-icon');
            if (icon) {
                icon.textContent = isDark ? '☀' : '🌙';
            }
        };

        const initialTheme = savedTheme || (prefersDark ? 'dark' : 'light');
        applyTheme(initialTheme);

        themeToggleButton.addEventListener('click', () => {
            const isCurrentlyDark = document.body.classList.contains('theme-dark');
            const nextTheme = isCurrentlyDark ? 'light' : 'dark';
            applyTheme(nextTheme);
            localStorage.setItem(THEME_STORAGE_KEY, nextTheme);
        });
    }
});