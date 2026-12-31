import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import test from 'node:test';
import vm from 'node:vm';

function invitation({ reduced = false, animation = true } = {}) {
    let create;
    const document = { hidden: false, addEventListener: (_event, init) => init() };
    vm.runInNewContext(readFileSync('public/themes/elegant-white/js/script.js', 'utf8'), {
        document,
        window: { Alpine: { data: (_name, factory) => { create = factory; } } },
        matchMedia: () => ({ matches: reduced }),
        getComputedStyle: () => ({ display: 'block', animationName: animation ? 'letter-unfold' : 'none' }),
    });
    let plays = 0, focuses = 0;
    const app = Object.assign(create(), {
        $nextTick: callback => callback(),
        $refs: {
            audio: { paused: true },
            envelope: {},
            content: {
                querySelector: () => ({ getClientRects: () => [1] }),
                focus: () => { focuses++; },
                scrollIntoView() {},
            },
        },
        toggleMusic: async () => { plays++; },
    });
    return { app, plays: () => plays, focuses: () => focuses };
}

test('content waits for envelope completion while music starts on the first click', () => {
    const { app, plays, focuses } = invitation();
    app.openInvitation();
    app.openInvitation();
    assert.equal(plays(), 1);
    assert.equal(app.opening, true);
    assert.equal(app.opened, false);
    assert.equal(focuses(), 0);
    app.finishMotion({ animationName: 'letter-flap' });
    assert.equal(app.opened, false);
    app.finishMotion({ animationName: 'letter-unfold' });
    assert.equal(app.opened, true);
    assert.equal(app.opening, false);
    assert.deepEqual([...app.shortcuts], ['events', 'rsvp']);
    app.finishMotion({ animationName: 'letter-unfold' });
    app.openInvitation();
    assert.equal(focuses(), 1);
    assert.equal(plays(), 1);
});

test('reduced motion, paused effects, hidden page and missing CSS bypass the wait', () => {
    for (const state of ['reduced', 'paused', 'pageHidden', 'no-css']) {
        const { app } = invitation({ reduced: state === 'reduced', animation: state !== 'no-css' });
        if (state === 'paused' || state === 'pageHidden') app[state] = true;
        app.openInvitation();
        assert.equal(app.opened, true, state);
        assert.equal(app.opening, false, state);
    }
});

test('cancelling the envelope sequence reveals content instead of leaving a blank page', () => {
    const { app } = invitation();
    app.openInvitation();
    app.finishMotion({ animationName: 'letter-unfold' });
    assert.equal(app.opened, true);
    assert.equal(app.opening, false);
});
