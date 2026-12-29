@extends('layouts.admin')
@section('title', 'Harga Template')

@section('content')
<div class="max-w-5xl space-y-6">
    <div>
        <h1 class="font-playfair text-2xl text-white">Harga per layanan</h1>
        <p class="mt-2 text-sm text-white/75">Harga baru berlaku di katalog dan tidak mengubah pesanan yang sudah dibuat.</p>
    </div>
    @if($themes->isEmpty())
        <p>Belum ada template yang mendukung katalog.</p>
    @else
        <form method="POST" action="{{ route('admin.prices.update') }}" class="space-y-5">
            @csrf
            @method('PUT')
            <p id="price-help" class="text-sm text-white/80">Masukkan rupiah tanpa titik atau koma. Kosongkan kolom untuk memakai harga bawaan.</p>
            @if($errors->any())
                <p role="alert" class="text-sm text-rose-200">{{ $errors->first() }}</p>
            @endif
            <div class="glass-card rounded-2xl px-5">
                @foreach($themes as $theme)
                    @php
                        $prices = $theme->catalogPrices();
                        $defaults = $theme->catalogPrices(defaultsOnly: true);
                    @endphp
                    <section aria-labelledby="theme-{{ $theme->id }}" class="grid gap-5 py-6 sm:grid-cols-2 xl:grid-cols-3 {{ $loop->first ? '' : 'border-t' }}">
                        <div class="flex items-center gap-4 sm:col-span-2 xl:col-span-1">
                            @if(is_file(public_path("themes/$theme->slug/preview.webp")))
                                <img src="{{ asset("themes/$theme->slug/preview.webp") }}" width="64" height="80" alt="" class="rounded-lg shrink-0">
                            @endif
                            <div class="min-w-0 break-words">
                                <h2 id="theme-{{ $theme->id }}" class="font-playfair text-xl text-white">{{ $theme->name }}</h2>
                                <p class="mt-1 text-sm text-white/75">{{ $theme->is_active ? 'Aktif di katalog' : 'Tidak aktif' }}</p>
                            </div>
                        </div>
                        @foreach(config('catalog.services') as $key => [$label])
                            @php
                                $id = "price-$theme->id-$key";
                                $field = "prices.$theme->id.$key";
                                $value = old($field, $theme->settings['catalog_prices'][$key] ?? null);
                            @endphp
                            <div class="min-w-0">
                                <label for="{{ $id }}" class="block mb-2 text-sm font-medium">{{ $label }} (Rp)<span class="sr-only"> {{ $theme->name }}</span></label>
                                <input id="{{ $id }}" name="prices[{{ $theme->id }}][{{ $key }}]" inputmode="numeric"
                                    value="{{ is_scalar($value) ? $value : '' }}" placeholder="{{ $defaults[$key] ?? 'Belum tersedia' }}"
                                    aria-describedby="price-help {{ $id }}-status" @error($field) aria-invalid="true" @enderror
                                    class="js-price-format w-full min-w-0 min-h-11 rounded-xl border border-white/40 bg-white/5 px-4 py-3 text-white tabular-nums">
                                <p id="{{ $id }}-status" class="mt-2 text-sm text-white/75">
                                    @error($field)
                                        <span class="text-rose-200">{{ $message }}</span>
                                    @else
                                        Saat ini: {{ $prices[$key] ?? 'Belum tersedia' }}
                                    @enderror
                                </p>
                            </div>
                        @endforeach
                    </section>
                @endforeach
            </div>
            <div class="flex flex-wrap items-center justify-end gap-3">
                <x-workspace.button variant="secondary" :href="route('catalog.index')">Lihat katalog</x-workspace.button>
                <x-workspace.button>Simpan harga</x-workspace.button>
            </div>
        </form>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const inputs = document.querySelectorAll('.js-price-format');

    const formatRupiah = (value) => {
        const digits = value.replace(/\D/g, '').replace(/^0+/, '');
        if (!digits) return '';
        return new Intl.NumberFormat('id-ID').format(digits.slice(0, 12));
    };

    inputs.forEach((input) => {
        if (input.value) {
            input.value = formatRupiah(input.value);
        }

        input.addEventListener('input', (e) => {
            const start = e.target.selectionStart;
            const prevLen = e.target.value.length;

            e.target.value = formatRupiah(e.target.value);

            const diff = e.target.value.length - prevLen;
            const newPos = Math.max(0, (start ?? 0) + diff);
            e.target.setSelectionRange(newPos, newPos);
        });

        input.form?.addEventListener('submit', () => {
            input.value = input.value.replace(/\D/g, '');
        });
    });
});
</script>
@endsection
