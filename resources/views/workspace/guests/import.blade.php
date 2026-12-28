@extends('layouts.workspace')

@section('title', 'Impor tamu')

@section('workspace-content')
    <div class="mx-auto max-w-3xl">
        @if (session('import_result.id') === $invitation->id)
            <div role="status" class="mb-5 flex flex-wrap items-center gap-4 text-white">
                <p>{{ session('import_result.saved') }} tamu tersimpan, {{ session('import_result.skipped') }} dilewati.</p>
                <x-workspace.button :href="route('workspace.guests.share', ['invitation' => $invitation])">Bagikan Undangan</x-workspace.button>
            </div>
        @endif
        <x-workspace.panel title="Impor tamu" description="Tempel satu nama per baris dari WhatsApp atau Notes. Nomor WhatsApp tidak wajib.">
            <form id="guest-import" method="post" enctype="multipart/form-data" action="{{ route('workspace.guests.import.preview', $invitation) }}" class="space-y-5">
                @csrf
                <x-workspace.field name="default_category" label="Kategori untuk baris tanpa kategori">
                    <select id="default_category" name="default_category" class="min-h-11 w-full rounded-xl bg-[#080508] px-4 text-white focus-visible:outline-[#D4AF37]">
                        @foreach ($categories as $value)
                            <option value="{{ $value }}" @selected(old('default_category', 'lainnya') === $value)>{{ str($value)->replace('_', ' ')->title() }}</option>
                        @endforeach
                    </select>
                </x-workspace.field>
                <x-workspace.field name="paste" label="Daftar tamu" hint="Dari Excel atau Google Sheets, salin tanpa judul kolom: nama, WhatsApp, kategori, alamat. Pisahkan dengan tab. Maksimal 500 baris.">
                    <textarea id="paste" name="paste" rows="9" class="w-full rounded-xl bg-[#080508] p-4 text-white focus-visible:outline-[#D4AF37]">{{ old('paste') }}</textarea>
                </x-workspace.field>
                <x-workspace.field name="file" label="Atau unggah berkas" hint="Kosongkan tempelan saat mengunggah. Gunakan CSV UTF-8 atau lembar pertama XLSX, maksimal 1 MB. Atur WhatsApp sebagai teks agar nol awal tetap ada.">
                    <input type="file" id="file" name="file" accept=".csv,.xlsx" class="min-h-11 w-full text-white focus-visible:outline-[#D4AF37]">
                </x-workspace.field>
                <div class="flex flex-wrap gap-x-5 text-sm text-[#F3D878]">
                    @foreach (['csv', 'xlsx'] as $format)
                        <a class="inline-flex min-h-11 items-center underline" href="{{ route('workspace.guests.import.example', ['invitation' => $invitation, 'format' => $format]) }}">Unduh contoh {{ strtoupper($format) }}</a>
                    @endforeach
                </div>
                <div class="flex flex-wrap gap-3">
                    <x-workspace.button>Periksa daftar</x-workspace.button>
                    <x-workspace.button variant="secondary" :href="route('workspace.guests.index', $invitation)">Batal</x-workspace.button>
                </div>
            </form>
            <script>
                document.getElementById('guest-import').addEventListener('formdata', ({ formData }) => {
                    const text = formData.get('paste');
                    if (/^\s*\t/.test(text)) {
                        formData.set('paste', '|' + text);
                        formData.set('prefixed', '1');
                    }
                });
            </script>
        </x-workspace.panel>
    </div>
@endsection
