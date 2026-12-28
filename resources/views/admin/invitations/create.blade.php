@extends('layouts.admin')
@section('title', 'Buat Undangan Baru')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-playfair text-2xl text-white">Buat pesanan undangan</h1>
            <p class="text-white/70 text-sm mt-1">Pilih pelanggan dan layanan sesuai pesanan. Undangan disimpan sebagai draf.</p>
        </div>
        <x-workspace.button variant="secondary" :href="route('admin.invitations.index')">Kembali</x-workspace.button>
    </div>

    <div class="glass-card rounded-2xl p-6 md:p-8">
        <x-workspace.form-errors />

        <form id="order-form" method="POST" action="{{ route('admin.invitations.store') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="md:col-span-2 min-w-0">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2 text-sm">
                        <label for="user_id">Pelanggan pemilik undangan</label>
                        <a class="underline inline-flex items-center" href="{{ route('admin.customers.create', ['from_order' => 1]) }}">Buat akun baru</a>
                    </div>
                    <select id="user_id" name="user_id" required class="w-full px-4 py-3 text-sm">
                        <option value="">Pilih pelanggan</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" @selected(old('user_id', session('order_customer_id')) == $user->id)>{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                    <p class="mt-2 text-sm text-white/70">@if($users->isEmpty())Belum ada pelanggan yang dapat dipilih. Buat akun baru atau hubungi super admin.@else Gunakan akun yang sudah ada jika pelanggan pernah memesan.@endif</p>
                </div>
                <div class="md:col-span-2">
                    <label for="title" class="block text-white/50 text-xs tracking-[2px] uppercase mb-2">Judul Undangan</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" required maxlength="255" class="w-full px-4 py-3 text-sm" placeholder="Contoh: Andri dan Putri">
                </div>

                <div>
                    <label for="theme_id" class="block text-white/50 text-xs tracking-[2px] uppercase mb-2">Tema Undangan</label>
                    <select id="theme_id" name="theme_id" required class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50 transition-colors">
                        @include('admin.invitations.theme-options')
                    </select>
                </div>

                @include('admin.invitations.order-fields')

                <div class="md:col-span-2">
                    <label class="flex items-center cursor-pointer">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" class="mr-3" @checked(old('is_active', true))>
                        <span class="text-white/70 text-sm">Aktifkan pesanan (tidak langsung terbit)</span>
                    </label>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="panel-primary px-6 py-2.5">
                    Simpan draf pesanan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    (() => {
        const form = document.getElementById('order-form');
        const prices = @js($themes->mapWithKeys(fn ($theme) => [$theme->id => $theme->catalogPrices()]));
        function showPrice() {
            const theme = form.elements.theme_id.value;
            const service = form.elements.service_type.value;
            document.getElementById('catalog-price').textContent = theme && service
                ? prices[theme]?.[service] ?? 'Harga belum ditetapkan. Konfirmasi sebelum memproses pesanan.'
                : 'Pilih tema dan layanan untuk melihat harga.';
        }
        form.addEventListener('change', showPrice);
        window.addEventListener('pageshow', showPrice);
        showPrice();
    })();
</script>
@endsection
