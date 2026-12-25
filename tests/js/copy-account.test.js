import assert from 'node:assert/strict';
import test from 'node:test';
import { copyAccount } from '../../resources/js/invitation/copy-account.js';

function setup(t) {
    t.mock.timers.enable({ apis: ['setTimeout'] });
    t.after(() => { delete navigator.clipboard; });
    return copyAccount();
}

test('only the clicked account confirms a completed write, even on double click', async t => {
    const first = setup(t);
    const second = copyAccount();
    const pending = Promise.withResolvers();
    const writes = [];
    navigator.clipboard = { writeText(number) { writes.push(number); return pending.promise; } };
    const copy = first.copyNumber('001234');
    await first.copyNumber('001234');
    assert.deepEqual(writes, ['001234']);
    assert.equal(first.copying, true);
    assert.equal(first.copied, false);
    assert.equal(second.copying, false);
    pending.resolve();
    await copy;
    assert.equal(first.copying, false);
    assert.equal(first.copied, true);
    assert.equal(second.copied, false);
    t.mock.timers.tick(1500);
    await first.copyNumber('001234');
    t.mock.timers.tick(1999);
    assert.equal(first.copied, true);
    t.mock.timers.tick(1);
    assert.equal(first.copied, false);
});

test('missing or denied clipboard never reports success and allows retry', async t => {
    const card = setup(t);
    for (const clipboard of [undefined, { writeText: async () => { throw new Error('Denied'); } }]) {
        navigator.clipboard = clipboard;
        await card.copyNumber('005678');
        assert.equal(card.copyFailed, true);
        assert.equal(card.copying, false);
        assert.equal(card.copied, false);
    }
    navigator.clipboard = { writeText: async () => {} };
    await card.copyNumber('005678');
    assert.equal(card.copyFailed, false);
    assert.equal(card.copied, true);
    card.destroy();
    t.mock.timers.tick(2000);
    assert.equal(card.copied, true);
});

test('a late clipboard response cannot restart a destroyed card', async t => {
    const card = setup(t);
    navigator.clipboard = { writeText: async () => {} };
    const copy = card.copyNumber('001234');
    card.destroy();
    await copy;
    assert.equal(card.copied, false);
});
