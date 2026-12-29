@php $current = $invitation->colorVariant(); @endphp
<form method="POST" action="{{ route('workspace.color', $invitation) }}" class="space-y-5">
    @csrf
    @method('PUT')
    <fieldset class="space-y-2">
        <legend class="mb-3">{{ $invitation->theme->name }}</legend>
        @foreach($invitation->colorOptions() as $key => [$label, $surface, $accent])
            <label class="flex items-center gap-3 rounded-xl border p-3 cursor-pointer" :style="variant === '{{ $key }}' ? 'border-color:var(--bronze);background:var(--linen)' : ''">
                <input type="radio" name="variant" value="{{ $key }}" @checked($key === $current) @change="changeColor($el.value)">
                <span aria-hidden="true" class="flex h-8 w-12 shrink-0 overflow-hidden rounded-lg border" style="background:{{ $surface }}">
                    <span class="ml-auto w-1/3" style="background:{{ $accent }}"></span>
                </span>
                <span>{{ $label }} @if($loop->first)<small class="block text-white/70">Bawaan</small>@endif</span>
            </label>
        @endforeach
    </fieldset>
    <p class="text-white/70">Pilihan langsung terlihat di pratinjau pribadi. Menyimpan warna baru mengembalikan undangan ke draf.@if($invitation->service_type === 'full_service') Pelanggan perlu menyetujui ulang.@endif</p>
    <div class="flex flex-wrap gap-3">
        <x-workspace.button type="button" variant="secondary" @click="visible = true; $refs.sizes.showModal()">Lihat pratinjau</x-workspace.button>
        <x-workspace.button x-bind:disabled="variant === '{{ $current }}'">Simpan warna</x-workspace.button>
    </div>
</form>
