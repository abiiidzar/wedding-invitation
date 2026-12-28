@extends('layouts.admin')
@section('title', 'Detail Tamu')
@section('content')
    <div class="mx-auto max-w-4xl space-y-5">
        <div class="flex flex-wrap gap-2">
            <x-workspace.button variant="secondary" :href="route('admin.guests.index')">Semua tamu</x-workspace.button>
            <x-workspace.button :href="route('workspace.guests.index', $guest->invitation)">Tamu undangan ini</x-workspace.button>
        </div>
        <x-workspace.panel :title="$guest->name" :description="$guest->category_label.' · '.$guest->invitation->title">
            <x-slot:actions><x-workspace.status :label="$guest->status_label" /></x-slot:actions>
            <dl class="mb-5 grid gap-4 sm:grid-cols-2 [&_dt]:text-sm [&_dt]:text-white/75">
                <div><dt>WhatsApp</dt><dd>{{ $guest->phone ?: 'Belum diisi' }}</dd></div>
                <div><dt>Total dilihat</dt><dd>{{ $guest->total_views }} kali</dd></div>
                <div><dt>Alamat</dt><dd>{{ $guest->address ?: 'Belum diisi' }}</dd></div>
                @if($guest->qr_code)<img src="{{ asset('storage/'.$guest->qr_code) }}" alt="Kode QR tamu" class="h-32 w-32 rounded-xl bg-white p-2">@endif
            </dl>
            <p class="mb-4 break-all text-sm text-[#F3D878]">{{ $guest->link }}</p>
            @include('workspace.guests.message', ['invitation' => $guest->invitation])
        </x-workspace.panel>
    </div>
@endsection
