<label>Nama acara<input class="{{ $field }}" name="name" value="{{ $input('name', $item?->name) }}" required></label>
<label>Jenis acara
    <select name="type" class="{{ $field }}">
        @foreach(['akad' => 'Akad', 'resepsi' => 'Resepsi', 'ngunduh_mantu' => 'Ngunduh mantu', 'other' => 'Lainnya'] as $type => $caption)
            <option value="{{ $type }}" @selected($input('type', $item?->type) === $type)>{{ $caption }}</option>
        @endforeach
    </select>
</label>
<label>Tanggal<input class="{{ $field }}" type="date" name="date" value="{{ $input('date', $item?->date?->format('Y-m-d')) }}" required></label>
<div class="grid sm:grid-cols-2 gap-3">
    <label>Mulai<input class="{{ $field }}" type="time" name="time_start" value="{{ $input('time_start', $item?->time_start?->format('H:i')) }}" required></label>
    <label>Selesai (opsional)<input class="{{ $field }}" type="time" name="time_end" value="{{ $input('time_end', $item?->time_end?->format('H:i')) }}"></label>
</div>
<label>Lokasi<input class="{{ $field }}" name="location" value="{{ $input('location', $item?->location) }}" required></label>
<label>Alamat lengkap<textarea class="{{ $field }}" name="location_detail">{{ $input('location_detail', $item?->location_detail) }}</textarea></label>
<label>Tautan peta<input class="{{ $field }}" type="url" name="maps_url" value="{{ $input('maps_url', $item?->maps_url) }}"></label>
