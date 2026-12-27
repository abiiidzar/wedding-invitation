@extends('layouts.admin')
@section('title', 'Edit Undangan')


@section('content')

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6" x-data="{ tab: '{{ session('musicTab') || $errors->hasAny(['volume', 'start_seconds']) ? 'music' : 'settings' }}' }">

    <!-- KIRI: Form Editor (2 Kolom lebar) -->
    <div class="xl:col-span-2 space-y-6">

        <!-- Header -->
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div>
                <h2 class="font-playfair text-2xl text-white">{{ $invitation->title }}</h2>
                <p class="text-white/40 text-sm mt-1">Slug: {{ $invitation->slug }}</p>
            </div>
            @php $previewUrl = route('invitations.preview', $invitation); @endphp
            <a href="{{ $previewUrl }}" target="_blank" rel="noopener" class="px-4 py-2 rounded-lg text-sm text-white hover:bg-white/5 border border-white/10 transition-colors">Buka pratinjau</a>
        </div>

        @if (session('success'))
            <div class="bg-green-500/10 border border-green-500/30 text-green-400 text-sm rounded-xl p-4">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 text-sm rounded-xl p-4">
                <p class="font-bold mb-1">Gagal menyimpan data:</p>
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php $canEdit = $invitation->canEditContent(auth()->user()); @endphp
        @if($invitation->service_type)
            <div class="space-y-2 text-sm text-white/80">
                @if($invitation->service_type === 'self_service')
                    <p>Buat Sendiri: pelanggan mengedit dan menerbitkan undangan.</p>
                @elseif(!$canEdit)
                    <p>Konten terkunci. Periksa pemilik, pembayaran, status aktif, masa berlaku dan kuota tamu.</p>
                @elseif($invitation->published_at)
                    <p>Sudah terbit. Perubahan isi akan mengembalikan undangan ke draf.</p>
                @elseif($invitation->hasOwnerApproval())
                    <form method="POST" action="{{ route('invitations.publish', $invitation) }}">
                        @csrf
                        <button class="rounded-xl bg-[#D4AF37] px-5 py-3 text-black font-semibold">Terbitkan undangan yang disetujui</button>
                    </form>
                @else
                    <p>Menunggu persetujuan pelanggan sebelum terbit. Perubahan isi memerlukan persetujuan baru.</p>
                @endif
            </div>
        @endif
        <!-- Tab Navigation -->
        <div class="flex gap-2 border-b border-[#D4AF37]/10 overflow-x-auto">
            <button @click="tab='settings'" :class="tab === 'settings' ? 'text-[#D4AF37] border-[#D4AF37]' : 'text-white/50 border-transparent'" class="px-4 py-3 text-sm font-medium border-b-2 transition-colors whitespace-nowrap">Pengaturan Dasar</button>
            @if($canEdit)
            <button @click="tab='couple'" :class="tab === 'couple' ? 'text-[#D4AF37] border-[#D4AF37]' : 'text-white/50 border-transparent'" class="px-4 py-3 text-sm font-medium border-b-2 transition-colors whitespace-nowrap">Data Mempelai</button>
            <button @click="tab='events'" :class="tab === 'events' ? 'text-[#D4AF37] border-[#D4AF37]' : 'text-white/50 border-transparent'" class="px-4 py-3 text-sm font-medium border-b-2 transition-colors whitespace-nowrap">Rangkaian Acara</button>
            <button @click="tab='gallery'" :class="tab === 'gallery' ? 'text-[#D4AF37] border-[#D4AF37]' : 'text-white/50 border-transparent'" class="px-4 py-3 text-sm font-medium border-b-2 transition-colors whitespace-nowrap">Galeri Foto</button>
            <button @click="tab='gift'" :class="tab === 'gift' ? 'text-[#D4AF37] border-[#D4AF37]' : 'text-white/50 border-transparent'" class="px-4 py-3 text-sm font-medium border-b-2 transition-colors whitespace-nowrap">Hadiah</button>
            <button @click="tab='story'" :class="tab === 'story' ? 'text-[#D4AF37] border-[#D4AF37]' : 'text-white/50 border-transparent'" class="px-4 py-3 text-sm font-medium border-b-2 transition-colors whitespace-nowrap">Cerita Cinta</button>
            <button @click="tab='music'" :class="tab === 'music' ? 'text-[#D4AF37] border-[#D4AF37]' : 'text-white/50 border-transparent'" class="px-4 py-3 text-sm font-medium border-b-2 transition-colors whitespace-nowrap">Musik</button>
            @endif
        </div>

        <!-- TAB: SETTINGS -->
        <div x-show="tab === 'settings'" x-transition.opacity>
            <div class="glass-card rounded-2xl p-6 md:p-8">
                <form method="POST" action="{{ route('admin.invitations.update', $invitation) }}">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div class="md:col-span-2">
                            <label class="block text-white/50 text-xs uppercase mb-2">Judul Undangan</label>
                            <input type="text" name="title" value="{{ old('title', $invitation->title) }}" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50" required>
                        </div>
                        <div>
                            <label class="block text-white/50 text-xs uppercase mb-2">Tema Undangan</label>
                            <select name="theme_id" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50" required>
                                @include('admin.invitations.theme-options')
                            </select>
                        </div>
                        <div>
                            <label class="block text-white/50 text-xs uppercase mb-2">Kapasitas Tamu</label>
                            <input type="number" name="max_guests" value="{{ old('max_guests', $invitation->max_guests) }}" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50" required>
                        </div>
                        @include('admin.invitations.order-fields')
                        <div class="md:col-span-2">
                            <input type="hidden" name="is_active" value="0">
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" class="sr-only" @checked(old('is_active', $invitation->is_active))>
                                <span class="w-5 h-5 rounded border border-[#D4AF37]/30 bg-white/5 flex items-center justify-center mr-3">
                                    <svg class="w-3 h-3 text-[#D4AF37] hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </span>
                                <span class="text-white/70 text-sm">Aktifkan pesanan</span>
                            </label>
                        </div>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="px-6 py-2.5 rounded-xl font-poppins font-semibold text-sm hover:opacity-90" style="background: linear-gradient(135deg, #D4AF37, #A8881A); color: #000;">Simpan Pengaturan</button>
                    </div>
                </form>
            </div>
        </div>

        @if($canEdit)
        <!-- TAB: COUPLE -->
        <div x-show="tab === 'couple'" x-transition.opacity style="display: none;">
            <div class="glass-card rounded-2xl p-6 md:p-8">
                <form method="POST" action="{{ route('admin.invitations.couple.update', $invitation) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div class="space-y-4">
                            <h3 class="font-playfair text-lg text-[#D4AF37] border-b border-[#D4AF37]/10 pb-2">Data Mempelai Pria</h3>
                            <input type="text" name="groom_name" value="{{ old('groom_name', $invitation->couple?->groom_name) }}" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50" placeholder="Nama Lengkap Pria" required>
                            <input type="text" name="groom_nickname" value="{{ old('groom_nickname', $invitation->couple?->groom_nickname) }}" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50" placeholder="Nama Panggilan Pria">
                            <input type="text" name="groom_parents" value="{{ old('groom_parents', $invitation->couple?->groom_parents) }}" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50" placeholder="Orang Tua Pria">

                            <div x-data="{ photoType: 'upload' }">
                                <div class="flex gap-2 mb-2">
                                    <button type="button" @click="photoType='upload'" :class="photoType === 'upload' ? 'bg-[#D4AF37] text-black' : 'bg-white/5 text-white/50'" class="px-3 py-1 rounded-lg text-xs font-semibold">Upload File</button>
                                    <button type="button" @click="photoType='url'" :class="photoType === 'url' ? 'bg-[#D4AF37] text-black' : 'bg-white/5 text-white/50'" class="px-3 py-1 rounded-lg text-xs font-semibold">URL Online</button>
                                </div>
                                <div x-show="photoType === 'upload'">
                                    <input type="file" name="groom_photo_upload" accept="image/*" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#D4AF37] file:text-black hover:file:bg-[#F0D060]">
                                    <p class="mt-1 text-xs text-white/40">Ukuran maksimal 10 MB. Format: JPG, PNG, atau WebP.</p>
                                </div>
                                <div x-show="photoType === 'url'" style="display: none;">
                                    <input type="url" name="groom_photo_url" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50" placeholder="https://images.unsplash.com/...">
                                </div>
                                @if($invitation->couple?->groom_photo)
                                    <img src="{{ $invitation->couple->groom_photo_url }}" class="w-16 h-16 rounded-full object-cover mt-2">
                                @endif
                            </div>
                        </div>

                        <div class="space-y-4">
                            <h3 class="font-playfair text-lg text-[#D4AF37] border-b border-[#D4AF37]/10 pb-2">Data Mempelai Wanita</h3>
                            <input type="text" name="bride_name" value="{{ old('bride_name', $invitation->couple?->bride_name) }}" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50" placeholder="Nama Lengkap Wanita" required>
                            <input type="text" name="bride_nickname" value="{{ old('bride_nickname', $invitation->couple?->bride_nickname) }}" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50" placeholder="Nama Panggilan Wanita">
                            <input type="text" name="bride_parents" value="{{ old('bride_parents', $invitation->couple?->bride_parents) }}" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50" placeholder="Orang Tua Wanita">

                            <div x-data="{ photoType: 'upload' }">
                                <div class="flex gap-2 mb-2">
                                    <button type="button" @click="photoType='upload'" :class="photoType === 'upload' ? 'bg-[#D4AF37] text-black' : 'bg-white/5 text-white/50'" class="px-3 py-1 rounded-lg text-xs font-semibold">Upload File</button>
                                    <button type="button" @click="photoType='url'" :class="photoType === 'url' ? 'bg-[#D4AF37] text-black' : 'bg-white/5 text-white/50'" class="px-3 py-1 rounded-lg text-xs font-semibold">URL Online</button>
                                </div>
                                <div x-show="photoType === 'upload'">
                                    <input type="file" name="bride_photo_upload" accept="image/*" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#D4AF37] file:text-black hover:file:bg-[#F0D060]">
                                    <p class="mt-1 text-xs text-white/40">Ukuran maksimal 10 MB. Format: JPG, PNG, atau WebP.</p>
                                </div>
                                <div x-show="photoType === 'url'" style="display: none;">
                                    <input type="url" name="bride_photo_url" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50" placeholder="https://images.unsplash.com/...">
                                </div>
                                @if($invitation->couple?->bride_photo)
                                    <img src="{{ $invitation->couple->bride_photo_url }}" class="w-16 h-16 rounded-full object-cover mt-2">
                                @endif
                            </div>
                        </div>

                        <div class="md:col-span-2 space-y-4">
                            <h3 class="font-playfair text-lg text-[#D4AF37] border-b border-[#D4AF37]/10 pb-2">Informasi Pernikahan</h3>
                            <input type="date" name="wedding_date" value="{{ old('wedding_date', $invitation->couple?->wedding_date?->format('Y-m-d')) }}" class="w-full md:w-1/2 bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50">
                            <textarea name="quote" rows="2" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50" placeholder="Quote / Ayat">{{ old('quote', $invitation->couple?->quote) }}</textarea>
                        </div>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="px-6 py-2.5 rounded-xl font-poppins font-semibold text-sm hover:opacity-90" style="background: linear-gradient(135deg, #D4AF37, #A8881A); color: #000;">Simpan Data Mempelai</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- TAB: EVENTS -->
        <div x-show="tab === 'events'" x-transition.opacity style="display: none;">
            <div class="space-y-6">
                @php
                    $types = ['akad' => 'Akad Nikah', 'resepsi' => 'Resepsi', 'ngunduh_mantu' => 'Ngunduh Mantu', 'other' => 'Lainnya'];
                @endphp
                @forelse($invitation->events as $event)
                <div class="glass-card rounded-2xl p-6">
                    <form method="POST" action="{{ route('admin.invitations.events.update', [$invitation, $event]) }}">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <input type="text" name="name" value="{{ old('name', $event->name) }}" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50" required>
                            <select name="type" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50">
                                @foreach($types as $val => $label)
                                    <option value="{{ $val }}" class="bg-[#080508]" @selected(old('type', $event->type) == $val)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <input type="date" name="date" value="{{ old('date', $event->date->format('Y-m-d')) }}" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50" required>
                            <div class="flex gap-2">
                                <input type="time" name="time_start" value="{{ old('time_start', $event->time_start->format('H:i')) }}" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50" required>
                                <input type="time" name="time_end" value="{{ old('time_end', $event->time_end?->format('H:i')) }}" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50">
                            </div>
                            <input type="text" name="location" value="{{ old('location', $event->location) }}" class="w-full md:col-span-2 bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50" required>
                        </div>
                        <div class="flex items-center justify-between pt-4 border-t border-[#D4AF37]/10">
                            <button type="submit" class="px-5 py-2 rounded-xl font-poppins font-semibold text-xs hover:opacity-90" style="background: linear-gradient(135deg, #D4AF37, #A8881A); color: #000;">Update Acara</button>
                        </div>
                    </form>
                    <form action="{{ route('admin.invitations.events.destroy', [$invitation, $event]) }}" method="POST" class="mt-2 text-right" onsubmit="return confirm('Hapus acara ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-red-400 hover:text-red-300">Hapus Acara</button>
                    </form>
                </div>
                @empty
                <p class="text-white/30 text-sm text-center py-4">Belum ada acara.</p>
                @endforelse

                <div class="glass-card rounded-2xl p-6 border border-[#D4AF37]/20">
                    <h3 class="font-playfair text-lg text-white mb-4">Tambah Acara Baru</h3>
                    <form method="POST" action="{{ route('admin.invitations.events.store', $invitation) }}">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <input type="text" name="name" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50" placeholder="Nama Acara" required>
                            <select name="type" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50">
                                @foreach($types as $val => $label)
                                    <option value="{{ $val }}" class="bg-[#080508]">{{ $label }}</option>
                                @endforeach
                            </select>
                            <label class="block text-xs text-white/70">
                                Tanggal acara
                                <input type="date" name="date" class="mt-1 block w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50" required>
                            </label>
                            <div class="grid grid-cols-2 gap-2">
                                <label class="text-xs text-white/70">
                                    Jam mulai
                                    <input type="time" name="time_start" required class="mt-1 block w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-2 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50">
                                </label>
                                <label class="text-xs text-white/70">
                                    Jam selesai (opsional)
                                    <input type="time" name="time_end" class="mt-1 block w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-2 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50">
                                </label>
                            </div>
                            <input type="text" name="location" class="w-full md:col-span-2 bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50" placeholder="Lokasi" required>
                        </div>
                        <div class="flex justify-end mt-4">
                            <button type="submit" class="px-5 py-2 rounded-xl font-poppins font-semibold text-xs border border-[#D4AF37]/30 text-[#D4AF37] hover:bg-[#D4AF37]/10">Tambah Acara</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- TAB: GALLERY -->
        <div x-show="tab === 'gallery'" x-transition.opacity style="display: none;">
            <div class="glass-card rounded-2xl p-6 mb-6 border border-[#D4AF37]/20" x-data="{ inputType: 'upload', loading: false }">
                <h3 class="font-playfair text-lg text-white mb-4">Tambah Foto Galeri</h3>
                <form method="POST" action="{{ route('admin.invitations.galleries.store', $invitation) }}" enctype="multipart/form-data" class="space-y-4" @submit="loading = true">
                    @csrf
                    <div class="flex gap-2 mb-4">
                        <button type="button" @click="inputType='upload'" :class="inputType === 'upload' ? 'bg-[#D4AF37] text-black' : 'bg-white/5 text-white/50'" class="px-4 py-2 rounded-lg text-xs font-semibold transition-colors">Upload File</button>
                        <button type="button" @click="inputType='url'" :class="inputType === 'url' ? 'bg-[#D4AF37] text-black' : 'bg-white/5 text-white/50'" class="px-4 py-2 rounded-lg text-xs font-semibold transition-colors">URL Online</button>
                    </div>
                    <div x-show="inputType === 'upload'">
                        <input type="file" name="file_upload" accept="image/*" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#D4AF37] file:text-black hover:file:bg-[#F0D060]">
                    </div>
                    <div x-show="inputType === 'url'" style="display: none;">
                        <input type="url" name="file_url" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50" placeholder="https://images.unsplash.com/...">
                    </div>
                    <input type="text" name="caption" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50" placeholder="Caption (Opsional)">
                    <div class="flex justify-end">
                        <button type="submit" :disabled="loading" class="px-5 py-2.5 rounded-xl font-poppins font-semibold text-xs hover:opacity-90 flex items-center gap-2" style="background: linear-gradient(135deg, #D4AF37, #A8881A); color: #000;">
                            <svg x-show="loading" class="animate-spin h-4 w-4 text-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span x-text="loading ? 'Mengupload...' : 'Tambah Foto'"></span>
                        </button>
                    </div>
                </form>
            </div>
            <!-- Sisa kode daftar galeri tetap sama... -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @forelse($invitation->galleries as $gallery)
                <div class="glass-card rounded-xl overflow-hidden relative group">
                    <img src="{{ $gallery->file_url }}" class="w-full h-32 object-cover">
                    <div class="p-2">
                        <p class="text-xs text-white/60 truncate">{{ $gallery->caption }}</p>
                    </div>
                    <form action="{{ route('admin.invitations.galleries.destroy', [$invitation, $gallery]) }}" method="POST" class="absolute top-2 right-2 hidden group-hover:block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500/80 p-1.5 rounded-lg text-white hover:bg-red-500" onclick="return confirm('Hapus foto ini?')">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </form>
                </div>
                @empty
                <div class="col-span-full text-center text-white/30 py-8">Belum ada foto.</div>
                @endforelse
            </div>
        </div>

        <!-- TAB: GIFT -->
        <div x-show="tab === 'gift'" x-transition.opacity style="display: none;">
            <div class="glass-card rounded-2xl p-6 mb-6 border border-[#D4AF37]/20">
                <h3 class="font-playfair text-lg text-white mb-4">Tambah Rekening / E-Wallet</h3>
                <form method="POST" action="{{ route('admin.invitations.gifts.store', $invitation) }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    @csrf
                    <input type="text" name="bank_name" class="bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50" placeholder="Nama Bank (BCA/Mandiri)" required>
                    <input type="text" name="account_number" class="bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50" placeholder="Nomor Rekening" required>
                    <input type="text" name="account_holder" class="bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50" placeholder="Nama Pemilik" required>
                    <button type="submit" class="px-5 py-2.5 rounded-xl font-poppins font-semibold text-xs hover:opacity-90" style="background: linear-gradient(135deg, #D4AF37, #A8881A); color: #000;">Tambah Rekening</button>
                </form>
            </div>
            <div class="space-y-3">
                @forelse($invitation->gifts as $gift)
                <div class="glass-card rounded-2xl p-4 flex items-center justify-between">
                    <div>
                        <p class="text-[#D4AF37] text-sm font-bold">{{ $gift->bank_name }}</p>
                        <p class="text-white text-lg tracking-widest">{{ $gift->account_number }}</p>
                        <p class="text-white/40 text-xs">a/n {{ $gift->account_holder }}</p>
                    </div>
                    <form action="{{ route('admin.invitations.gifts.destroy', [$invitation, $gift]) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-400 hover:text-red-300 text-xs" onclick="return confirm('Hapus rekening ini?')">Hapus</button>
                    </form>
                </div>
                @empty
                <div class="text-center text-white/30 py-8">Belum ada rekening.</div>
                @endforelse
            </div>
        </div>

        <!-- TAB: STORY -->
        <div x-show="tab === 'story'" x-transition.opacity style="display: none;">
            <div class="glass-card rounded-2xl p-6 mb-6 border border-[#D4AF37]/20">
                <h3 class="font-playfair text-lg text-white mb-4">Tambah Cerita Cinta</h3>
                <form method="POST" action="{{ route('admin.invitations.stories.store', $invitation) }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @csrf
                    <input type="text" name="title" class="bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50" placeholder="Judul (Pertama Bertemu)" required>
                    <select name="type" class="bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50">
                        @php
                            $story_types = ['meeting' => 'Pertemuan', 'dating' => 'Pacaran', 'proposal' => 'Lamaran', 'engagement' => 'Tunangan', 'prewedding' => 'Prewedding', 'other' => 'Lainnya'];
                        @endphp
                        @foreach($story_types as $val => $label)
                            <option value="{{ $val }}" class="bg-[#080508]">{{ $label }}</option>
                        @endforeach
                    </select>
                    <input type="date" name="date" class="bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50">
                    <input type="text" name="location" class="bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50" placeholder="Lokasi">
                    <input type="url" name="photo" class="md:col-span-2 bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50" placeholder="URL Foto (Online)">
                    <textarea name="description" rows="2" class="md:col-span-2 bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50" placeholder="Deskripsi cerita..." required></textarea>
                    <div class="md:col-span-2 flex justify-end">
                        <button type="submit" class="px-5 py-2.5 rounded-xl font-poppins font-semibold text-xs hover:opacity-90" style="background: linear-gradient(135deg, #D4AF37, #A8881A); color: #000;">Tambah Cerita</button>
                    </div>
                </form>
            </div>
            <div class="space-y-4">
                @forelse($invitation->stories as $story)
                <div class="glass-card rounded-2xl p-4 flex gap-4">
                    <img src="{{ $story->photo_url }}" class="w-20 h-20 rounded-xl object-cover" onerror="this.src='https://via.placeholder.com/80x80?text=No+Image'">
                    <div class="flex-1">
                        <div class="flex justify-between">
                            <h4 class="font-playfair text-lg text-[#D4AF37]">{{ $story->title }}</h4>
                            <form action="{{ route('admin.invitations.stories.destroy', [$invitation, $story]) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-300 text-xs" onclick="return confirm('Hapus cerita ini?')">Hapus</button>
                            </form>
                        </div>
                        <p class="text-white/40 text-xs mb-1">{{ $story->date?->format('d F Y') }} - {{ $story->location }}</p>
                        <p class="text-white/60 text-sm">{{ $story->description }}</p>
                    </div>
                </div>
                @empty
                <div class="text-center text-white/30 py-8">Belum ada cerita.</div>
                @endforelse
            </div>
        </div>

                <!-- TAB: MUSIC -->
        <div x-show="tab === 'music'" x-transition.opacity style="display: none;">
            <div class="glass-card rounded-2xl p-6 mb-6 border border-[#D4AF37]/20" x-data="{ inputType: 'upload', loading: false }">
                <h3 class="font-playfair text-lg text-white mb-4">Tambah Musik</h3>
                <form method="POST" action="{{ route('admin.invitations.musics.store', $invitation) }}" enctype="multipart/form-data" class="space-y-4" @submit="loading = true">
                    @csrf
                    <div class="flex gap-2 mb-4">
                        <button type="button" @click="inputType='upload'" :class="inputType === 'upload' ? 'bg-[#D4AF37] text-black' : 'bg-white/5 text-white/50'" class="px-4 py-2 rounded-lg text-xs font-semibold transition-colors">Upload File</button>
                        <button type="button" @click="inputType='url'" :class="inputType === 'url' ? 'bg-[#D4AF37] text-black' : 'bg-white/5 text-white/50'" class="px-4 py-2 rounded-lg text-xs font-semibold transition-colors">URL Online</button>
                    </div>
                    <div x-show="inputType === 'upload'">
                        <input type="file" name="file_upload" accept="audio/*" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#D4AF37] file:text-black hover:file:bg-[#F0D060]">
                    </div>
                    <div x-show="inputType === 'url'" style="display: none;">
                        <input type="url" name="file_url" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50" placeholder="https://.../song.mp3">
                    </div>
                    <input type="text" name="title" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50" placeholder="Judul Lagu (Opsional)">
                    <div class="flex justify-end">
                        <button type="submit" :disabled="loading" class="px-5 py-2.5 rounded-xl font-poppins font-semibold text-xs hover:opacity-90 flex items-center gap-2" style="background: linear-gradient(135deg, #D4AF37, #A8881A); color: #000;">
                            <svg x-show="loading" class="animate-spin h-4 w-4 text-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span x-text="loading ? 'Mengupload...' : 'Tambah Musik'"></span>
                        </button>
                    </div>
                </form>
            </div>
            <div class="space-y-3">
                @forelse($invitation->musics as $music)
                <div class="glass-card rounded-2xl p-4 space-y-4" x-data="{ volume: {{ (int) ($music->pivot->volume ?? 100) }}, start: {{ (int) $music->pivot->start_seconds }}, duration: null }">
                    <div class="flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-white text-sm font-medium break-words">{{ $music->title }}</p>
                            @if($loop->first)
                                <p class="text-xs text-[#D4AF37]">Diputar di undangan</p>
                            @endif
                        </div>
                        <form action="{{ route('admin.invitations.musics.destroy', [$invitation, $music]) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-400 hover:text-red-300 text-xs" onclick="return confirm('Hapus musik ini?')">Hapus</button>
                        </form>
                    </div>
                    <audio controls preload="metadata" class="w-full h-10"
                           src="{{ str_starts_with($music->file_path, 'http') ? $music->file_url : route('admin.invitations.musics.preview', [$invitation, $music]) }}"
                           x-ref="preview" x-effect="$el.volume = volume / 100"
                           x-init="if ($el.readyState >= 1) duration = $el.duration"
                           @loadedmetadata="duration = $el.duration"></audio>
                    <form method="POST" action="{{ route('admin.invitations.musics.update', [$invitation, $music]) }}" class="grid gap-4 sm:grid-cols-2 items-end">
                        @csrf
                        @method('PUT')
                        <label class="text-sm text-white/80">Volume
                            <span class="float-right text-[#D4AF37] tabular-nums" x-text="volume + '%'"></span>
                            <input type="range" name="volume" min="0" max="100" x-model.number="volume" class="block h-11 w-full accent-[#D4AF37]">
                        </label>
                        <label class="text-sm text-white/80">Mulai dari (detik)
                            <input type="number" name="start_seconds" required min="0" step="1" x-model.number="start"
                                   :max="Number.isFinite(duration) ? Math.max(0, Math.ceil(duration) - 1) : null"
                                   x-effect="if (duration && Number.isInteger(start) && start >= 0 && start < duration) $refs.preview.currentTime = start"
                                   class="mt-1 block w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white focus:border-[#D4AF37]">
                        </label>
                        <p x-show="duration && start >= duration" class="text-sm text-red-300">Detik mulai harus lebih kecil dari durasi lagu.</p>
                        <button type="submit" class="sm:col-span-2 justify-self-end px-5 py-3 rounded-xl text-sm font-semibold bg-[#D4AF37] text-black hover:bg-[#F0D060]">Simpan pengaturan musik</button>
                    </form>
                </div>
                @empty
                <div class="text-center text-white/30 py-8">Belum ada musik.</div>
                @endforelse
            </div>
        </div>
        @endif
    </div>

    <!-- KANAN: Live Preview (1 Kolom) -->
    <div class="xl:col-span-1">
        <div class="xl:sticky xl:top-20">
            <div class="glass-card rounded-2xl overflow-hidden">
                <div class="p-3 border-b border-[#D4AF37]/10 flex items-center justify-center gap-2">
                    <div class="w-2.5 h-2.5 rounded-full bg-red-500"></div>
                    <div class="w-2.5 h-2.5 rounded-full bg-yellow-500"></div>
                    <div class="w-2.5 h-2.5 rounded-full bg-green-500"></div>
                    <span class="text-white/80 text-sm ml-2">Pratinjau pribadi</span>
                </div>
                <div class="bg-[#080508] h-[80vh] flex items-center justify-center">
                    <iframe src="{{ $previewUrl }}" title="Pratinjau pribadi undangan" class="w-full h-full border-none"></iframe>
                </div>
            </div>
            <p class="text-white/80 text-sm text-center mt-2">Pratinjau diperbarui setelah perubahan disimpan.</p>
        </div>
    </div>

</div>

<script>
    document.querySelectorAll('label.flex input[type="checkbox"]').forEach(checkbox => {
        const checkSvg = checkbox.nextElementSibling.querySelector('svg');
        if (checkbox.checked) checkSvg.classList.remove('hidden');
        checkbox.addEventListener('change', () => {
            if (checkbox.checked) checkSvg.classList.remove('hidden');
            else checkSvg.classList.add('hidden');
        });
    });
</script>
@endsection
