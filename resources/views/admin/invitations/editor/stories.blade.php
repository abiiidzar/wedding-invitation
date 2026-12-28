<label>Judul<input class="{{ $field }}" name="title" value="{{ $input('title', $item?->title) }}" required></label>
<label>Cerita<textarea rows="4" class="{{ $field }}" name="description" required>{{ $input('description', $item?->description) }}</textarea></label>
<label>Jenis momen
    <select name="type" class="{{ $field }}">
        @foreach(['meeting' => 'Pertemuan', 'dating' => 'Pacaran', 'proposal' => 'Lamaran', 'engagement' => 'Tunangan', 'prewedding' => 'Prewedding', 'other' => 'Lainnya'] as $type => $caption)
            <option value="{{ $type }}" @selected($input('type', $item?->type) === $type)>{{ $caption }}</option>
        @endforeach
    </select>
</label>
<details @if($failed) open @endif>
    <summary class="cursor-pointer py-3">Tanggal, lokasi dan foto</summary>
    <label>Tanggal<input class="{{ $field }}" type="date" name="date" value="{{ $input('date', $item?->date?->format('Y-m-d')) }}"></label>
    <label>Lokasi<input class="{{ $field }}" name="location" value="{{ $input('location', $item?->location) }}"></label>
    @if($item?->photo)
        <img src="{{ $item->photo_url }}" alt="Foto cerita" class="w-20 rounded-lg my-2">
    @endif
    @if(!$item?->photo || str_starts_with($item->photo, 'http'))
        <label>Tautan foto<input class="{{ $field }}" type="url" name="photo" value="{{ $input('photo', $item?->photo) }}"></label>
    @endif
</details>
