(() => {
    const preferenceKey = 'jikaze-dashboard-theme';
    const root = document.documentElement;
    const savedTheme = localStorage.getItem(preferenceKey);
    const systemTheme = window.matchMedia('(prefers-color-scheme: dark)').matches
        ? 'dark'
        : 'light';
    const initialTheme = savedTheme === 'dark' || savedTheme === 'light'
        ? savedTheme
        : systemTheme;

    root.setAttribute('data-bs-theme', initialTheme);

    document.addEventListener('DOMContentLoaded', () => {
        const toggles = document.querySelectorAll('[data-theme-toggle]');

        const updateToggle = () => {
            const isDark = root.getAttribute('data-bs-theme') === 'dark';

            toggles.forEach((toggle) => {
                toggle.setAttribute('aria-pressed', String(isDark));
                toggle.setAttribute(
                    'aria-label',
                    isDark ? 'Activer le thème clair' : 'Activer le thème sombre'
                );
                toggle.textContent = isDark ? 'Thème clair' : 'Thème sombre';
            });
        };

        toggles.forEach((toggle) => {
            toggle.addEventListener('click', () => {
                const nextTheme = root.getAttribute('data-bs-theme') === 'dark'
                    ? 'light'
                    : 'dark';

                root.setAttribute('data-bs-theme', nextTheme);
                localStorage.setItem(preferenceKey, nextTheme);
                updateToggle();
            });
        });

        updateToggle();
    });
})();
