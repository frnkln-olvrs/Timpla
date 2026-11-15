'use strict';
(function () {
    const form = document.querySelector('#recipe-editor'); if (!form) return;
    const groups = document.querySelector('#ingredient-editor'), steps = document.querySelector('#step-editor'), hidden = document.querySelector('#recipe-data-input');
    let data; try { data = JSON.parse(hidden.value); } catch (e) { data = { groups: [], steps: [] }; }
    let dirty = false, serial = 0; const base = document.body.dataset.base;
    const el = (tag, className, text) => { const e = document.createElement(tag); if (className) e.className = className; if (text !== undefined) e.textContent = text; return e; };
    function field(label, key, value = '', type = 'text') { const wrap = el('label', 'field'), input = el(type === 'textarea' ? 'textarea' : 'input'); if (type !== 'textarea') input.type = type; else input.rows = 4; input.dataset.field = key; input.value = value ?? ''; wrap.append(el('span', '', label), input); return wrap; }
    function checkbox(label, key, checked) { const wrap = el('label', 'check-label'), input = el('input'); input.type = 'checkbox'; input.dataset.field = key; input.checked = !!checked; wrap.append(input, document.createTextNode(label)); return wrap; }
    function button(label, fn, className = 'button secondary') { const b = el('button', className, label); b.type = 'button'; b.addEventListener('click', () => { fn(); dirty = true; }); return b; }
    function controls(row, noun) { const toolbar = el('div', 'row-controls'); toolbar.append(button('Move up', () => { if (row.previousElementSibling) row.parentNode.insertBefore(row, row.previousElementSibling); }, 'text-button'), button('Move down', () => { if (row.nextElementSibling) row.parentNode.insertBefore(row.nextElementSibling, row); }, 'text-button'), button('Remove ' + noun, () => { if (confirm('Remove this ' + noun + '?')) row.remove(); }, 'text-button danger')); return toolbar; }
    function itemRow(item = {}) { const row = el('div', 'ingredient-row'), grid = el('div', 'ingredient-fields'); grid.append(field('Ingredient', 'name', item.name), field('Quantity', 'quantity', item.quantity), field('Unit', 'unit', item.unit), field('Preparation note', 'note', item.note), field('Text amount', 'amount_text', item.amount_text)); row.append(grid, controls(row, 'ingredient')); return row; }
    function addGroup(group = { name: '', items: [] }) { const box = el('fieldset', 'ingredient-group-editor'); box.append(el('legend', '', 'Ingredient group'), field('Group name', 'name', group.name)); const rows = el('div', 'ingredient-rows'); (group.items || []).forEach(i => rows.append(itemRow(i))); box.append(rows, button('Add ingredient', () => { const row = itemRow(); rows.append(row); row.querySelector('input').focus(); }), controls(box, 'group')); groups.append(box); return box; }
    function addStep(step = {}) {
        const box = el('fieldset', 'step-editor-row'); box.dataset.imageId = Number(step.image_id) || ''; box.dataset.uploadKey = 'photo_' + (++serial) + '_' + Math.random().toString(36).slice(2, 9); box.append(el('legend', '', 'Instruction step'), field('Step title (optional)', 'title', step.title), field('Instruction', 'body', step.body, 'textarea')); const timer = field('Timer duration (seconds; 0 for none)', 'timer_seconds', step.timer_seconds || 0, 'number'); timer.querySelector('input').min = 0; timer.querySelector('input').max = 604800; box.append(timer);
        if (step.image_id) { const img = el('img', 'editor-cover'); img.src = base + 'media/' + Number(step.image_id) + '/480'; img.alt = 'Current step photograph'; box.append(img, checkbox('Remove step photograph', 'remove_image', step.remove_image)); }
        const upload = el('label', 'field'), input = el('input'); input.type = 'file'; input.name = 'step_' + box.dataset.uploadKey; input.accept = 'image/jpeg,image/png,image/webp'; upload.append(el('span', '', 'Step photograph (optional)'), input); box.append(upload, field('Step photograph alt text', 'image_alt', step.image_alt), controls(box, 'step')); steps.append(box); return box;
    }
    (Array.isArray(data.groups) ? data.groups : []).forEach(addGroup); (Array.isArray(data.steps) ? data.steps : []).forEach(addStep);
    document.querySelector('#add-group').addEventListener('click', () => { addGroup({ name: 'New group', items: [{}] }).querySelector('input').focus(); dirty = true; });
    document.querySelector('#add-step').addEventListener('click', () => { addStep().querySelector('input').focus(); dirty = true; });
    function values(root) { const obj = {}; root.querySelectorAll('[data-field]').forEach(input => { obj[input.dataset.field] = input.type === 'checkbox' ? input.checked : input.value; }); return obj; }
    function serialize() { return { groups: [...groups.children].map(g => ({ name: g.querySelector('[data-field="name"]').value, items: [...g.querySelector('.ingredient-rows').children].map(values) })), steps: [...steps.children].map(s => ({ ...values(s), image_id: Number(s.dataset.imageId) || null, upload_key: s.dataset.uploadKey })) }; }
    function updateTime() { document.querySelector('#total-time').textContent = ['prep_minutes', 'cook_minutes', 'rest_minutes'].reduce((sum, k) => sum + (Number(form.elements[k].value) || 0), 0); }
    form.addEventListener('input', () => { dirty = true; updateTime(); });
    form.addEventListener('change', () => { dirty = true; });
    form.addEventListener('submit', event => {
        hidden.value = JSON.stringify(serialize());
        if (event.submitter?.value === 'publish') {
            const ingredients = serialize().groups.flatMap(g => g.items).filter(i => i.name.trim()), instructions = serialize().steps.filter(s => s.body.trim());
            if (!form.elements.title.value.trim() || !form.elements.description.value.trim() || Number(form.elements.servings.value) <= 0 || !ingredients.length || !instructions.length) { event.preventDefault(); alert('Publishing needs a title, description, positive servings, at least one ingredient, and one instruction. A cover photograph is also required.'); return; }
        }
        dirty = false;
    });
    window.addEventListener('beforeunload', event => { if (dirty) { event.preventDefault(); event.returnValue = ''; } });
})();
