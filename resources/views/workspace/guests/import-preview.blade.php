@extends('layouts.workspace')
@section('title', 'Periksa daftar tamu')
@section('workspace-content')
    <x-workspace.panel title="Periksa daftar tamu">
        @if($saveFailed ?? false)
            <p role="alert" class="mb-4 text-rose-200">Penyimpanan gagal. Periksa kembali daftar lalu coba lagi.</p>
        @endif
        <p class="text-white">Valid: {{ $counts['valid'] }} · Kemungkinan ganda: {{ $counts['duplicate'] }} · Bermasalah: {{ $counts['invalid'] }} · Sisa kuota: {{ $remaining }}</p>
        <p class="text-white/80">Dipilih: {{ $selected }}</p>
        @if ($selected > $remaining)
            <p class="mt-2 text-rose-200">Jumlah tamu melebihi kuota. Lewati sebagian baris sebelum menyimpan.</p>
        @elseif (!$selected)
            <p class="mt-2 text-rose-200">Belum ada tamu yang dipilih.</p>
        @endif
        @if ($blocked)
            <p role="alert" class="mt-2 text-rose-200">Belum disimpan. Perbaiki baris terpilih atau konfirmasi tamu berbeda untuk nama atau nomor yang sama.</p>
        @endif
        <p class="my-4 text-sm text-white/75">Baris ganda atau bermasalah dilewati secara otomatis. Setelah mengoreksi, pilih Simpan. Jika namanya sama tetapi orangnya berbeda, pilih Konfirmasi tamu berbeda.</p>
        @php($field = 'block mt-1 min-h-11 w-full rounded-xl bg-[#080508] px-3 text-white focus-visible:outline-[#D4AF37]')
        <noscript><p role="alert">Aktifkan JavaScript untuk mengirim koreksi dan pilihan tamu.</p></noscript>
        <form id="guest-review" method="post" action="{{ route('workspace.guests.import.review', $invitation) }}">
        @csrf
        <input type="hidden" name="batch" value="{{ $batch }}">
        <div class="mb-5 flex flex-wrap gap-3">
            <x-workspace.button variant="secondary">Periksa ulang</x-workspace.button>
            <x-workspace.button :formaction="route('workspace.guests.import.store', $invitation)">Simpan tamu terpilih</x-workspace.button>
            <x-workspace.button variant="secondary" :href="route('workspace.guests.index', $invitation)">Batal</x-workspace.button>
        </div>
        @foreach ($rows as $row)
            <fieldset data-guest class="min-w-0 border-t border-white/15 py-4 text-sm text-white/80">
                <legend class="pr-3 font-semibold text-white">Baris {{ $loop->iteration }}: {{ match ($row['state']) { 'valid' => 'Valid', 'duplicate' => 'Kemungkinan ganda (nama atau nomor sama)', default => 'Bermasalah' } }}</legend>
                @foreach ($row['errors'] as $error)
                    <p class="mb-2 text-rose-200">{{ $error }}</p>
                @endforeach
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                    <label>Nama<input data-field="name" value="{{ $row['name'] }}" class="{{ $field }}"></label>
                    <label>WhatsApp<input type="tel" data-field="phone" value="{{ $row['phone'] }}" class="{{ $field }}"></label>
                    <label>Kategori<select data-field="category" class="{{ $field }}">
                        @if (!in_array($row['category'], $categories, true))
                            <option value="">Pilih kategori</option>
                        @endif
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" @selected($row['category'] === $category)>{{ str($category)->replace('_', ' ')->title() }}</option>
                        @endforeach
                    </select></label>
                    <label>Alamat<input data-field="address" value="{{ $row['address'] }}" class="{{ $field }}"></label>
                    <label>Tindakan<select data-field="action" class="{{ $field }}">
                        <option value="save" @selected($row['action'] === 'save')>Simpan</option>
                        <option value="skip" @selected($row['action'] === 'skip')>Lewati</option>
                        <option value="confirm" @selected($row['action'] === 'confirm')>Konfirmasi tamu berbeda</option>
                    </select></label>
                </div>
            </fieldset>
        @endforeach
        @if (count($rows) > 5)
            <a href="#guest-review" class="inline-flex min-h-11 items-center text-[#F3D878] underline">Kembali ke tindakan daftar</a>
        @endif
        </form>
        <script>
            const review = document.getElementById('guest-review');
            review.addEventListener('formdata', ({ formData }) => {
                const rows = Array.from(review.querySelectorAll('[data-guest]'), row =>
                    Object.fromEntries(Array.from(row.querySelectorAll('[data-field]'), field => [field.dataset.field, field.value]))
                );
                formData.set('rows', JSON.stringify(rows));
            });
        </script>
    </x-workspace.panel>
@endsection
