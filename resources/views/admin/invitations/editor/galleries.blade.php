@php
    $photos = $invitation->galleries->map(fn ($photo) => ['id' => $photo->id, 'url' => $photo->file_url, 'caption' => $photo->caption]);
@endphp
<div x-data="galleryEditor(@js($photos))" class="space-y-5">
    <form method="POST" action="{{ route($contentRoute.'galleries.store', $invitation) }}" enctype="multipart/form-data"
          x-ref="upload" @submit="if (pending) { $event.preventDefault(); send() }" class="grid gap-3">
        @csrf
        <label>Pilih satu atau beberapa foto
            <input type="file" name="file_upload" multiple accept="image/jpeg,image/png,image/webp,image/gif" class="{{ $field }}"
                   :disabled="busy" @change="queue = Array.from($el.files, file => ({file, state: 'Menunggu'}))">
        </label>
        <label>Atau tautan foto<input name="file_url" type="url" class="{{ $field }}" value="{{ $value('file_url') }}" :disabled="pending" :required="!pending"></label>
        <label>Keterangan (opsional)<input name="caption" class="{{ $field }}" value="{{ $value('caption') }}" :disabled="busy"></label>
        <button class="{{ $primary }}" :disabled="busy || (pending && !queue.some(row => row.state === 'Menunggu'))">Tambah foto</button>
        <ul aria-live="polite">
            <template x-for="(row, index) in queue" :key="index">
                <li class="py-1">
                    <span x-text="row.file.name + ': ' + row.state"></span>
                    <button type="button" class="py-3 underline text-[#D4AF37]" x-show="row.failed" :disabled="busy" @click="send(index)">Coba lagi</button>
                </li>
            </template>
        </ul>
    </form>
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
        <template x-for="(photo, index) in photos" :key="photo.id">
            <div class="min-w-0">
                <label class="block cursor-pointer">
                    <img :src="photo.url" :alt="photo.caption || 'Foto ' + (index + 1)" class="w-full h-32 rounded-lg object-cover">
                    <span class="block py-3"><input type="checkbox" :value="photo.id" x-model="selected"> Pilih <span x-text="index + 1"></span></span>
                </label>
                <p x-text="photo.caption"></p>
                <button class="py-3 pr-2 disabled:opacity-40" :disabled="busy || !index" @click="move(index, -1)">Maju</button>
                <button class="py-3 disabled:opacity-40" :disabled="busy || index === photos.length - 1" @click="move(index, 1)">Mundur</button>
            </div>
        </template>
    </div>
    <form method="POST" action="{{ route($contentRoute.'galleries.order', $invitation) }}" x-ref="order">
        @csrf
        @method('PUT')
        <template x-for="photo in photos" :key="photo.id"><input type="hidden" name="ids[]" :value="photo.id"></template>
        <button x-show="photos.length > 1" class="{{ $primary }}" :disabled="busy">Simpan urutan</button>
    </form>
    <form method="POST" action="{{ route($contentRoute.'galleries.delete', $invitation) }}" @submit="if (!confirm('Hapus ' + selected.length + ' foto terpilih?')) $event.preventDefault()">
        @csrf
        @method('DELETE')
        <template x-for="id in selected" :key="id"><input type="hidden" name="ids[]" :value="id"></template>
        <button x-show="selected.length" class="py-3 text-red-300" :disabled="busy || !selected.length">Hapus terpilih</button>
    </form>
</div>
<script>
function galleryEditor(photos) {
    return {
        photos, selected: [], queue: [], busy: false,
        get pending() { return this.queue.some(row => row.state !== 'Tersimpan') },
        move(index, step) {
            this.photos.splice(index + step, 0, this.photos.splice(index, 1)[0])
            if (!this.dirty.includes(this.$refs.order)) this.dirty.push(this.$refs.order)
        },
        async send(retry = null) {
            if (this.busy) return
            this.busy = true
            const form = this.$refs.upload
            let changed = false
            for (const [index, row] of this.queue.entries()) {
                if (retry === null ? row.state !== 'Menunggu' : retry !== index || !row.failed) continue
                row.failed = false
                row.state = 'Mengunggah'
                const body = new FormData()
                body.set('_token', form.elements._token.value)
                body.set('caption', form.elements.caption.value)
                body.set('file_upload', row.file)
                try {
                    const response = await fetch(form.action, {method: 'POST', body, headers: {Accept: 'application/json'}})
                    const data = await response.json()
                    if (!response.ok || !data.id) throw new Error(data.message)
                    this.photos.push(data)
                    row.state = 'Tersimpan'
                    changed = true
                } catch (error) {
                    row.failed = true
                    row.state = 'Gagal: ' + (error instanceof SyntaxError ? 'Periksa koneksi atau sesi login.' : error.message)
                }
            }
            this.busy = false
            if (!this.queue.some(row => row.failed)) {
                this.dirty = this.dirty.filter(item => item !== form)
                form.elements.file_upload.value = ''
            }
            if (changed) this.$dispatch('refresh-preview')
        },
    }
}
</script>
