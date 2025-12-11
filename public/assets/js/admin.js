(function() {
    try {
        var localTheme = localStorage.getItem('theme');
        var theme = localTheme ? localTheme : 'light';
        document.documentElement.setAttribute('data-bs-theme', theme);
        if (!localTheme) {
            localStorage.setItem('theme', 'light');
        }
    } catch (e) {
        console.error('Could not apply saved theme.', e);
    }
})();