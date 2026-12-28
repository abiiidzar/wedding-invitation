@php $couple = $invitation->couple; @endphp
<form method="POST" action="{{ route($contentRoute.'couple.update', $invitation) }}" enctype="multipart/form-data" class="space-y-4">
    @csrf
    @method('PUT')
    @foreach(['groom' => 'pria', 'bride' => 'wanita'] as $side => $person)
        <fieldset class="min-w-0 space-y-2">
            <label class="block">Nama lengkap mempelai {{ $person }}
                <input class="{{ $field }}" name="{{ $side }}_name" value="{{ $value($side.'_name', $couple?->{$side.'_name'}) }}" required>
            </label>
            <details @if($retry) open @endif>
                <summary class="cursor-pointer py-3 text-[#D4AF37]">Nama panggilan, keluarga dan foto</summary>
                <div class="grid gap-3">
                    @foreach(['nickname' => 'Nama panggilan', 'parents' => 'Orang tua'] as $suffix => $caption)
                        @php $key = $side.'_'.$suffix; @endphp
                        <label>{{ $caption }}<input class="{{ $field }}" name="{{ $key }}" value="{{ $value($key, $couple?->$key) }}"></label>
                    @endforeach
                    <label>Profil<textarea class="{{ $field }}" name="{{ $side }}_description">{{ $value($side.'_description', $couple?->{$side.'_description'}) }}</textarea></label>
                    @if($couple?->{$side.'_photo'})
                        <img class="w-20 h-20 object-cover rounded-xl" src="{{ $couple->{$side.'_photo_url'} }}" alt="Foto mempelai {{ $person }}">
                    @endif
                    <label>Foto baru (maks. 10 MB)<input class="{{ $field }}" type="file" name="{{ $side }}_photo_upload" accept="image/jpeg,image/png,image/webp"></label>
                    <label>Atau tautan foto<input class="{{ $field }}" type="url" name="{{ $side }}_photo_url" value="{{ $value($side.'_photo_url') }}"></label>
                </div>
            </details>
        </fieldset>
    @endforeach
    <label class="block">Tanggal pernikahan<input type="date" class="{{ $field }}" name="wedding_date" value="{{ $value('wedding_date', $couple?->wedding_date?->format('Y-m-d')) }}"></label>
    <details @if($retry) open @endif>
        <summary class="cursor-pointer py-3 text-[#D4AF37]">Kutipan dan deskripsi</summary>
        <label>Kutipan atau ayat<textarea class="{{ $field }}" name="quote">{{ $value('quote', $couple?->quote) }}</textarea></label>
        <label>Deskripsi<textarea class="{{ $field }}" name="description">{{ $value('description', $couple?->description) }}</textarea></label>
    </details>
    <button class="{{ $primary }}">Simpan mempelai</button>
</form>
