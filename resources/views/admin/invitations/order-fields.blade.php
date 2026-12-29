@php
    $order = $invitation ?? null;
    $super = auth()->user()->isSuperAdmin();
    $field = 'w-full min-w-0 bg-white/5 border border-white/40 rounded-xl px-4 py-3 text-white text-sm focus:border-[#D4AF37]';
@endphp
@if($order)
    <p class="md:col-span-2 break-words text-sm text-white/80">Pemilik: {{ $order->user?->name ?? 'Belum ditetapkan' }}</p>
@endif
@if(!$order || ($order->user?->isCustomer() && ($order->service_type || $super)))
    <div>
        <label class="block mb-2 text-sm" for="service_type">Layanan</label>
        <select id="service_type" name="service_type" class="{{ $field }}" @required(!$order || $order->service_type)>
            @unless($order?->service_type)
                <option class="bg-[#080508]" value="">{{ $order ? 'Belum dipetakan' : 'Pilih layanan' }}</option>
            @endunless
            @foreach(config('catalog.services') as $value => [$label])
                <option class="bg-[#080508]" value="{{ $value }}" @selected(old('service_type', $order?->service_type) === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    @if(!$order)
        <div class="md:col-span-2 border-t border-b py-4">
            <p class="text-sm text-white/70">Harga katalog</p>
            <output id="catalog-price" for="theme_id service_type" class="block mt-1 font-medium" aria-live="polite">Lihat harga di katalog.</output>
        </div>
        <div>
            <label for="max_guests" class="block text-sm mb-2">Kapasitas Tamu</label>
            <input type="number" id="max_guests" name="max_guests" min="1" max="2147483647" value="{{ old('max_guests') }}" required class="{{ $field }}">
        </div>
    @endif
    <div>
        <label class="block mb-2 text-sm" for="design_package">Paket desain</label>
        <select id="design_package" name="design_package" class="{{ $field }}" required>
            <option value="free" @selected(old('design_package', $order?->designPackage()) === 'free')>Gratis (tema nonpremium)</option>
            <option value="premium" @selected(old('design_package', $order?->designPackage()) === 'premium')>Premium (semua tema)</option>
        </select>
        <p class="mt-2 text-sm text-white/70">Paket desain tidak menggantikan konfirmasi pembayaran layanan.</p>
    </div>
    @unless($order)
        <div>
            <label class="block mb-2 text-sm" for="color_variant">Warna awal undangan</label>
            <select id="color_variant" name="color_variant" class="{{ $field }}" disabled aria-describedby="color-help">
                <option value="">Warna bawaan tema</option>
            </select>
            <p id="color-help" class="mt-2 text-sm text-white/70" aria-live="polite">Pilih tema dan layanan terlebih dahulu.</p>
        </div>
    @endunless
    @if($super)
        <div>
            <label class="block mb-2 text-sm" for="managed_by">Admin pengelola</label>
            <select id="managed_by" name="managed_by" class="{{ $field }}">
                <option class="bg-[#080508]" value="">Belum ditugaskan</option>
                @foreach($managers as $manager)
                    <option class="bg-[#080508]" value="{{ $manager->id }}" @selected(old('managed_by', $order?->managed_by) == $manager->id)>{{ $manager->name }} ({{ $manager->email }})</option>
                @endforeach
            </select>
        </div>
    @endif
    @if($order)
        <p class="md:col-span-2 text-sm text-white/80">Mengubah judul, tema atau layanan mengembalikan undangan ke draf. Terima Beres memerlukan persetujuan baru.</p>
    @endif
@else
    <p class="text-sm text-white/80">Layanan belum dipetakan.</p>
@endif
<div class="min-w-0">
    <label for="expired_at" class="block mb-2 text-sm">Akhir masa aktif (opsional, {{ config('app.timezone') }})</label>
    <input id="expired_at" type="datetime-local" name="expired_at" step="1" class="{{ $field }}" value="{{ old('expired_at', $order?->expired_at?->format('Y-m-d\TH:i:s')) }}">
</div>
<div class="flex items-center gap-3">
    <input type="hidden" name="is_paid" value="0">
    <input type="checkbox" id="is_paid" name="is_paid" value="1" @checked(old('is_paid', $order?->is_paid))>
    <label for="is_paid" class="py-3 text-sm">Pembayaran sudah dikonfirmasi</label>
</div>
