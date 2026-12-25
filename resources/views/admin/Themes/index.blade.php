@extends('layouts.admin')
@section('title', 'Kelola Tema')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between flex-wrap gap-4">
        <div>
            <h2 class="font-playfair text-2xl text-white">Daftar Tema</h2>
            <p class="text-white/40 text-sm mt-1">Pilih dan kelola template desain undangan.</p>
        </div>
        <a href="{{ route('admin.themes.create') }}" class="px-5 py-2.5 rounded-xl font-poppins font-semibold text-sm tracking-wider transition-all duration-300 hover:opacity-90 flex items-center gap-2" style="background: linear-gradient(135deg, #D4AF37, #A8881A); color: #000;">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Buat Tema
        </a>
    </div>

    <!-- Theme Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($themes as $theme)
        <div class="glass-card rounded-2xl overflow-hidden flex flex-col hover:border-[#D4AF37]/30 transition-all duration-300">

            <!-- Miniature Preview (Hanya Visual) -->
            <div class="h-56 flex flex-col items-center justify-center p-6 relative overflow-hidden" style="background: linear-gradient(135deg, {{ $theme->background_color ?? '#0a0800' }} 0%, {{ $theme->secondary_color }} 100%);">
                <div class="text-center relative z-10" style="font-family: {{ $theme->font_family }};">
                    <p class="text-[8px] uppercase tracking-[4px] mb-2" style="color: {{ $theme->accent_color }}; opacity: 0.8;">The Wedding Of</p>
                    <h3 class="text-2xl font-bold mb-1" style="color: {{ $theme->primary_color }}; text-shadow: 0 2px 10px rgba(0,0,0,0.3);">Ahmad & Siti</h3>
                    <div class="w-12 h-px mx-auto my-2" style="background: {{ $theme->primary_color }}; opacity: 0.5;"></div>
                    <p class="text-[10px] mt-2 px-3 py-1 rounded-full inline-block" style="background: rgba(255,255,255,0.1); color: {{ $theme->accent_color }};">12 Desember 2026</p>
                </div>
            </div>

            <!-- Info & Actions -->
            <div class="p-5 flex-1 flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between mb-3">
                        <div>
                            <h4 class="font-playfair text-lg text-white">{{ $theme->name }}</h4>
                            <p class="text-white/30 text-xs">{{ $theme->slug }}</p>
                        </div>
                        <div class="flex flex-col items-end gap-1">
                            @if($theme->is_premium)
                                <span class="px-2 py-0.5 text-[9px] rounded-full bg-[#D4AF37]/10 text-[#D4AF37] border border-[#D4AF37]/20">Premium</span>
                            @endif
                            @if($theme->is_active)
                                <span class="px-2 py-0.5 text-[9px] rounded-full bg-green-500/10 text-green-400 border border-green-500/20">Aktif</span>
                            @else
                                <span class="px-2 py-0.5 text-[9px] rounded-full bg-red-500/10 text-red-400 border border-red-500/20">Nonaktif</span>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-2 pt-3 border-t border-[#D4AF37]/10">
                        <span class="w-6 h-6 rounded-full border border-white/20" style="background: {{ $theme->primary_color }}" title="Primary: {{ $theme->primary_color }}"></span>
                        <span class="w-6 h-6 rounded-full border border-white/20" style="background: {{ $theme->secondary_color }}" title="Secondary: {{ $theme->secondary_color }}"></span>
                        <span class="w-6 h-6 rounded-full border border-white/20" style="background: {{ $theme->accent_color }}" title="Accent: {{ $theme->accent_color }}"></span>
                        <span class="text-xs text-white/40 ml-2 truncate" title="{{ $theme->font_family }}">{{ $theme->font_family }}</span>
                    </div>
                </div>

                <!-- Tombol Aksi (Selalu Terlihat & Dapat Diklik) -->
                <div class="flex items-center gap-2 mt-4 pt-4 border-t border-[#D4AF37]/10">
                    <a href="{{ route('admin.themes.edit', $theme) }}" class="flex-1 py-2 rounded-lg text-xs text-center text-blue-400 bg-blue-500/10 hover:bg-blue-500/20 transition-colors border border-blue-500/20 flex items-center justify-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        Edit
                    </a>
                    <form action="{{ route('admin.themes.destroy', $theme) }}" method="POST" onsubmit="return confirm('Hapus tema ini permanen?')" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full py-2 rounded-lg text-xs text-center text-red-400 bg-red-500/10 hover:bg-red-500/20 transition-colors border border-red-500/20 flex items-center justify-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full glass-card rounded-2xl p-12 text-center">
            <svg class="w-12 h-12 mx-auto text-white/10 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            <h3 class="font-playfair text-xl text-white mb-1">Belum Ada Tema</h3>
            <p class="text-white/40 text-sm">Mulai buat tema pertama Anda untuk digunakan oleh pengantin.</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($themes->hasPages())
    <div class="glass-card rounded-2xl p-4">
        {{ $themes->links() }}
    </div>
    @endif
</div>
@endsection
