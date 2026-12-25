@extends('layouts.admin')
@section('title', 'Detail Tamu')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="font-playfair text-2xl text-white">{{ $guest->name }}</h2>
            <p class="text-white/40 text-sm mt-1">{{ $guest->category_label }} - {{ $guest->invitation->title }}</p>
        </div>
        <a href="{{ route('admin.guests.index') }}" class="text-sm text-white/50 hover:text-white">Kembali</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Info Detail -->
        <div class="lg:col-span-2 glass-card rounded-2xl p-6 space-y-4">
            <div class="flex border-b border-[#D4AF37]/10 pb-4 mb-4">
                <div class="w-16 h-16 rounded-full flex items-center justify-center text-2xl font-bold text-black" style="background: linear-gradient(135deg, #D4AF37, #A8881A);">
                    {{ substr($guest->name, 0, 1) }}
                </div>
                <div class="ml-4">
                    <h3 class="font-playfair text-xl text-white">{{ $guest->name }}</h3>
                    <span class="px-2.5 py-1 text-[10px] rounded-full border bg-gray-500/10 text-gray-400 border-gray-500/20 uppercase tracking-wider">{{ $guest->status_label }}</span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-white/40 text-xs uppercase tracking-wider mb-1">No. WhatsApp</p>
                    <p class="text-white">{{ $guest->phone ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-white/40 text-xs uppercase tracking-wider mb-1">Total Dilihat</p>
                    <p class="text-white">{{ $guest->total_views }}x</p>
                </div>
                <div class="col-span-2">
                    <p class="text-white/40 text-xs uppercase tracking-wider mb-1">Alamat</p>
                    <p class="text-white/80">{{ $guest->address ?? '-' }}</p>
                </div>
            </div>
        </div>

        <!-- Link & QR Code -->
        <div class="space-y-6">
            <div class="glass-card rounded-2xl p-6 text-center" x-data="{ copied: false }">
                <h3 class="font-playfair text-lg text-white mb-4">Link Unik Tamu</h3>

                @if($guest->qr_code)
                <img src="{{ asset('storage/' . $guest->qr_code) }}" alt="QR Code" class="w-32 h-32 mx-auto rounded-xl bg-white p-2 mb-4">
                @endif

                <div class="bg-white/5 rounded-xl p-3 mb-4 break-all">
                    <p class="text-[10px] text-[#D4AF37] tracking-wider">{{ route('invitation.show', ['slug' => $guest->invitation->slug, 'token' => $guest->token]) }}</p>
                </div>

                <button @click="navigator.clipboard.writeText('{{ route('invitation.show', ['slug' => $guest->invitation->slug, 'token' => $guest->token]) }}'); copied = true; setTimeout(() => copied = false, 2000);" class="w-full py-2.5 rounded-xl text-sm font-poppins font-semibold transition-all duration-300" :style="copied ? 'background: linear-gradient(135deg, #22c55e, #16a34a); color: #000;' : 'background: linear-gradient(135deg, #D4AF37, #A8881A); color: #000;'" x-text="copied ? '✓ Tersalin' : 'Salin Link'">
                    Salin Link
                </button>
            </div>

            @if($guest->phone)
            <div class="glass-card rounded-2xl p-6 text-center">
                <h3 class="font-playfair text-lg text-white mb-4">Kirim WhatsApp</h3>
                <a href="{{ $guest->whatsapp_link }}" target="_blank" class="w-full py-2.5 rounded-xl text-sm font-poppins font-semibold transition-all duration-300 flex items-center justify-center gap-2" style="background: #25D366; color: #fff;">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"></path></svg>
                    Kirim Pesan
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
