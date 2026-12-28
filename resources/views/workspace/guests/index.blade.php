@extends('layouts.workspace')
@section('title', 'Daftar Tamu')
@section('workspace-content')
    @php
        $params = ['invitation' => $invitation] + $filters;
        $remaining = max(0, $invitation->max_guests - $invitation->guests_count);
        $categories = ['teman' => 'Teman', 'keluarga' => 'Keluarga', 'rekan_kerja' => 'Rekan kerja', 'vip' => 'VIP', 'lainnya' => 'Lainnya'];
        $attendance = ['pending' => 'Belum merespons', 'hadir' => 'Hadir', 'tidak_hadir' => 'Tidak hadir', 'maybe' => 'Belum pasti'];
        $statuses = ['unopened' => 'Belum dibuka', 'opened' => 'Sudah dibuka', 'rsvped' => 'Sudah RSVP', 'checked_in' => 'Check-in'];
        $control = 'block mt-2 min-h-11 w-full rounded-xl border border-[#D4AF37]/25 bg-[#080508] px-3 py-2 text-sm text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D4AF37]';
    @endphp
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="font-playfair text-2xl text-white">Daftar Tamu</h2>
            <p class="text-sm text-white/75">{{ $invitation->guests_count }} tamu. {{ $remaining ? 'Sisa kuota: '.$remaining : 'Kuota tamu sudah penuh.' }}</p>
        </div>
        @if($remaining)
            <div class="flex flex-wrap gap-2">
                <x-workspace.button :href="route('workspace.guests.create', $params).'#guest-form'">Tambah tamu</x-workspace.button>
                <x-workspace.button variant="secondary" :href="route('workspace.guests.import', $invitation)">Impor daftar</x-workspace.button>
            </div>
        @endif
    </div>
    @if($editing || ($remaining && request()->routeIs('workspace.guests.create')))
        @include('workspace.guests.form')
    @endif
    <x-workspace.panel>
        <form method="get" action="{{ route('workspace.guests.index', $invitation) }}" class="grid items-end gap-4 text-sm text-white/90 sm:grid-cols-2 xl:grid-cols-4">
            <label>Nama atau WhatsApp<input type="search" name="search" maxlength="100" value="{{ $filters['search'] ?? '' }}" class="{{ $control }}"></label>
            @foreach(['category' => ['Kategori', $categories], 'attendance' => ['RSVP', $attendance], 'status' => ['Status tautan', $statuses]] as $key => [$label, $options])
                <label>{{ $label }}
                    <select name="{{ $key }}" class="{{ $control }}">
                        <option value="">Semua</option>
                        @foreach($options as $value => $text)
                            <option value="{{ $value }}" @selected(($filters[$key] ?? null) === $value)>{{ $text }}</option>
                        @endforeach
                    </select>
                </label>
            @endforeach
            <div class="flex flex-wrap gap-2 sm:col-span-2">
                <x-workspace.button>Terapkan</x-workspace.button>
                @if($filters)<x-workspace.button variant="secondary" :href="route('workspace.guests.index', $invitation)">Reset</x-workspace.button>@endif
            </div>
        </form>
    </x-workspace.panel>
    @if($guests->isEmpty())
        <x-workspace.empty-state title="Tamu belum ditemukan" description="Periksa filter atau kembali ke halaman pertama." />
    @else
        <div class="divide-y divide-white/15 glass-card rounded-2xl px-4">
            @foreach($guests as $guest)
                @php($row = ['guest' => $guest] + $params)
                <article class="grid min-w-0 items-start gap-4 py-5 xl:grid-cols-[minmax(0,1fr)_minmax(0,1.5fr)]">
                    <div class="min-w-0 break-words">
                        <h3 class="font-medium text-white">{{ $guest->name }}</h3>
                        <p class="mt-1 text-sm text-white/75">{{ $guest->category_label }} · {{ $guest->phone ?: 'Tanpa nomor' }}</p>
                        <p class="my-2 text-sm text-white/85">RSVP: {{ $attendance[$guest->rsvp?->attendance ?? 'pending'] }}</p>
                        <x-workspace.status :label="$guest->status_label" />
                    </div>
                    <div class="min-w-0 space-y-3">
                        <div class="flex flex-wrap gap-2">
                            <x-workspace.button variant="secondary" :href="route('workspace.guests.show', $row)">Detail</x-workspace.button>
                            <x-workspace.button variant="secondary" :href="route('workspace.guests.edit', $row).'#guest-form'">Edit</x-workspace.button>
                            <form method="post" action="{{ route('workspace.guests.destroy', $row) }}" onsubmit="return confirm('Hapus 1 tamu beserta RSVP dan nonaktifkan tautannya? Ucapan dan log tetap tersimpan tanpa relasi tamu.')">
                                @csrf @method('DELETE')
                                <x-workspace.button variant="danger">Hapus</x-workspace.button>
                            </form>
                        </div>
                        @include('workspace.guests.message')
                    </div>
                </article>
            @endforeach
        </div>
    @endif
    {{ $guests->links() }}
@endsection
