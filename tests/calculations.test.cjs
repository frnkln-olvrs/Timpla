const { test } = require('node:test'), assert = require('node:assert/strict'), C = require('../public/assets/core.js');
test('fractions, mixed numbers, unicode fractions and decimals normalize', () => {
    for (const [raw, n] of [['1 1/2', 1.5], ['½', .5], ['1½', 1.5], ['.25', .25], ['0', 0], ['', null], ['⅔', 2 / 3]]) assert.equal(C.parseQuantity(raw), n);
    for (const raw of ['1/0', '-1', 'abc', 'Infinity']) assert.throws(() => C.parseQuantity(raw));
});
test('scaling always starts from originals and leaves nonnumeric amounts alone', () => {
    assert.equal(C.scale(2, 3, 4), 1.5); assert.equal(C.scale(null, 8, 4), null); assert.equal(C.scale(2, 4, 4), 2);
    assert.throws(() => C.scale(2, 0, 4)); assert.throws(() => C.scale(2, 4, 0));
    assert.equal(C.formatQuantity(1.5), '1 1/2'); assert.equal(C.formatQuantity(.333333), '1/3'); assert.equal(C.formatQuantity(0), '0');
});
const i = (name, quantity, unit, note = '', amount_text = '', source = 'Recipe A') => ({ name, quantity, unit, note, amount_text, sources: [source] });
test('metric units merge, notes and incompatible measures stay separate', () => {
    const source = [i('Flour', 500, 'g')]; const merged = C.mergeShopping(source, [i(' flour ', 1, 'kg', '', '', 'Recipe B'), i('Flour', 1, 'cup'), i('Flour', 100, 'g', 'sifted')]);
    assert.equal(merged.length, 3); assert.equal(merged[0].quantity, 1500); assert.equal(merged[0].unit, 'g'); assert.deepEqual(merged[0].sources, ['Recipe A', 'Recipe B']); assert.equal(source[0].quantity, 500);
    const liquid = C.mergeShopping([i('Water', 250, 'ml')], [i('Water', .75, 'l')]); assert.equal(liquid[0].quantity, 1000);
});
test('nonnumeric and ambiguous ingredients never merge', () => {
    const r = C.mergeShopping([i('Salt', null, '', '', 'to taste')], [i('Salt', null, '', '', 'to taste'), i('Egg', 1, 'piece'), i('Eggs', 1, 'piece')]); assert.equal(r.length, 4);
});
test('timestamp timers catch up, pause, resume and complete', () => {
    let t = { target: 61000, paused: false }; assert.equal(C.timerRemaining(t, 1000), 60000); assert.equal(C.timerRemaining(t, 46000), 15000);
    t = C.timerPause(t, 46000); assert.equal(C.timerRemaining(t, 999999), 15000); t = C.timerResume(t, 100000); assert.equal(t.target, 115000); assert.equal(C.timerRemaining(t, 116000), 0);
});
