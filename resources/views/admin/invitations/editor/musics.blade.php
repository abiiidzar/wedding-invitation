@foreach($invitation->musics as $music)
    <article class="space-y-3 pb-5 mb-4 border-b border-white/15" x-data="{ volume: {{ (int) ($music->pivot->volume ?? 100) }}, start: {{ (int) $music->pivot->start_seconds }}, duration: null }">
        <h3>{{ $music->title }}</h3>
        @if($loop->first)
            <p class="text-[#D4AF37]">Diputar di undangan</p>
        @else
            <form method="POST" action="{{ route($contentRoute.'musics.activate', [$invitation, $music]) }}">
                @csrf
                @method('PUT')
                <button class="py-3 text-[#D4AF37]">Jadikan aktif</button>
            </form>
        @endif
        <audio controls preload="metadata" class="w-full h-10" aria-label="Pratinjau {{ $music->title }}"
               src="{{ str_starts_with($music->file_path, 'http') ? $music->file_url : route($contentRoute.'musics.preview', [$invitation, $music]) }}"
               x-ref="preview" x-effect="$el.volume = volume / 100" x-init="if ($el.readyState >= 1) duration = $el.duration"
               @loadedmetadata="duration = $el.duration"></audio>
        <form method="POST" action="{{ route($contentRoute.'musics.update', [$invitation, $music]) }}" class="grid sm:grid-cols-2 gap-3">
            @csrf
            @method('PUT')
            <label>Volume <span x-text="volume + '%'"></span>
                <input type="range" name="volume" min="0" max="100" x-model.number="volume" class="block h-11 w-full accent-[#D4AF37]">
            </label>
            <label>Mulai dari (detik)
                <input type="number" name="start_seconds" required min="0" step="1" x-model.number="start" class="{{ $field }}"
                       :max="Number.isFinite(duration) ? Math.max(0, Math.ceil(duration) - 1) : null"
                       x-effect="if (duration && Number.isInteger(start) && start >= 0 && start < duration) $refs.preview.currentTime = start">
            </label>
            <p x-show="duration && start >= duration" class="text-red-300">Detik mulai harus lebih kecil dari durasi lagu.</p>
            <button class="sm:col-span-2 {{ $primary }}">Simpan pengaturan musik</button>
        </form>
        <form method="POST" action="{{ route($contentRoute.'musics.destroy', [$invitation, $music]) }}" onsubmit="return confirm('Hapus musik ini?')">
            @csrf
            @method('DELETE')
            <button class="py-3 text-red-300">Hapus musik</button>
        </form>
    </article>
@endforeach
<form method="POST" action="{{ route($contentRoute.'musics.store', $invitation) }}" enctype="multipart/form-data" class="grid gap-4">
    @csrf
    <label>Judul lagu (opsional)<input class="{{ $field }}" name="title" value="{{ $value('title') }}"></label>
    <label>Berkas musik (maks. 20 MB)<input type="file" name="file_upload" accept="audio/*" class="{{ $field }}"></label>
    <label>Atau tautan musik<input type="url" name="file_url" value="{{ $value('file_url') }}" class="{{ $field }}"></label>
    <button class="{{ $primary }}">Tambah Musik</button>
</form>
