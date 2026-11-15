(function () {
    let theme = 'system'; try {
        theme = localStorage.getItem('timpla:theme') || 'system';
    } catch (e) { }
    const dark = theme === 'dark' || (theme === 'system' && matchMedia('(prefers-color-scheme: dark)').matches);
    document.documentElement.classList.toggle('dark', dark); document.documentElement.style.colorScheme = dark ? 'dark' : 'light';
})();
