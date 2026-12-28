@extends('layouts.workspace')
@section('title', 'RSVP dan Ucapan')
@section('workspace-content')
    <x-workspace.panel title="Statistik undangan">
        <dl class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
            @foreach(['Tamu' => $invitation->guests_count, 'Kunjungan' => $invitation->visitor_logs_count, 'RSVP' => $rsvps->total(), 'Jawaban hadir' => $invitation->attending_count, 'Orang hadir' => $people, 'Ucapan' => $wishes->total()] as $label => $count)
                <div><dt class="text-sm text-white/70">{{ $label }}</dt><dd class="text-xl tabular-nums">{{ $count }}</dd></div>
            @endforeach
        </dl>
    </x-workspace.panel>
    <div class="grid items-start gap-6 lg:grid-cols-2">
        <x-workspace.panel title="RSVP" class="min-w-0">
            <ul class="divide-y divide-white/10 [overflow-wrap:anywhere]">
                @forelse($rsvps as $reply)
                    <li class="py-3">
                        <h3>{{ $reply->guest?->name ?? 'Tamu' }}</h3>
                        <p class="text-sm text-[#F3D878]">{{ match ($reply->attendance) {
                            'hadir' => 'Hadir: '.$reply->guest_count.' orang', 'tidak_hadir' => 'Tidak hadir', default => 'Belum pasti',
                        } }}</p>
                        @if($reply->message)<p class="whitespace-pre-line text-white/80">{{ $reply->message }}</p>@endif
                    </li>
                @empty
                    <li>Belum ada jawaban RSVP.</li>
                @endforelse
            </ul>
            {{ $rsvps->links() }}
        </x-workspace.panel>
        <x-workspace.panel title="Ucapan" class="min-w-0">
            <ul class="divide-y divide-white/10 [overflow-wrap:anywhere]">
                @forelse($wishes as $wish)
                    <li class="py-3">
                        <h3>{{ $wish->guest_name }}</h3>
                        @if($wish->is_hidden || !$wish->is_approved)<p class="text-sm text-white/70">Tidak ditampilkan ke publik</p>@endif
                        <p class="whitespace-pre-line text-white/80">{{ $wish->emoji }} {{ $wish->message }}</p>
                    </li>
                @empty
                    <li>Belum ada ucapan.</li>
                @endforelse
            </ul>
            {{ $wishes->links() }}
        </x-workspace.panel>
    </div>
@endsection
