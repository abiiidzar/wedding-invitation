import assert from 'node:assert/strict';
import test from 'node:test';
import { wishBoard } from '../../resources/js/invitation/wish-board.js';

function board(t, respond) {
    globalThis.document = { querySelector: () => ({ content: 'csrf-test' }) };
    t.after(() => { delete globalThis.document; });
    t.mock.method(globalThis, 'fetch', respond);
    return wishBoard('contoh', 'simulasi');
}

test('public board performs no requests', async t => {
    t.mock.method(globalThis, 'fetch', () => assert.fail());
    const app = wishBoard('contoh', null);
    app.newMsg = 'Selamat';
    await app.init();
    await app.submitWish();
    await app.likeWish({ id: 1 });
    assert.equal(fetch.mock.callCount(), 0);
});

test('failed load can retry and cannot overwrite a new post', async t => {
    const app = board(t, () => Response.json([{ id: 1, likes: 3 }]));
    fetch.mock.mockImplementationOnce(() => new Response('<html>'));
    await app.init();
    assert.equal(app.loadFailed, true);
    app.newMsg = 'Selamat';
    const loading = app.init();
    await app.submitWish();
    await loading;
    assert.equal(app.loadFailed, false);
    assert.equal(fetch.mock.callCount(), 2);
    assert.equal(fetch.mock.calls[0].arguments[0], '/invitation/contoh/simulasi/wishes');
    assert.deepEqual(app.wishes, [{ id: 1, likes: 3, liking: false, liked: false, likeFailed: false }]);
});

test('only one trimmed message is posted and prepended on double submit', async t => {
    const app = board(t, () => Response.json({ wish: { id: 2, message: 'Selamat' } }));
    app.wishes = [{ id: 1 }];
    app.newMsg = '  ';
    await app.submitWish();
    app.newMsg = '  Selamat  ';
    await Promise.all([app.submitWish(), app.submitWish()]);
    assert.equal(fetch.mock.callCount(), 1);
    const [url, options] = fetch.mock.calls[0].arguments;
    assert.equal(url, '/invitation/contoh/simulasi/wishes');
    assert.equal(options.method, 'POST');
    assert.equal(options.headers['X-CSRF-TOKEN'], 'csrf-test');
    assert.deepEqual(JSON.parse(options.body), { message: 'Selamat' });
    assert.deepEqual(app.wishes, [
        { id: 2, message: 'Selamat', likes: 0, liking: false, liked: false, likeFailed: false },
        { id: 1 },
    ]);
    assert.equal(app.newMsg, '');
    assert.equal(app.submitting, false);
});

test('validation and network failures preserve the draft', async t => {
    const app = board(t, () => { throw new Error('Offline'); });
    fetch.mock.mockImplementationOnce(() => Response.json({ errors: { message: ['Terlalu pendek'] } }, { status: 422 }));
    app.newMsg = 'ab';
    await app.submitWish();
    assert.equal(app.error, 'Terlalu pendek');
    await app.submitWish();
    assert.match(app.error, /koneksi/);
    assert.equal(app.newMsg, 'ab');
    assert.equal(app.submitting, false);
    assert.deepEqual(app.wishes, []);
});

test('failed like leaves count intact; retry uses server count only once', async t => {
    const app = board(t, () => Response.json({ likes: 9 }));
    fetch.mock.mockImplementationOnce(() => Response.json({}, { status: 500 }));
    const wish = { id: 7, likes: 3, liked: false, liking: false };
    await app.likeWish(wish);
    assert.equal(wish.likes, 3);
    assert.equal(wish.likeFailed, true);
    assert.equal(wish.liking || wish.liked, false);
    const retry = app.likeWish(wish);
    assert.equal(wish.liking, true);
    await Promise.all([retry, app.likeWish(wish)]);
    await app.likeWish(wish);
    assert.equal(fetch.mock.callCount(), 2);
    assert.equal(fetch.mock.calls[1].arguments[0], '/wishes/7/like');
    assert.deepEqual(JSON.parse(fetch.mock.calls[1].arguments[1].body), { token: 'simulasi' });
    assert.equal(wish.likes, 9);
    assert.equal(wish.liked, true);
    assert.equal(wish.liking, false);
    assert.equal(wish.likeFailed, false);
});
