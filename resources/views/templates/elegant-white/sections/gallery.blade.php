<section id="gallery" class="letter-part letter-album" aria-labelledby="gallery-title" x-data="{ selected: null }">
    <h2 id="gallery-title">Album kami</h2>
    <div class="letter-prints">
        @foreach ($photos as $photo)
            <figure>
                <button type="button" aria-haspopup="dialog" aria-label="Perbesar foto {{ $loop->iteration }}"
                        @click="selected = $el.querySelector('img'); $refs.viewer.showModal()">
                    <img src="{{ $photo->file_url }}" alt="{{ $photo->alt_text ?: $photo->caption }}" loading="lazy" decoding="async"
                         x-init="if ($el.complete && !$el.naturalWidth) $el.closest('figure').remove()"
                         x-on:error="$el.closest('figure').remove()">
                </button>
                @if (filled($photo->caption))
                    <figcaption>{{ $photo->caption }}</figcaption>
                @endif
            </figure>
        @endforeach
    </div>
    <dialog x-ref="viewer" aria-label="Foto diperbesar" @click.self="$el.close()" @close="selected = null">
        <button type="button" class="letter-link" @click="$refs.viewer.close()">Tutup foto</button>
        <template x-if="selected">
            <img :src="selected.src" :alt="selected.alt" x-on:error="$refs.viewer.close()">
        </template>
    </dialog>
</section>
