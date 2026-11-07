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
    function timerPause(timer, now = Date.now()) { return { ...timer, remaining: timerRemaining(timer, now), paused: true }; }
    function timerResume(timer, now = Date.now()) { return { ...timer, target: now + Number(timer.remaining), paused: false }; }
    return { parseQuantity, formatQuantity, scale, timerPause, timerResume };
});
