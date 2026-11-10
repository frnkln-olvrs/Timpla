(function () {
    const form = document.querySelector('#recipe-editor'); if (!form) return;
    const el = (tag, className, text) => { const e = document.createElement(tag); if (className) e.className = className; if (text !== undefined) e.textContent = text; return e; };
    function field(label, key, value = '', type = 'text') { const wrap = el('label', 'field'), input = el(type === 'textarea' ? 'textarea' : 'input'); if (type !== 'textarea') input.type = type; else input.rows = 4; input.dataset.field = key; input.value = value ?? ''; wrap.append(el('span', '', label), input); return wrap; }
    function checkbox(label, key, checked) { const wrap = el('label', 'check-label'), input = el('input'); input.type = 'checkbox'; input.dataset.field = key; input.checked = !!checked; wrap.append(input, document.createTextNode(label)); return wrap; }
    function button(label, fn, className = 'button secondary') { const b = el('button', className, label); b.type = 'button'; b.addEventListener('click', () => { fn(); dirty = true; }); return b; }
    function values(root) { const obj = {}; root.querySelectorAll('[data-field]').forEach(input => { obj[input.dataset.field] = input.type === 'checkbox' ? input.checked : input.value; }); return obj; }
})();