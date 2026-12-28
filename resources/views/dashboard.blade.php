@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="space-y-6">

        @isset($stats['workspace_invitations'])
        <section aria-labelledby="workspace-list-heading" class="space-y-5">
            <div>
                <h1 id="workspace-list-heading" class="font-playfair text-2xl text-white">Undangan Anda</h1>
                <p class="mt-1 text-sm text-white/65">Pilih undangan untuk melihat ringkasan dan melanjutkan pekerjaan.</p>
            </div>

            @if($stats['workspace_invitations']->total() > 1 || request()->filled('q'))
                <form method="get" action="{{ route('dashboard') }}" class="flex flex-wrap items-end gap-2">
                    <label class="w-full text-sm text-white/85 sm:w-80">Cari judul atau nama mempelai
                        <input type="search" name="q" maxlength="100" value="{{ request('q') }}" class="mt-1 block min-h-11 w-full rounded-xl border-white/30 bg-[#120D11] text-white focus:border-[#D4AF37]">
                    </label>
                    <x-workspace.button>Cari</x-workspace.button>
                    @if(request()->filled('q'))<x-workspace.button variant="secondary" :href="route('dashboard')">Reset</x-workspace.button>@endif
                </form>
            @endif
            @if($stats['workspace_invitations']->isEmpty() && request()->filled('q'))
                <x-workspace.empty-state title="Undangan tidak ditemukan" description="Coba nama lain atau reset pencarian." />
            @elseif($stats['workspace_invitations']->isEmpty())
                <x-workspace.empty-state title="Belum ada undangan" description="Undangan yang sudah diberikan kepada akun ini akan tampil di sini." />
            @else
                <div class="grid gap-4 md:grid-cols-2 2xl:grid-cols-3">
                    @foreach($stats['workspace_invitations'] as $invitation)
                        @php
                            $summary = $summaries[$invitation->id];
                            $couple = $invitation->couple;
                        @endphp
                        <article class="flex min-w-0 flex-col rounded-2xl border border-[#D4AF37]/15 bg-[#120D11] p-5">
                            <div class="flex-1 [overflow-wrap:anywhere]">
                                <div class="flex items-center gap-4">
                                    @if($summary['cover'])
                                        <img src="{{ asset($summary['cover']) }}" alt="Sampul {{ $invitation->theme->name }}" loading="lazy" width="80" height="100" class="shrink-0 rounded-lg">
                                    @endif
                                    <div class="min-w-0">
                                        <h2 class="font-playfair text-xl text-white">{{ $couple?->groom_name && $couple->bride_name ? $couple->groom_name.' & '.$couple->bride_name : $invitation->title }}</h2>
                                        @if($couple?->groom_name && $couple->bride_name)
                                            <p class="mt-1 text-sm text-white/65">{{ $invitation->title }}</p>
                                        @endif
                                    </div>
                                </div>
                                <dl class="mt-4 grid gap-3 text-sm">
                                    <div class="flex flex-wrap items-center justify-between gap-2"><dt class="text-white/60">Layanan</dt><dd class="text-white">{{ $invitation->service_type === 'self_service' ? 'Buat Sendiri' : ($invitation->service_type === 'full_service' ? 'Terima Beres' : 'Belum dipetakan') }}</dd></div>
                                    <div class="flex flex-wrap items-center justify-between gap-2"><dt class="text-white/60">Template</dt><dd class="text-right text-white">{{ $invitation->theme?->name ?? 'Tidak tersedia' }}</dd></div>
                                    <div class="flex flex-wrap items-center justify-between gap-2"><dt class="text-white/60">Tamu</dt><dd class="tabular-nums text-white">{{ $invitation->guests_count }} / {{ $invitation->max_guests }}</dd></div>
                                    <div class="flex flex-wrap items-center justify-between gap-2"><dt class="text-white/60">Publikasi</dt><dd><x-workspace.status :label="$summary['publication']" :tone="$invitation->published_at ? 'success' : 'warning'" /></dd></div>
                                    <div class="flex flex-wrap items-center justify-between gap-2"><dt class="text-white/60">Pembayaran</dt><dd><x-workspace.status :label="$invitation->is_paid ? 'Lunas' : 'Menunggu konfirmasi'" :tone="$invitation->is_paid ? 'success' : 'warning'" /></dd></div>
                                    <div class="flex flex-wrap items-center justify-between gap-2"><dt class="text-white/60">Pesanan</dt><dd><x-workspace.status :label="$invitation->is_active ? 'Aktif' : 'Nonaktif'" :tone="$invitation->is_active ? 'success' : 'danger'" /></dd></div>
                                    <div class="flex flex-wrap items-center justify-between gap-2"><dt class="text-white/60">Masa aktif</dt><dd class="text-right text-white">{{ $invitation->expired_at ? $invitation->expired_at->format('d/m/Y H:i') : 'Tanpa batas waktu' }}</dd></div>
                                </dl>
                                @if($summary['restriction'])
                                    <p class="mt-3 text-sm text-amber-100">{{ $summary['restriction'] }}</p>
                                @elseif($invitation->guests_count == $invitation->max_guests)
                                    <p class="mt-3 text-sm text-amber-100">Kuota penuh. Tamu baru tidak dapat ditambahkan.</p>
                                @endif
                            </div>
                            <div class="mt-5 grid gap-2">
                                <x-workspace.button :href="route('workspace.show', $invitation)" aria-label="Buka ruang kerja: {{ $invitation->title }}" class="w-full">Buka ruang kerja</x-workspace.button>
                                <a href="{{ route('invitations.preview', $invitation) }}" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-[#D4AF37]/25 px-4 py-2 text-sm font-medium text-[#F3D878] hover:bg-[#D4AF37]/10 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D4AF37]">Pratinjau pribadi</a>
                                @if(auth()->user()->isCustomer() && !$summary['restriction'] && !$invitation->published_at && !$summary['approved'])
                                    @if($invitation->service_type === 'self_service')
                                        <form method="POST" action="{{ route('invitations.publish', $invitation) }}">
                                            @csrf
                                            <x-workspace.button variant="secondary" class="w-full">Terbitkan undangan</x-workspace.button>
                                        </form>
                                    @elseif($invitation->service_type === 'full_service')
                                        <form method="POST" action="{{ route('invitations.approve', $invitation) }}">
                                            @csrf
                                            <input type="hidden" name="revision" value="{{ $invitation->revision() }}">
                                            <x-workspace.button variant="secondary" class="w-full">Setujui untuk diterbitkan admin</x-workspace.button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
                @if($stats['workspace_invitations']->hasPages())
                    <div>{{ $stats['workspace_invitations']->links() }}</div>
                @endif
            @endif
        </section>
        @endisset

        @unless(auth()->user()->isCustomer())
        <!-- Stat Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Undangan -->
            <div class="glass-card rounded-2xl p-6 hover:border-[#D4AF37]/30 transition-colors">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center" style="background: linear-gradient(135deg, #D4AF37, #A8881A);">
                        <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <span class="text-[10px] font-medium text-green-400 bg-green-400/10 px-2 py-1 rounded-full">Active</span>
                </div>
                <p class="text-white/40 text-xs uppercase tracking-wider mb-1">Total Undangan</p>
                <h3 class="font-playfair text-3xl font-bold gold-text">{{ $stats['total_invitations'] }}</h3>
            </div>

            <!-- Total Tamu -->
            <div class="glass-card rounded-2xl p-6 hover:border-[#D4AF37]/30 transition-colors">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center" style="background: linear-gradient(135deg, #D4AF37, #A8881A);">
                        <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                </div>
                <p class="text-white/40 text-xs uppercase tracking-wider mb-1">Total Tamu</p>
                <h3 class="font-playfair text-3xl font-bold gold-text">{{ $stats['total_guests'] }}</h3>
            </div>

            <!-- RSVP Hadir -->
            <div class="glass-card rounded-2xl p-6 hover:border-[#D4AF37]/30 transition-colors">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center" style="background: linear-gradient(135deg, #D4AF37, #A8881A);">
                        <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
                <p class="text-white/40 text-xs uppercase tracking-wider mb-1">Konfirmasi Kehadiran</p>
                <h3 class="font-playfair text-3xl font-bold gold-text">{{ $stats['total_rsvp'] }}</h3>
            </div>

            <!-- Ucapan -->
            <div class="glass-card rounded-2xl p-6 hover:border-[#D4AF37]/30 transition-colors">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center" style="background: linear-gradient(135deg, #D4AF37, #A8881A);">
                        <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                    </div>
                </div>
                <p class="text-white/40 text-xs uppercase tracking-wider mb-1">Total Ucapan</p>
                <h3 class="font-playfair text-3xl font-bold gold-text">{{ $stats['total_wishes'] }}</h3>
            </div>
        </div>
        @endunless

        <!-- Recent Data -->
        @unless(auth()->user()->isCustomer())
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Recent Invitations -->
            <div class="lg:col-span-2 glass-card rounded-2xl p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="font-playfair text-xl text-white">Undangan Terbaru</h3>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.invitations.index') }}" class="text-xs text-[#D4AF37]/70 hover:text-[#D4AF37]">Lihat Semua</a>
                    @endif
                </div>
                <div class="space-y-4">
                    @forelse($stats['recent_invitations'] as $invitation)
                    <div class="flex flex-wrap items-center justify-between gap-2 p-3 rounded-xl hover:bg-white/5 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-[#D4AF37]/10 flex items-center justify-center text-[#D4AF37]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm text-white font-medium">{{ $invitation->title }}</p>
                                <p class="text-xs text-white/30">{{ $invitation->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <span class="text-xs px-3 py-1 rounded-full {{ $invitation->is_active ? 'bg-green-500/10 text-green-400' : 'bg-red-500/10 text-red-400' }}">
                            {{ $invitation->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                    @empty
                    <p class="text-center text-white/30 py-8 text-sm">Belum ada undangan dibuat.</p>
                    @endforelse
                </div>
            </div>

            <!-- Guest Status Chart -->
            <div class="glass-card rounded-2xl p-6">
                <h3 class="font-playfair text-xl text-white mb-6">Status Tamu</h3>
                <div class="space-y-4">
                    @php
                        $statuses = ['unopened' => 'Belum Buka', 'opened' => 'Sudah Buka', 'rsvped' => 'Sudah RSVP', 'checked_in' => 'Check-in'];
                        $colors = ['unopened' => 'bg-gray-500', 'opened' => 'bg-blue-500', 'rsvped' => 'bg-green-500', 'checked_in' => 'bg-purple-500'];
                        $totalGuests = $stats['total_guests'] > 0 ? $stats['total_guests'] : 1;
                    @endphp

                    @foreach($statuses as $key => $label)
                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-white/60">{{ $label }}</span>
                            <span class="text-white font-medium">{{ $stats['guests_by_status'][$key] ?? 0 }}</span>
                        </div>
                        <div class="w-full h-2 bg-white/5 rounded-full overflow-hidden">
                            <div class="h-full rounded-full {{ $colors[$key] }}" style="width: {{ (($stats['guests_by_status'][$key] ?? 0) / $totalGuests) * 100 }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endunless
    </div>
@endsection
