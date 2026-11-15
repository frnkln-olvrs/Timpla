/* Pure calculation functions shared by the browser and Node tests. */
(function (root, factory) { if (typeof module === 'object' && module.exports) module.exports = factory(); else root.TimplaCore = factory(); })(typeof globalThis !== 'undefined' ? globalThis : this, function () {
    'use strict';
    function parseQuantity(raw) {
        let s = String(raw ?? '').trim(); if (!s) return null;
        const fractions = { '½': '1/2', '¼': '1/4', '¾': '3/4', '⅓': '1/3', '⅔': '2/3', '⅛': '1/8', '⅜': '3/8', '⅝': '5/8', '⅞': '7/8' };
        s = s.replace(/[½¼¾⅓⅔⅛⅜⅝⅞]/g, c => ' ' + fractions[c]).trim();
        let n, m = s.match(/^(?:(\d+)\s+)?(\d+)\/(\d+)$/);
        if (m) { if (Number(m[3]) === 0) throw Error('A fraction cannot have a zero denominator.'); n = Number(m[1] || 0) + Number(m[2]) / Number(m[3]); }
        else if (/^(?:\d+(?:\.\d*)?|\.\d+)$/.test(s)) n = Number(s);
        else throw Error('Use a quantity like 1.5, 1/2, or 1 1/2.');
        if (!Number.isFinite(n) || n < 0 || n > 99999999) throw Error('Quantity is outside the supported range.'); return n;
    }
    function formatQuantity(n) {
        if (n === null || n === '' || n === undefined) return ''; n = Number(n); if (!Number.isFinite(n)) return '';
        let whole = Math.floor(n), f = n - whole;
        for (const d of [2, 3, 4, 8]) { const a = Math.round(f * d); if (a > 0 && a < d && Math.abs(f - a / d) < 0.0001) return (whole ? whole + ' ' : '') + a + '/' + d; }
        return String(Math.round(n * 1000) / 1000);
    }
    function scale(quantity, servings, original) {
        if (quantity === null || quantity === '' || quantity === undefined) return null;
        if (!Number.isFinite(Number(servings)) || Number(servings) <= 0 || !Number.isFinite(Number(original)) || Number(original) <= 0) throw Error('Choose a positive serving count.');
        return Number(quantity) * Number(servings) / Number(original);
    }
    const normalize = s => String(s || '').trim().toLowerCase().replace(/\s+/g, ' ');
    function canonical(item) {
        const unit = normalize(item.unit), n = item.quantity === null || item.quantity === '' ? null : Number(item.quantity);
        const units = { g: ['g', 1], gram: ['g', 1], grams: ['g', 1], kg: ['g', 1000], kilogram: ['g', 1000], kilograms: ['g', 1000], ml: ['ml', 1], milliliter: ['ml', 1], milliliters: ['ml', 1], millilitre: ['ml', 1], millilitres: ['ml', 1], l: ['ml', 1000], liter: ['ml', 1000], liters: ['ml', 1000], litre: ['ml', 1000], litres: ['ml', 1000] };
        const mapping = units[unit] || [unit, 1];
        return { ...item, unit: mapping[0], quantity: n === null ? null : n * mapping[1], sources: [...(item.sources || [])] };
    }
    function mergeShopping(existing, incoming) {
        const list = existing.map(i => ({ ...i, sources: [...(i.sources || [])] }));
        for (const raw of incoming) {
            const next = canonical(raw);
            const found = next.quantity !== null && !next.amount_text ? list.find(i => { const c = canonical(i); return c.quantity !== null && !c.amount_text && normalize(c.name) === normalize(next.name) && c.unit === next.unit && normalize(c.note) === normalize(next.note); }) : null;
            if (found) { const c = canonical(found); found.unit = c.unit; found.quantity = c.quantity + next.quantity; found.sources = [...new Set([...(found.sources || []), ...next.sources])]; found.checked = false; }
            else list.push({ ...next, checked: false });
        } return list;
    }
    function timerRemaining(timer, now = Date.now()) { if (!timer) return 0; return Math.max(0, timer.paused ? Number(timer.remaining) : Number(timer.target) - now); }
    function timerPause(timer, now = Date.now()) { return { ...timer, remaining: timerRemaining(timer, now), paused: true }; }
    function timerResume(timer, now = Date.now()) { return { ...timer, target: now + Number(timer.remaining), paused: false }; }
    return { parseQuantity, formatQuantity, scale, mergeShopping, timerRemaining, timerPause, timerResume };
});
