import test from 'node:test'
import assert from 'node:assert/strict'
import { readFileSync } from 'node:fs'
import { runInNewContext } from 'node:vm'

function script(view, context) {
    const path = new URL(`../../resources/views/admin/invitations/${view}.blade.php`, import.meta.url)
    const [, source] = readFileSync(path, 'utf8').match(/<script>([\s\S]*?)<\/script>/)
    runInNewContext(source, context)
    return context
}

test('12.6: recolor existing previews and newly opened dialogs without navigation', () => {
    const { invitationEditor } = script('show', {})
    const editor = invitationEditor('colors', 'maroon-gold')
    const frame = () => ({ contentDocument: { documentElement: {
        hasAttribute: key => key === 'data-variant', dataset: { variant: 'maroon-gold' },
    } } })
    const preview = frame(), dialog = frame()
    const form = {}, other = {}
    editor.mark({ target: { form: other } })
    editor.mark({ target: { form, name: 'variant', defaultChecked: false } })
    assert.equal(editor.dirty.length, 2)
    editor.mark({ target: { form, name: 'variant', defaultChecked: true } })
    assert.equal(editor.dirty.length, 1)
    assert.equal(editor.dirty[0], other)
    editor.$root = { querySelectorAll: () => [preview, { contentDocument: null }] }
    editor.changeColor('navy-gold')
    editor.paint(dialog)
    for (const item of [preview, dialog]) {
        assert.equal(item.contentDocument.documentElement.dataset.variant, 'navy-gold')
        assert.equal(item.src, undefined)
    }
})

test('10.16: cancel navigation or another submit without discarding edits', () => {
    const { invitationEditor } = script('show', { confirm: () => false })
    const editor = invitationEditor('events')
    const form = {}
    editor.mark({ target: { form } })
    editor.choose('stories')
    assert.equal(editor.tab, 'events')
    let blocked = false
    editor.saving({ target: {}, preventDefault() { blocked = true } })
    assert.ok(blocked)
    assert.equal(editor.dirty.length, 1)
    editor.saving({ target: form })
    assert.equal(editor.dirty.length, 0)
})

test('10.17/19: one selection, one failure, retry only that file and refresh after each batch', async () => {
    const sent = []
    const events = []
    const { galleryEditor } = script('editor/galleries', {
        FormData,
        async fetch(url, { body }) {
            const name = body.get('file_upload').name
            sent.push(name)
            const ok = name !== '7.png' || sent.length > 20
            return { ok, json: async () => ok ? { id: sent.length } : { message: 'Uji' } }
        },
    })
    const upload = { elements: { _token: {}, caption: {}, file_upload: {} } }
    const editor = galleryEditor([])
    editor.$refs = { upload, order: {} }
    editor.dirty = [upload]
    editor.$dispatch = name => events.push(name)
    editor.queue = Array.from({ length: 20 }, (_, i) => ({ file: new File([], `${i}.png`), state: 'Menunggu' }))
    await editor.send()
    assert.equal(editor.photos.length, 19)
    assert.ok(editor.queue[7].failed && editor.pending)
    await editor.send(7)
    assert.equal(editor.photos.length, 20)
    assert.equal(sent.length, 21)
    assert.equal(sent.at(-1), '7.png')
    assert.equal(editor.pending, false)
    assert.equal(editor.dirty.length, 0)
    assert.deepEqual(events, ['refresh-preview', 'refresh-preview'])
    editor.move(1, -1)
    assert.equal(editor.photos[0].id, 2)
    assert.equal(editor.dirty[0], editor.$refs.order)
})
