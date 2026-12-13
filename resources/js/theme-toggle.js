document.addEventListener('DOMContentLoaded', () => {
    const toggleButton = document.getElementById('theme-toggle');
    const storedTheme = localStorage.getItem('theme');

    // Fall back to the device's preferred color scheme when the user
    // hasn't manually chosen a theme
    const prefersLightQuery = window.matchMedia('(prefers-color-scheme: light)');
    const initialTheme = storedTheme || (prefersLightQuery.matches ? 'light' : 'dark');

    const applyTheme = (theme) => {
        document.documentElement.setAttribute('data-theme', theme);
        document.body.classList.toggle('light-mode', theme === 'light');
    };

    applyTheme(initialTheme);

    // Toggle theme and persist the explicit choice
    toggleButton.addEventListener('click', () => {
        const theme = document.body.classList.contains('light-mode') ? 'dark' : 'light';
        localStorage.setItem('theme', theme);
        applyTheme(theme);
    });

    // Follow OS theme changes while the user hasn't overridden them
    prefersLightQuery.addEventListener('change', (event) => {
        if (!localStorage.getItem('theme')) {
            applyTheme(event.matches ? 'light' : 'dark');
        }
    });
});