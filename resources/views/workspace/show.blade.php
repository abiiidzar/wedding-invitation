@extends('layouts.workspace')

@section('title', 'Ruang Kerja Undangan')

@section('workspace-content')
    @php
        $canEdit = $invitation->canEditContent(auth()->user());
        $full = $invitation->service_type === 'full_service';
        $canReview = $full && auth()->user()->isCustomer() && !$restriction && !$invitation->published_at;
    @endphp

    <div class="grid gap-6 xl:grid-cols-[minmax(0,1.5fr)_minmax(18rem,0.8fr)]">
        <div class="min-w-0 space-y-6 [overflow-wrap:anywhere]">
            <x-workspace.panel title="Ringkasan pesanan" description="Status dan ketentuan undangan yang sedang dipilih.">
                <dl class="grid gap-x-6 gap-y-5 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-white/60">Layanan</dt>
                        <dd class="mt-1 text-sm text-white">{{ $invitation->service_type === 'self_service' ? 'Buat Sendiri' : ($invitation->service_type === 'full_service' ? 'Terima Beres' : 'Belum dipetakan') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-white/60">Template terkunci</dt>
                        <dd class="mt-1 flex items-center gap-3 text-sm text-white">
                            @if($cover)
                                <img src="{{ asset($cover) }}" width="64" height="80" class="rounded-lg" alt="Sampul {{ $invitation->theme->name }}">
                            @endif
                            {{ $invitation->theme?->name ?? 'Template tidak tersedia' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-white/60">Pembayaran</dt>
                        <dd class="mt-2"><x-workspace.status :label="$invitation->is_paid ? 'Lunas' : 'Menunggu konfirmasi admin'" :tone="$invitation->is_paid ? 'success' : 'warning'" /></dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-white/60">Publikasi</dt>
                        <dd class="mt-2"><x-workspace.status :label="$publication" :tone="$invitation->published_at ? 'success' : 'warning'" /></dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-white/60">Masa aktif</dt>
                        <dd class="mt-1 text-sm text-white">{{ $invitation->expired_at ? $invitation->expired_at->format('d/m/Y H:i') : 'Tanpa batas waktu yang ditetapkan' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-white/60">Tamu terdaftar</dt>
                        <dd class="mt-1 text-sm tabular-nums text-white">{{ $invitation->guests_count }} / {{ $invitation->max_guests }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-white/60">Status pesanan</dt>
                        <dd class="mt-1 text-sm text-white">{{ $invitation->is_active ? 'Aktif' : 'Nonaktif' }}</dd>
                    </div>
                </dl>
                @if($restriction)
                    <p class="mt-4 text-sm text-amber-100">{{ $restriction }}</p>
                @elseif($invitation->guests_count == $invitation->max_guests)
                    <p class="mt-4 text-sm text-amber-100">Kuota penuh. Tamu baru tidak dapat ditambahkan.</p>
                @endif
            </x-workspace.panel>

            <x-workspace.panel title="Lanjutkan pekerjaan" description="Semua tindakan berlaku hanya untuk undangan ini.">
                <div class="flex flex-wrap gap-3">
                    @if($canEdit && $cover)
                        <x-workspace.button :href="route('workspace.editor', $invitation)">Edit Undangan</x-workspace.button>
                    @elseif($canReview && !$approved)
                        <p class="max-w-prose text-sm leading-6 text-white/70">Tinjau pratinjau pribadi sebelum meminta revisi atau menyetujui penerbitan oleh admin.</p>
                    @elseif(!$full && $invitation->service_type && auth()->user()->isAdmin())
                        <p class="text-sm text-white/70">Pelanggan mengedit dan menerbitkan undangan ini sendiri.</p>
                    @endif
                    <x-workspace.button :href="route('invitations.preview', $invitation)" variant="secondary">Pratinjau pribadi</x-workspace.button>
                    @if($canEdit && !$restriction && !$invitation->published_at && (!$full || $approved))
                        <form method="POST" action="{{ route('invitations.publish', $invitation) }}">
                            @csrf
                            <x-workspace.button type="submit">Terbitkan undangan</x-workspace.button>
                        </form>
                    @elseif($canReview && !$approved)
                        <form method="POST" action="{{ route('invitations.approve', $invitation) }}">
                            @csrf
                            <input type="hidden" name="revision" value="{{ $invitation->revision() }}">
                            <x-workspace.button type="submit">Setujui untuk diterbitkan admin</x-workspace.button>
                        </form>
                    @endif
                </div>
            </x-workspace.panel>

            @if($full && ($serviceNotes->isNotEmpty() || (!$restriction && !$invitation->published_at)))
                <x-workspace.panel title="Bahan dan keputusan pelanggan" description="Catatan dapat dibaca oleh pelanggan dan pengelola undangan ini.">
                    @if(!$restriction && !$invitation->published_at)
                        @php $assisted = auth()->user()->role === 'admin' && $invitation->managed_by === auth()->id(); @endphp
                        <form method="POST" action="{{ route('workspace.service-notes', $invitation) }}" class="space-y-3" x-data="{ kind: 'materials' }">
                            @csrf
                            <input type="hidden" name="revision" value="{{ $invitation->revision() }}">
                            @if($assisted)
                                <label class="block text-sm">Jenis catatan
                                    <select name="kind" x-model="kind" class="mt-1 w-full px-3">
                                        <option value="materials">Bahan undangan</option>
                                        <option value="revision">Permintaan revisi dari pelanggan</option>
                                        <option value="approval">Persetujuan pelanggan untuk terbit</option>
                                    </select>
                                </label>
                            @else
                                <input type="hidden" name="kind" value="materials">
                            @endif
                            <label class="block text-sm" for="service-note" x-text="kind === 'materials' ? 'Rincian bahan yang diserahkan' : 'Salin keputusan pelanggan, kanal dan tanggal konfirmasi'">Rincian bahan yang diserahkan</label>
                            <textarea id="service-note" name="note" rows="4" required maxlength="2000" class="w-full p-3"></textarea>
                            <p class="text-sm text-white/70" x-show="kind === 'materials'">Kirim berkas melalui percakapan pemesanan. Bahan baru membatalkan persetujuan sebelumnya.</p>
                            @if($assisted)
                                <label class="flex items-center gap-3 text-sm" x-show="kind !== 'materials'" style="display:none">
                                    <input type="checkbox" name="confirmed" value="1" :required="kind !== 'materials'" :disabled="kind === 'materials'">
                                    Pelanggan sudah meninjau versi ini dan menyampaikan keputusan tersebut di luar aplikasi.
                                </label>
                            @endif
                            <x-workspace.button variant="secondary">Simpan catatan</x-workspace.button>
                        </form>
                    @endif
                    @if($serviceNotes->isNotEmpty())
                        <h3 class="mt-5 font-medium">Catatan terbaru (maksimal 10)</h3>
                        @foreach($serviceNotes as $entry)
                            <div class="mt-3 border-t pt-3 text-sm">
                                <p class="text-white/70">{{ ['materials' => 'Bahan', 'revision' => 'Revisi', 'approval' => 'Persetujuan'][$entry['kind']] }} · {{ $entry['role'] === 'customer' ? 'Pelanggan' : 'Admin' }} · {{ $entry['date'] }}</p>
                                <p class="whitespace-pre-wrap">{{ $entry['text'] }}</p>
                            </div>
                        @endforeach
                    @endif
                </x-workspace.panel>
            @endif

            @if($canReview || $note !== null)
                <x-workspace.panel title="Permintaan revisi">
                    @if($note !== null)
                        <p class="text-sm text-white/65">Catatan terakhir pelanggan</p>
                        <p class="mt-2 whitespace-pre-wrap text-sm text-white">{{ $note }}</p>
                    @endif
                    @if($canReview)
                        <form method="POST" action="{{ route('workspace.revision', $invitation) }}" class="mt-3 space-y-3">
                            @csrf
                            <input type="hidden" name="revision" value="{{ $invitation->revision() }}">
                            <label for="note" class="block text-sm text-white">Apa yang perlu diubah admin?</label>
                            <input type="hidden" name="review_order" value="{{ $invitation->id }}">
                            <textarea id="note" name="note" required maxlength="2000" rows="4" class="w-full rounded-xl border-white/25 bg-black/20 text-white focus:border-[#D4AF37] focus:ring-[#D4AF37]">{{ old('review_order') === (string) $invitation->id && is_string(old('note')) ? old('note') : '' }}</textarea>
                            <p class="text-sm text-white/70">Permintaan baru menggantikan catatan terakhir dan membatalkan persetujuan sebelumnya.</p>
                            <x-workspace.button variant="secondary">Minta revisi</x-workspace.button>
                        </form>
                    @endif
                </x-workspace.panel>
            @endif
        </div>

        <aside class="space-y-3">
            @if($invitation->service_type === 'self_service')
                <x-workspace.panel title="Kelengkapan data utama">
                    <p class="text-sm text-white">{{ count(array_filter($progress)) }} dari {{ count($progress) }} bagian terisi</p>
                    <ul class="mt-3 space-y-2 text-sm text-white/75">
                        @foreach($progress as $label => $filled)
                            <li>{{ $label }}: {{ $filled ? 'Terisi' : 'Belum lengkap' }}</li>
                        @endforeach
                    </ul>
                </x-workspace.panel>
            @endif
            <h2 class="font-playfair text-xl text-white">Aktivitas undangan</h2>
            <dl class="divide-y divide-[#D4AF37]/10 rounded-2xl border border-[#D4AF37]/15 bg-[#120D11] px-5">
                <div class="flex items-center justify-between gap-3 py-4 text-sm"><dt class="text-white/65">Tamu</dt><dd class="tabular-nums text-white">{{ $invitation->guests_count }}</dd></div>
                <div class="flex items-center justify-between gap-3 py-4 text-sm"><dt class="text-white/65">Konfirmasi RSVP</dt><dd class="tabular-nums text-white">{{ $invitation->rsvps_count }}</dd></div>
                <div class="flex items-center justify-between gap-3 py-4 text-sm"><dt class="text-white/65">Ucapan</dt><dd class="tabular-nums text-white">{{ $invitation->wishes_count }}</dd></div>
            </dl>
            @if(auth()->user()->isCustomer())
                @if($contact)
                    <x-workspace.button :href="$contact" variant="secondary" rel="noreferrer">Hubungi admin lewat WhatsApp</x-workspace.button>
                @else
                    <p class="text-sm leading-6 text-white/75">Hubungi admin melalui percakapan saat pemesanan. Nomor WhatsApp resmi belum tersedia.</p>
                @endif
            @endif
        </aside>
    </div>
@endsection
