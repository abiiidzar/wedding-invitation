import assert from 'node:assert/strict';
import test from 'node:test';
import { rsvpForm } from '../../resources/js/invitation/rsvp-form.js';

function guest(t, respond) {
    globalThis.document = { querySelector: () => ({ content: 'csrf-test' }) };
    t.after(() => { delete globalThis.document; });
    t.mock.method(globalThis, 'fetch', respond);
    return { ...rsvpForm(), slug: 'simulasi', token: 'tamu' };
}

test('one JSON request per confirmation, even with repeated clicks', async t => {
    const app = guest(t, async () => Response.json({ status: 'success' }));
    app.form.count = '2';
    app.form.message = 'Sampai jumpa';
    const pending = app.submit();
    assert.equal(app.submitting, true);
    await app.submit();
    await pending;
    assert.equal(app.submitted, true);
    assert.equal(app.submitting, false);
    await app.submit();
    assert.equal(fetch.mock.callCount(), 1);
    const [url, request] = fetch.mock.calls[0].arguments;
    assert.equal(url, '/invitation/simulasi/tamu/rsvp');
    assert.equal(request.method, 'POST');
    assert.equal(request.headers.Accept, 'application/json');
    assert.equal(request.headers['X-CSRF-TOKEN'], 'csrf-test');
    assert.deepEqual(JSON.parse(request.body), { attendance: 'hadir', guest_count: '2', message: 'Sampai jumpa' });
});

test('validation keeps input and allows retry without a stale count for a decline', async t => {
    const app = guest(t, async () => Response.json({ status: 'success' }));
    fetch.mock.mockImplementationOnce(() => Response.json({ errors: { message: ['Pesan terlalu panjang.'] } }, { status: 422 }));
    app.form.message = 'Draf';
    await app.submit();
    assert.equal(app.error, 'Pesan terlalu panjang.');
    assert.equal(app.form.message, 'Draf');
    app.form.attend = 'tidak_hadir';
    await app.submit();
    assert.equal(app.submitted, true);
    assert.equal(app.error, '');
    assert.deepEqual(JSON.parse(fetch.mock.calls[1].arguments[1].body), {
        attendance: 'tidak_hadir', guest_count: null, message: 'Draf',
    });
});

test('public and previously confirmed guests never post', async t => {
    const app = guest(t, () => assert.fail());
    await { ...app, token: null }.submit();
    await { ...app, ...rsvpForm(true) }.submit();
    assert.equal(fetch.mock.callCount(), 0);
});

test('duplicate, expired session, server, HTML and network errors never show success', async t => {
    const app = guest(t, async () => { throw new Error('Offline'); });
    for (const [response, message] of [
        [Response.json({ message: 'Sudah RSVP.' }, { status: 400 }), /Sudah RSVP/],
        [Response.json({}, { status: 419 }), /Sesi/],
        [Response.json({}, { status: 500 }), /belum berhasil/],
        [new Response('<html>'), /belum diketahui/],
        [null, /belum diketahui/],
    ]) {
        if (response) fetch.mock.mockImplementationOnce(() => response);
        await app.submit();
        assert.match(app.error, message);
        assert.equal(app.submitted, false);
        assert.equal(app.submitting, false);
    }
});
