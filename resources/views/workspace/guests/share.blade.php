@extends('layouts.workspace')
@section('title', 'Bagikan Undangan')
@section('workspace-content')
    <x-workspace.panel title="Bagikan Undangan" description="Tautan bersifat pribadi. Membuka WhatsApp bukan bukti pesan terkirim.">
        @unless($published)
            <p class="mb-4 text-amber-200">Tamu belum bisa membuka undangan ini. Periksa status publikasi sebelum berbagi.</p>
        @endunless
        @if($guests->isEmpty())
            <p class="mb-4">Tidak ada tamu di halaman ini.</p>
            <x-workspace.button :href="route('workspace.guests.index', $invitation)">Daftar Tamu</x-workspace.button>
        @else
            <form method="post" action="{{ route('workspace.guests.bulk', $invitation) }}" x-data="{ selected: [] }"
                @submit="confirmGuestAction($event)" class="space-y-4">
                @csrf
                <input type="hidden" name="confirmed_count">
                <div class="flex flex-wrap items-center gap-3">
                    <label class="flex min-h-11 items-center gap-2">
                        <input type="checkbox" :checked="selected.length === {{ $guests->count() }}"
                            @change="selected = $el.checked ? @js($guests->pluck('id')->map(fn ($id) => (string) $id)->all()) : []">
                        Pilih semua di halaman ini
                    </label>
                    <span role="status" x-text="selected.length + ' dipilih'"></span>
                </div>
                <fieldset disabled x-bind:disabled="!selected.length" class="flex min-w-0 flex-wrap items-center gap-2 disabled:opacity-60">
                    <legend class="sr-only">Aksi untuk tamu terpilih</legend>
                    <x-workspace.button variant="secondary" name="action" value="copy">Salin tautan terpilih</x-workspace.button>
                    <x-workspace.button variant="secondary" name="action" value="export">Ekspor CSV</x-workspace.button>
                    <select name="category" aria-label="Kategori baru" class="min-h-11 rounded-xl bg-[#120D11] text-white">
                        @foreach($categories as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-workspace.button variant="secondary" name="action" value="category">Ubah kategori</x-workspace.button>
                    <x-workspace.button variant="danger" name="action" value="delete">Hapus</x-workspace.button>
                </fieldset>
                <div role="status" data-bulk-result></div>
                <ul class="divide-y divide-white/10">
                    @foreach($guests as $guest)
                        <li class="grid items-start gap-3 py-4 md:grid-cols-2">
                            <label class="flex min-h-11 min-w-0 items-start gap-3 py-2">
                                <input type="checkbox" name="guests[]" x-model="selected" value="{{ $guest->id }}" class="mt-1">
                                <span class="[overflow-wrap:anywhere]">{{ $guest->name }}
                                    <span class="block text-sm text-white/70">{{ $guest->category_label }} | {{ $guest->phone ?: 'Tanpa nomor' }}</span>
                                </span>
                            </label>
                            @include('workspace.guests.message', compact('guest', 'invitation'))
                        </li>
                    @endforeach
                </ul>
            </form>
            {{ $guests->links() }}
            <script>
                function confirmGuestAction(event) {
                    const form = event.target;
                    form.elements.confirmed_count.value = '';
                    const rows = [...form.querySelectorAll('input[name="guests[]"]:checked')];
                    const action = event.submitter?.value;
                    const impact = {
                        copy: 'Salin tautan pribadi ke papan klip',
                        export: 'Unduh CSV berisi nama, nomor, kategori dan tautan pribadi',
                        category: `Ganti kategori lama menjadi ${form.elements.category.selectedOptions[0].text}`,
                        delete: 'Hapus permanen beserta RSVP dan nonaktifkan tautan pribadi. Ucapan dan riwayat kunjungan tetap ada tanpa relasi tamu',
                    };
                    if (!rows.length || !impact[action] || !confirm(`${rows.length} tamu: ${impact[action]}?`)) {
                        event.preventDefault();
                        return;
                    }
                    if (action === 'copy') {
                        event.preventDefault();
                        const links = rows.map(row => row.closest('li').querySelector('[data-link]').dataset.link);
                        copyInvitation(links.join('\n'), form.querySelector('[data-bulk-result]'));
                        return;
                    }
                    form.elements.confirmed_count.value = rows.length;
                }
            </script>
        @endif
    </x-workspace.panel>
@endsection
