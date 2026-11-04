(function () {
    const C = window.TimplaCore, $ = s => document.querySelector(s), $$ = s => [...document.querySelectorAll(s)], base = document.body.dataset.base;
    const memory = {}, prefix = 'timpla:'; let storageOK = true;
    function warnStorage() { storageOK = false; $('#storage-warning')?.classList.remove('hidden'); }
    try { localStorage.setItem(prefix + 'check', '1'); localStorage.removeItem(prefix + 'check'); } catch (e) { warnStorage(); }
    const store = {
        get(key, fallback) { try { const raw = storageOK ? localStorage.getItem(prefix + key) : memory[key]; return raw ? JSON.parse(raw) : fallback; } catch (e) { return fallback; } },
        set(key, value) { const raw = JSON.stringify(value); memory[key] = raw; try { if (storageOK) localStorage.setItem(prefix + key, raw); } catch (e) { warnStorage(); } },
        clear() { Object.keys(memory).forEach(k => delete memory[k]); try { Object.keys(localStorage).filter(k => k.startsWith(prefix)).forEach(k => localStorage.removeItem(k)); } catch (e) { warnStorage(); } }
    };
    function favorites() { return asArray(store.get('favorites', [])).map(Number).filter(Number.isSafeInteger).filter(x => x > 0).slice(0, 100); }
    function syncFavorites() { const ids = favorites(); $$('[data-favorite]').forEach(b => { const saved = ids.includes(Number(b.dataset.favorite)); b.setAttribute('aria-pressed', String(saved)); b.classList.toggle('saved', saved); }); }function setTheme() { const t = $('#theme').value; try { localStorage.setItem(prefix + 'theme', t); } catch (e) { } const dark = t === 'dark' || (t === 'system' && matchMedia('(prefers-color-scheme: dark)').matches); document.documentElement.classList.toggle('dark', dark); document.documentElement.style.colorScheme = dark ? 'dark' : 'light'; }
    $('#theme')?.addEventListener('change', setTheme); matchMedia('(prefers-color-scheme: dark)').addEventListener('change', setTheme);
    function shopping() { return asArray(store.get('shopping', [])).filter(i => i && typeof i.name === 'string' && (i.quantity === null || Number.isFinite(Number(i.quantity)))); }
    function renderShopping() {
        const root = $('#shopping-items'); if (!root) return; const items = shopping(); root.replaceChildren(); $('#shopping-empty').classList.toggle('hidden', items.length > 0);
        items.forEach((item, index) => {
            const row = node('div', 'shopping-row'), check = node('input'); check.type = 'checkbox'; check.checked = !!item.checked; check.setAttribute('aria-label', 'Mark ' + item.name + ' as bought'); check.addEventListener('change', () => { items[index].checked = check.checked; store.set('shopping', items); row.classList.toggle('completed', check.checked); }); row.classList.toggle('completed', !!item.checked);
            const info = node('div', 'shopping-info'); info.append(node('strong', '', item.name)); if (item.note) info.append(node('span', 'small muted', item.note)); if (item.sources?.length) info.append(node('small', 'muted', 'From: ' + item.sources.join(', ')));
            const amount = node('label', 'field shopping-amount'); amount.append(node('span', 'sr-only', 'Quantity for ' + item.name)); const input = node('input'); input.value = item.quantity === null ? (item.amount_text || '') : C.formatQuantity(Number(item.quantity)); input.setAttribute('aria-label', 'Quantity for ' + item.name); input.addEventListener('change', () => { try { items[index].quantity = C.parseQuantity(input.value); items[index].amount_text = ''; } catch (e) { items[index].quantity = null; items[index].amount_text = input.value.slice(0, 120); } store.set('shopping', items); }); amount.append(input, node('span', 'small', item.unit || ''));
            const print = node('span', 'print-only', input.value + ' ' + (item.unit || '')); input.addEventListener('input', () => print.textContent = input.value + ' ' + (item.unit || ''));
            const remove = node('button', 'text-button danger no-print', 'Remove'); remove.setAttribute('aria-label', 'Remove ' + item.name); remove.addEventListener('click', () => { items.splice(index, 1); store.set('shopping', items); renderShopping(); }); row.append(check, info, amount, print, remove); root.append(row);
        });
    }
})();
