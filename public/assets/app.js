'use strict';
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
    let toastTimeout; function toast(message) { const t = $('#toast'); t.textContent = message; t.classList.remove('hidden'); clearTimeout(toastTimeout); toastTimeout = setTimeout(() => t.classList.add('hidden'), 4500); }
    function node(tag, className, text) { const el = document.createElement(tag); if (className) el.className = className; if (text !== undefined) el.textContent = text; return el; }
    const asArray = x => Array.isArray(x) ? x : [];
    function favorites() { return asArray(store.get('favorites', [])).map(Number).filter(Number.isSafeInteger).filter(x => x > 0).slice(0, 100); }
    function syncFavorites() { const ids = favorites(); $$('[data-favorite]').forEach(b => { const saved = ids.includes(Number(b.dataset.favorite)); b.setAttribute('aria-pressed', String(saved)); b.classList.toggle('saved', saved); }); }
    document.addEventListener('click', event => {
        const b = event.target.closest('[data-favorite]'); if (b) { let ids = favorites(), id = Number(b.dataset.favorite); if (ids.includes(id)) ids = ids.filter(x => x !== id); else { if (ids.length >= 100) { toast('You can save up to 100 favorites. Remove one to add another.'); return; } ids.push(id); } store.set('favorites', ids); syncFavorites(); if ($('#favorites-grid')) loadFavorites(); }
        if (event.target.closest('[data-print]')) window.print();
    });
    $$('form[data-confirm]').forEach(f => f.addEventListener('submit', event => { if (!confirm(f.dataset.confirm)) event.preventDefault(); }));
    $('#clear-local')?.addEventListener('click', () => { if (confirm('Clear all Timpla favorites, shopping items, and cooking progress in this browser?')) { store.clear(); location.reload(); } });
    $('#theme').value = (() => { try { return localStorage.getItem(prefix + 'theme') || 'system'; } catch (e) { return 'system'; } })();
    function setTheme() { const t = $('#theme').value; try { localStorage.setItem(prefix + 'theme', t); } catch (e) { } const dark = t === 'dark' || (t === 'system' && matchMedia('(prefers-color-scheme: dark)').matches); document.documentElement.classList.toggle('dark', dark); document.documentElement.style.colorScheme = dark ? 'dark' : 'light'; }
    $('#theme')?.addEventListener('change', setTheme); matchMedia('(prefers-color-scheme: dark)').addEventListener('change', setTheme);
    $('.menu-toggle')?.addEventListener('click', () => { const b = $('.menu-toggle'), open = b.getAttribute('aria-expanded') !== 'true'; b.setAttribute('aria-expanded', String(open)); $('#navigation').classList.toggle('open', open); });
    document.addEventListener('error', event => { if (event.target.tagName === 'IMG' && !event.target.dataset.fallback) { event.target.dataset.fallback = '1'; event.target.removeAttribute('srcset'); event.target.src = base + 'assets/placeholder.jpg'; } }, true);
    async function copyText(text) { try { if (!navigator.clipboard) throw Error(); await navigator.clipboard.writeText(text); toast('Copied to clipboard.'); } catch (e) { const area = node('textarea'); area.value = text; area.className = 'copy-fallback'; document.body.append(area); area.select(); const ok = document.execCommand('copy'); area.remove(); if (ok) toast('Copied to clipboard.'); else prompt('Copy this text:', text); } }
    async function loadFavorites() {
        const status = $('#favorites-status'), grid = $('#favorites-grid'); if (!grid) return;
        const ids = favorites(); grid.replaceChildren(); if (!ids.length) { status.textContent = 'No favorites yet. Tap a heart on a recipe to save it.'; return; }
        status.textContent = 'Loading your favorites…';
        try {
            const response = await fetch(base + 'api/recipes?ids=' + ids.join(',')); if (!response.ok) throw Error(); const recipes = await response.json(); status.textContent = recipes.length + ' saved recipes available' + (recipes.length < ids.length ? ' • Some saved recipes are no longer public.' : '');
            recipes.forEach(r => { const card = node('article', 'recipe-card'), photo = node('div', 'card-photo'), link = node('a'); link.href = r.url; const img = node('img'); img.src = r.image; img.alt = r.alt || r.title; img.loading = 'lazy'; link.append(img); const heart = node('button', 'favorite icon-button', '♥'); heart.dataset.favorite = r.id; heart.setAttribute('aria-label', 'Remove ' + r.title + ' from favorites'); photo.append(link, heart); const content = node('div', 'card-content'), title = node('h3'), a = node('a', '', r.title); a.href = r.url; title.append(a); content.append(node('p', 'eyebrow', r.category || 'From the kitchen'), title, node('p', 'muted clamp', r.description), node('p', 'card-meta', r.minutes + ' min · ' + r.servings + ' servings')); card.append(photo, content); grid.append(card); }); syncFavorites();
        } catch (e) { status.textContent = 'Could not load current recipes. Please try again.'; const retry = node('button', 'button secondary', 'Retry'); retry.addEventListener('click', loadFavorites); status.append(' ', retry); }
    }
    $('#clear-favorites')?.addEventListener('click', () => { if (confirm('Clear all saved favorites?')) { store.set('favorites', []); loadFavorites(); syncFavorites(); } });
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
    $('#manual-item')?.addEventListener('submit', event => { event.preventDefault(); const f = event.currentTarget, data = new FormData(f); let quantity = null, text = ''; try { quantity = C.parseQuantity(data.get('quantity')); } catch (e) { text = String(data.get('quantity')).slice(0, 120); } const name = String(data.get('name')).trim(); if (!name) return; const items = shopping(); if (items.length >= 1000) { toast('Your list is full. Clear some items first.'); return; } items.push({ id: Date.now() + '-' + Math.random(), name, quantity, amount_text: text, unit: String(data.get('unit')).trim(), note: '', sources: ['Manual item'], checked: false }); store.set('shopping', items); f.reset(); renderShopping(); });
    $('#clear-shopping')?.addEventListener('click', () => { if (confirm('Clear your shopping list?')) { store.set('shopping', []); renderShopping(); } });
    $('#copy-list')?.addEventListener('click', () => copyText(shopping().map(i => (i.checked ? '[x] ' : '[ ] ') + (i.quantity === null ? (i.amount_text || '') : C.formatQuantity(i.quantity)) + ' ' + (i.unit || '') + ' ' + i.name + (i.note ? ' (' + i.note + ')' : '') + (i.sources?.length ? ' — ' + i.sources.join(', ') : '')).join('\n')));
    const data = $('#recipe-data');
    if (data) {
        const recipe = JSON.parse(data.dataset.json), original = Number(recipe.servings) > 0 ? Number(recipe.servings) : 1, servings = $('#servings');
        const fresh = () => ({ version: Number(recipe.version), step: 0, checks: {}, done: {}, timers: {} });
        let progress = store.get('progress:' + recipe.id, fresh()); if (!progress || typeof progress !== 'object') progress = fresh();
        progress = { ...fresh(), ...progress }; if (!progress.checks || typeof progress.checks !== 'object') progress.checks = {}; if (!progress.done || typeof progress.done !== 'object') progress.done = {}; if (!progress.timers || typeof progress.timers !== 'object') progress.timers = {};
        let outdated = Number(progress.version) !== Number(recipe.version), staleProgress = progress;
        if (outdated) { progress = fresh(); $('#outdated-progress').classList.remove('hidden'); toast('This recipe was updated. Open cooking mode to review saved progress.'); }
        progress.step = Math.max(0, Math.min(recipe.steps.length - 1, Number(progress.step) || 0));
        const save = () => store.set('progress:' + recipe.id, progress);
        function selectedServings() { const n = Number(servings.value); return Number.isFinite(n) && n > 0 && n <= 9999999 ? n : original; }
        function updateQuantities() { $$('[data-quantity]').forEach(el => { if (el.dataset.quantity !== '') el.textContent = C.formatQuantity(C.scale(el.dataset.quantity, selectedServings(), original)); }); $('#servings-label').textContent = C.formatQuantity(selectedServings()); buildCookingIngredients(); }
        servings.addEventListener('input', () => { servings.setCustomValidity(Number(servings.value) > 0 && Number(servings.value) <= 9999999 ? '' : 'Enter a positive serving count.'); updateQuantities(); });
        $('#reset-servings').addEventListener('click', () => { servings.value = original; servings.setCustomValidity(''); updateQuantities(); });
        function syncChecks() { $$('[data-ingredient-check]').forEach(input => { input.checked = !!progress.checks[input.dataset.ingredientCheck]; }); }
        document.addEventListener('change', event => { const input = event.target.closest('[data-ingredient-check]'); if (input) { progress.checks[input.dataset.ingredientCheck] = input.checked; save(); syncChecks(); } });
        $('#add-shopping').addEventListener('click', () => { if (!servings.reportValidity()) return; const incoming = []; recipe.groups.forEach(g => g.items.forEach(i => incoming.push({ ...i, id: Date.now() + '-' + Math.random(), quantity: C.scale(i.quantity, selectedServings(), original), sources: [recipe.title + ' (' + C.formatQuantity(selectedServings()) + ' ' + recipe.serving_label + ')'] }))); const list = C.mergeShopping(shopping(), incoming); if (list.length > 1000) { toast('Shopping list limit reached. Clear some items first.'); return; } store.set('shopping', list); toast('Ingredients added to your shopping list.'); });
        $('#share-recipe').addEventListener('click', async () => { const link = base + 'recipes/' + recipe.slug; if (navigator.share) { try { await navigator.share({ title: recipe.title, url: link }); return; } catch (e) { if (e.name === 'AbortError') return; } } copyText(link); });
        function buildCookingIngredients() { const root = $('#cooking-ingredients'); root.replaceChildren(); recipe.groups.forEach((g, gi) => { root.append(node('h4', 'ingredient-group-title', g.name)); g.items.forEach((i, ii) => { const label = node('label', 'check-label'), check = node('input'); check.type = 'checkbox'; check.dataset.ingredientCheck = gi + '-' + ii; check.checked = !!progress.checks[gi + '-' + ii]; label.append(check, node('span', '', (i.quantity === null ? (i.amount_text || '') : C.formatQuantity(C.scale(i.quantity, selectedServings(), original))) + ' ' + i.unit + ' ' + i.name + (i.note ? ', ' + i.note : ''))); root.append(label); }); }); }
        const dialog = $('#cooking-dialog'); let audioContext = null;
        function enableAudio() { try { audioContext ??= new (window.AudioContext || window.webkitAudioContext)(); audioContext.resume(); } catch (e) { } }
        function beep() { if (!audioContext || audioContext.state !== 'running') return; const o = audioContext.createOscillator(), g = audioContext.createGain(); o.frequency.value = 740; g.gain.value = 0.12; o.connect(g); g.connect(audioContext.destination); o.start(); g.gain.exponentialRampToValueAtTime(.001, audioContext.currentTime + .6); o.stop(audioContext.currentTime + .6); }
        function showStep() { const s = recipe.steps[progress.step]; if (!s) return; $('#step-position').textContent = 'STEP ' + (progress.step + 1) + ' OF ' + recipe.steps.length; $('#cooking-step-title').textContent = s.title || 'Step ' + (progress.step + 1); $('#cooking-step-body').textContent = s.body; $('#step-done').checked = !!progress.done[progress.step]; $('#previous-step').disabled = progress.step === 0; $('#next-step').disabled = progress.step === recipe.steps.length - 1; const img = $('#cooking-step-photo'); img.classList.toggle('hidden', !s.image_id); if (s.image_id) { img.src = base + 'media/' + s.image_id + '/480'; img.alt = s.image_alt || ''; } $('#timer-panel').classList.toggle('hidden', !Number(s.timer_seconds)); tick(); }
        $('#start-cooking').addEventListener('click', () => { if (!recipe.steps.length) { toast('This draft does not have instructions yet.'); return; } enableAudio(); showStep(); buildCookingIngredients(); dialog.showModal(); });
        $('#close-cooking').addEventListener('click', () => dialog.close());
        $('#previous-step').addEventListener('click', () => { progress.step = Math.max(0, progress.step - 1); save(); showStep(); });
        $('#next-step').addEventListener('click', () => { progress.step = Math.min(recipe.steps.length - 1, progress.step + 1); save(); showStep(); });
        $('#step-done').addEventListener('change', event => { progress.done[progress.step] = event.target.checked; save(); });
        function resetProgress() { progress = fresh(); outdated = false; $('#outdated-progress').classList.add('hidden'); save(); syncChecks(); buildCookingIngredients(); showStep(); }
        $('#reset-progress').addEventListener('click', () => { if (confirm('Reset this recipe’s checklist, completed steps, and timers?')) resetProgress(); });
        $('#reset-outdated').addEventListener('click', resetProgress);
        $('#keep-progress').addEventListener('click', () => { progress.checks = staleProgress.checks || {}; outdated = false; $('#outdated-progress').classList.add('hidden'); save(); syncChecks(); buildCookingIngredients(); toast('Checklist kept. Steps and timers restarted for the new recipe version.'); });
        $('#timer-start').addEventListener('click', () => { enableAudio(); const seconds = Number(recipe.steps[progress.step]?.timer_seconds) || 0; progress.timers[progress.step] = { target: Date.now() + seconds * 1000, paused: false, remaining: seconds * 1000, notified: false }; save(); tick(); });
        $('#timer-pause').addEventListener('click', () => { enableAudio(); const t = progress.timers[progress.step]; if (!t) return; progress.timers[progress.step] = t.paused ? C.timerResume(t) : C.timerPause(t); save(); tick(); });
        $('#timer-cancel').addEventListener('click', () => { delete progress.timers[progress.step]; save(); tick(); });
        function tick() {
            let dirty = false;
            Object.entries(progress.timers).forEach(([key, t]) => { if (!t.paused && C.timerRemaining(t) <= 0 && !t.notified) { t.notified = true; dirty = true; toast('Timer finished for step ' + (Number(key) + 1) + '.'); beep(); } });
            if (dirty) save(); const t = progress.timers[progress.step], remaining = t ? C.timerRemaining(t) : (Number(recipe.steps[progress.step]?.timer_seconds) || 0) * 1000, s = Math.ceil(remaining / 1000); $('#timer-display').textContent = String(Math.floor(s / 60)).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0'); $('#timer-pause').textContent = t?.paused ? 'Resume' : 'Pause'; $('#timer-pause').disabled = !t || remaining <= 0; $('#timer-cancel').disabled = !t; $('#timer-start').textContent = t ? 'Restart timer' : 'Start timer'; $('#timer-status').textContent = t ? (remaining <= 0 ? 'Time’s up!' : t.paused ? 'Timer paused.' : 'Timer running.') : ''; $('#timer-panel').classList.toggle('timer-complete', !!t && remaining <= 0);
        }
        setInterval(tick, 500); document.addEventListener('visibilitychange', () => { if (!document.hidden) tick(); });
        updateQuantities(); syncChecks(); showStep();
    }
    window.addEventListener('storage', event => { if (event.key === prefix + 'favorites') { syncFavorites(); if ($('#favorites-grid')) loadFavorites(); } if (event.key === prefix + 'shopping') renderShopping(); });
    syncFavorites(); loadFavorites(); renderShopping();
})();
