import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import test from 'node:test';
import { runInNewContext } from 'node:vm';

function scripts(context) {
    for (const view of ['message', 'share']) {
        const file = new URL(`../../resources/views/workspace/guests/${view}.blade.php`, import.meta.url);
        const [, script] = readFileSync(file, 'utf8').match(/<script>([\s\S]*?)<\/script>/);
        runInNewContext(script, context);
    }
    return context;
}

test('clipboard rejection selects the original text for manual copy if legacy copy fails', async () => {
    const field = { setAttribute() {}, select() { this.selected = true; } };
    const output = { replaceChildren() {}, append(label, element) { this.field = element; } };
    const context = scripts({
        navigator: { clipboard: { writeText: async () => { throw Error('denied'); } } },
        document: { createElement: () => field, execCommand: () => false },
    });
    await context.copyInvitation('A\nB', output);
    assert.equal(output.field.value, 'A\nB');
    assert.equal(output.field.selected, true);
    assert.equal(output.textContent, undefined);
    context.document.execCommand = command => command === 'copy';
    await context.copyInvitation('C', output);
    assert.equal(output.textContent, 'Berhasil disalin.');
});

test('bulk confirmation includes count and impact, cancellation blocks submission and copy stays local', () => {
    let prompt, copied;
    const context = scripts({
        confirm: text => { prompt = text; return false; },
        navigator: { clipboard: { writeText: async text => { copied = text; } } },
    });
    const form = {
        elements: { category: { selectedOptions: [{ text: 'VIP' }] }, confirmed_count: {} },
        querySelectorAll(selector) {
            assert.match(selector, /:checked$/);
            return ['link-1', 'link-3'].map(link => ({ closest: () => ({ querySelector: () => ({ dataset: { link } }) }) }));
        },
        querySelector: () => ({ replaceChildren() {} }),
    };
    function submit(value) {
        let blocked = false;
        context.confirmGuestAction({ target: form, submitter: { value }, preventDefault() { blocked = true; } });
        return blocked;
    }
    for (const [action, impact] of Object.entries({ delete: 'RSVP', category: 'VIP', export: 'CSV', copy: 'papan klip' })) {
        assert.equal(submit(action), true);
        assert.ok(prompt.startsWith('2 tamu:') && prompt.includes(impact));
        assert.equal(form.elements.confirmed_count.value, '');
    }
    assert.equal(copied, undefined);
    context.confirm = () => true;
    assert.equal(submit('copy'), true);
    assert.equal(copied, 'link-1\nlink-3');
    assert.equal(submit('delete'), false);
    assert.equal(form.elements.confirmed_count.value, 2);
});
