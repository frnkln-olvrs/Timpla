(function () {
    const form = document.querySelector('#recipe-editor'); if (!form) return;
    const el = (tag, className, text) => { const e = document.createElement(tag); if (className) e.className = className; if (text !== undefined) e.textContent = text; return e; };
})();