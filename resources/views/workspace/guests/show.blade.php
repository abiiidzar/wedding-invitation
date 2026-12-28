@extends('layouts.workspace')
@section('title', 'Detail Tamu')
@section('workspace-content')
    <div class="space-y-4 break-words">
        <x-workspace.button variant="secondary" :href="route('workspace.guests.index', ['invitation' => $invitation] + $filters)">Kembali ke daftar</x-workspace.button>
        <x-workspace.panel :title="$guest->name" :description="$guest->category_label">
            <dl class="grid gap-4 text-sm text-white/85 sm:grid-cols-2">
                <div><dt>WhatsApp</dt><dd>{{ $guest->phone ?: 'Belum diisi' }}</dd></div>
                <div><dt>Status tautan</dt><dd>{{ $guest->status_label }} ({{ $guest->total_views }} kali dilihat)</dd></div>
                <div><dt>RSVP</dt><dd>{{ ['hadir' => 'Hadir', 'tidak_hadir' => 'Tidak hadir', 'maybe' => 'Belum pasti'][$guest->rsvp?->attendance] ?? 'Belum merespons' }}</dd></div>
                <div><dt>Alamat</dt><dd class="whitespace-pre-line">{{ $guest->address ?: 'Belum diisi' }}</dd></div>
            </dl>
            <p class="my-4 break-all text-sm text-[#F3D878]">{{ $guest->link }}</p>
            @include('workspace.guests.message')
        </x-workspace.panel>
    </div>
@endsection
