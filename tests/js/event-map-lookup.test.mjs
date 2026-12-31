import test from 'node:test'
import assert from 'node:assert/strict'
import { readFileSync } from 'node:fs'
import { runInNewContext } from 'node:vm'

function setup({ location = '', address = '', fetch = async () => response('Aula', 'Jalan Uji'), timers = {}, geolocation, point = [] } = {}) {
    const context = { fetch, navigator: { geolocation }, AbortController, Event, setTimeout, clearTimeout, ...timers }
    const source = readFileSync(new URL('../../resources/views/admin/invitations/show.blade.php', import.meta.url), 'utf8').match(/<script>([\s\S]*?)<\/script>/)[1]
    runInNewContext(source, context)
    const editor = context.eventMapLookup('/map-details', '/places', ...point)
    const changes = []
    editor.$el = { elements: { _token: { value: 'synthetic-token' } } }
    editor.$refs = { mapsUrl: { value: 'https://maps.app.goo.gl/first', form: editor.$el, dispatchEvent() {
        changes.push('mapsUrl')
        if (!editor.settingLink) editor.scheduleLookup()
    } } }
    for (const [field, value] of Object.entries({ location, location_detail: address })) {
        editor.$refs[field] = { value, dispatchEvent() { editor.edited(field); changes.push(field) } }
    }
    return { editor, changes }
}

const response = (location, location_detail) => ({ ok: true, json: async () => ({ location, location_detail }) })
const deferred = () => { let resolve; const promise = new Promise(done => { resolve = done }); return { promise, resolve } }

test('explicit search fills a selected place without a second request or overwriting saved text', async () => {
    const requests = []
    const { editor, changes } = setup({ location: 'Manual', fetch: async (url, options) => {
        requests.push([url, JSON.parse(options.body)])
        return { ok: true, json: async () => [{ lat: 0, lon: -1.1234568, location: 'Aula', location_detail: 'Alamat' }] }
    } })
    editor.query = 'ab'
    await editor.searchPlaces()
    editor.query = ' Aula '
    assert.equal(requests.length, 0)
    await editor.searchPlaces()
    const [place] = editor.results
    editor.selectPoint([place.lat, place.lon], place)
    assert.deepEqual(requests, [['/places', { query: 'Aula' }]])
    assert.equal(editor.$refs.mapsUrl.value, 'https://www.google.com/maps?q=0.000000,-1.123457')
    assert.equal(editor.$refs.location.value, 'Manual')
    assert.deepEqual(changes, ['mapsUrl', 'location_detail'])
    editor.$refs.mapsUrl.value = ''
    editor.scheduleLookup()
    assert.equal(editor.point, null)
    assert.equal(editor.$refs.location_detail.value, '')
})

test('reverse lookup never moves the pin and late responses cannot replace a new point', async () => {
    const pending = deferred()
    const { editor } = setup({ fetch: async (_, options) => JSON.parse(options.body).lat === 1 ? pending.promise
        : { ok: true, json: async () => [{ lat: 9, lon: 9, location: 'Dekat' }] } })
    const first = editor.selectPoint([1, 1])
    await editor.selectPoint([2, 0])
    pending.resolve({ ok: true, json: async () => [{ location: 'Lama' }] })
    await first
    assert.deepEqual([...editor.point], [2, 0])
    assert.equal(editor.$refs.location.value, 'Dekat')
})

test('GPS is opt-in, handles denial, and ignores stale callbacks', () => {
    let success, denied
    const { editor } = setup({ point: ['0', '0'], geolocation: { getCurrentPosition(ok, fail) { success = ok; denied = fail } } })
    assert.equal(success, undefined)
    editor.locate()
    denied()
    assert.match(editor.message, /manual/)
    assert.deepEqual([...editor.point], [0, 0])
    editor.locate()
    editor.selectPoint([3, 4], {})
    success({ coords: { latitude: 5, longitude: 6 } })
    assert.deepEqual([...editor.point], [3, 4])
})

test('invalid old input, absent GPS and failed geocoding leave manual entry available', async () => {
    const { editor } = setup({ point: [91, 1], fetch: async () => ({ ok: false, status: 429 }) })
    assert.equal(editor.point, null)
    editor.locate()
    assert.match(editor.message, /manual/)
    await editor.selectPoint([0, 0])
    assert.match(editor.message, /manual/)
    assert.equal(editor.$refs.mapsUrl.value, 'https://www.google.com/maps?q=0.000000,0.000000')
})

test('fills available fields only, keeps link unchanged, and marks generated fields dirty', async () => {
    let sent
    const { editor, changes } = setup({ fetch: async (url, options) => { sent = { url, options }; return response('Aula', 'Jalan Uji') } })
    await editor.lookup()
    assert.equal(editor.$refs.location.value, 'Aula')
    assert.equal(editor.$refs.location_detail.value, 'Jalan Uji')
    assert.deepEqual(changes, ['location', 'location_detail'])
    assert.equal(editor.$refs.mapsUrl.value, 'https://maps.app.goo.gl/first')
    assert.equal(sent.url, '/map-details')
    assert.equal(sent.options.headers['X-CSRF-TOKEN'], 'synthetic-token')
    assert.equal(JSON.parse(sent.options.body).url, editor.$refs.mapsUrl.value)
    assert.equal(editor.loading, false)
    editor.destroy()
})

test('existing, corrected, and manually cleared values are never overwritten', async () => {
    const { editor } = setup({ location: 'Tersimpan' })
    await editor.lookup()
    assert.equal(editor.$refs.location.value, 'Tersimpan')
    editor.$refs.location_detail.value = ''
    editor.edited('location_detail')
    await editor.lookup()
    assert.equal(editor.$refs.location_detail.value, '')
    assert.match(editor.message, /dipertahankan/)
    editor.destroy()
})

test('typing while a request is pending protects the manual correction', async () => {
    const pending = deferred()
    const { editor } = setup({ fetch: () => pending.promise })
    const request = editor.lookup()
    editor.$refs.location.value = 'Koreksi'
    editor.edited('location')
    pending.resolve(response('Aula', 'Jalan'))
    await request
    assert.equal(editor.$refs.location.value, 'Koreksi')
    assert.equal(editor.$refs.location_detail.value, 'Jalan')
})

test('stale responses, including delayed JSON, cannot fill fields for another link', async () => {
    const pending = deferred()
    let calls = 0
    const { editor } = setup({ fetch: async () => ++calls === 1 ? { ok: true, json: () => pending.promise } : response('Baru', 'Alamat baru') })
    const first = editor.lookup()
    await Promise.resolve()
    editor.$refs.mapsUrl.value = 'https://maps.app.goo.gl/second'
    const second = editor.lookup()
    await second
    pending.resolve({ location: 'Lama', location_detail: 'Alamat lama' })
    await first
    assert.equal(editor.$refs.location.value, 'Baru')
    assert.equal(editor.$refs.location_detail.value, 'Alamat baru')
    assert.equal(editor.loading, false)
})

test('changing a link clears only uncorrected generated values and aborts pending requests', async () => {
    let signal
    const { editor } = setup({ fetch: async (_, options) => { signal = options.signal; return response('Aula', 'Jalan') } })
    await editor.lookup()
    editor.$refs.location.value = 'Koreksi'
    editor.edited('location')
    editor.$refs.mapsUrl.value = ''
    editor.scheduleLookup()
    assert.equal(signal.aborted, true)
    assert.equal(editor.$refs.location.value, 'Koreksi')
    assert.equal(editor.$refs.location_detail.value, '')
    assert.equal(editor.message, '')
    editor.destroy()
})

test('failure, partial data and rate limiting leave manual entry and the saved link available', async () => {
    for (const fetch of [async () => response('Aula', null), async () => ({ ok: false, status: 429 }),
        async () => ({ ok: false, status: 403 }), async () => { throw new Error('offline') }]) {
        const { editor } = setup({ address: 'Manual', fetch })
        await editor.lookup()
        assert.equal(editor.$refs.location_detail.value, 'Manual')
        assert.equal(editor.$refs.mapsUrl.value, 'https://maps.app.goo.gl/first')
        assert.equal(editor.loading, false)
        assert.ok(editor.message)
    }
})

test('submitting or destroying the form cancels in-flight autofill', async () => {
    const pending = deferred()
    const { editor } = setup({ fetch: () => pending.promise })
    const request = editor.lookup()
    editor.cancelLookup()
    pending.resolve(response('Too late', 'Too late'))
    await request
    assert.equal(editor.$refs.location.value, '')
    assert.equal(editor.$refs.location_detail.value, '')
    assert.equal(editor.loading, false)
})

test('pasting or editing a link is debounced and never triggers a lookup at initial render', async () => {
    const queue = new Map(), sent = []
    let id = 0
    const { editor } = setup({
        timers: {
            setTimeout(callback, delay) { assert.equal(delay, 500); queue.set(++id, callback); return id },
            clearTimeout(id) { queue.delete(id) },
        },
        fetch: async (_, options) => { sent.push(JSON.parse(options.body).url); return response('Terakhir', null) },
    })
    assert.equal(queue.size, 0)
    editor.scheduleLookup()
    editor.$refs.mapsUrl.value = 'https://maps.app.goo.gl/latest'
    editor.scheduleLookup()
    assert.equal(queue.size, 1)
    assert.equal(sent.length, 0)
    await [...queue.values()][0]()
    assert.deepEqual(sent, ['https://maps.app.goo.gl/latest'])
    assert.equal(editor.$refs.location.value, 'Terakhir')
    editor.destroy()
})

test('each event form keeps its request and manual-edit state separate', async () => {
    const first = setup({ fetch: async () => response('Akad', 'Alamat akad') }).editor
    const second = setup({ fetch: async () => response('Resepsi', 'Alamat resepsi') }).editor
    first.$refs.location.value = 'Akad manual'
    first.edited('location')
    await Promise.all([first.lookup(), second.lookup()])
    assert.equal(first.$refs.location.value, 'Akad manual')
    assert.equal(first.$refs.location_detail.value, 'Alamat akad')
    assert.equal(second.$refs.location.value, 'Resepsi')
    assert.equal(second.$refs.location_detail.value, 'Alamat resepsi')
})
