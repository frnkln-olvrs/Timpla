(function () {
    const C = window.TimplaCore, $ = s => document.querySelector(s), $$ = s => [...document.querySelectorAll(s)], base = document.body.dataset.base;
    const memory = {}, prefix = 'timpla:'; let storageOK = true;
    function warnStorage() { storageOK = false; $('#storage-warning')?.classList.remove('hidden'); }
    try { localStorage.setItem(prefix + 'check', '0'); localStorage.removeItem(prefix + 'check'); } catch (e) { warnStorage(); }
    const store = {
        get(key, fallback) { try { const raw = storageOK ? localStorage.getItem(prefix + key) : memory[key]; return raw ? JSON.parse(raw) : fallback; } catch (e) { return fallback; } },
        set(key, value) { const raw = JSON.stringify(value); memory[key] = raw; try { if (storageOK) localStorage.setItem(prefix + key, raw); } catch (e) { warnStorage(); } },
        clear() { Object.keys(memory).forEach(k => delete memory[k]); try { Object.keys(localStorage).filter(k => k.startsWith(prefix)).forEach(k => localStorage.removeItem(k)); } catch (e) { warnStorage(); } }
    };
    function favorites() { return asArray(store.get('favorites', [])).map(Number).filter(Number.isSafeInteger).filter(x => x > 0).slice(0, 100); }
    function setTheme() { const t = $('#theme').value; try { localStorage.setItem(prefix + 'theme', t); } catch (e) { } const dark = t === 'dark' || (t === 'system' && matchMedia('(prefers-color-scheme: dark)').matches); document.documentElement.classList.toggle('dark', dark); document.documentElement.style.colorScheme = dark ? 'dark' : 'light'; }
    $('#theme')?.addEventListener('change',setTheme);matchMedia('(prefers-color-scheme: dark)').addEventListener('change',setTheme);
})();
