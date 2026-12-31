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
<input type="hidden" name="latitude" value="{{ $input('latitude', $item?->latitude) }}" :value="point?.[0] ?? ''">
<input type="hidden" name="longitude" value="{{ $input('longitude', $item?->longitude) }}" :value="point?.[1] ?? ''">
<div class="grid gap-3 min-w-0">
    <button type="button" class="panel-secondary min-h-11 px-4 py-2 justify-self-start" @click="picker = !picker"
        :aria-expanded="picker" aria-controls="picker-{{ $item?->id ?? 'new' }}"
        x-text="picker ? 'Tutup peta' : (point ? 'Ubah titik di peta' : 'Pilih titik di peta')">Pilih titik di peta</button>
    <div id="picker-{{ $item?->id ?? 'new' }}" class="grid gap-3 min-w-0" x-show="picker" style="display:none">
        <label>Cari nama tempat atau alamat
            <input class="{{ $field }}" type="search" maxlength="180" x-model="query" @input="results = []; cancelLookup(); message = ''" @keydown.enter.prevent="searchPlaces()">
        </label>
        <div class="flex flex-wrap gap-2">
            <button type="button" class="panel-secondary min-h-11 px-4 py-2" @click="searchPlaces()" :disabled="loading || query.trim().length < 3">Cari</button>
            <button type="button" class="panel-secondary min-h-11 px-4 py-2" @click="locate()">Gunakan lokasi saya</button>
        </div>
        <template x-for="(place, index) in results" :key="index">
            <button type="button" class="text-left min-h-11 underline" x-text="place.location_detail" @click="selectPoint([place.lat, place.lon], place)"></button>
        </template>
        <p>Klik peta, geser pin, atau pilih hasil pencarian. Titik yang dipilih mengganti tautan navigasi.</p>
        <template x-if="picker"><x-front.event-pin :editable="true" class="h-72 rounded-xl" /></template>
        <p x-show="point" x-text="point ? 'Titik terpilih: ' + point.join(', ') : ''"></p>
        <p class="text-white/75">Pencarian dan titik yang dipilih dikirim ke layanan lokasi untuk mencari alamat terdekat. Data &copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener" class="underline">OpenStreetMap</a>.</p>
    </div>
</div>
<label>Tautan Google Maps<input class="{{ $field }}" type="url" maxlength="4096" name="maps_url" x-ref="mapsUrl" @input="if (!settingLink) scheduleLookup()"
    value="{{ $input('maps_url', $item?->maps_url) }}" aria-describedby="map-help-{{ $item?->id ?? 'new' }} map-status-{{ $item?->id ?? 'new' }}"></label>
<p id="map-help-{{ $item?->id ?? 'new' }}" class="text-white/75">Tempel tautan untuk mencoba mengisi nama tempat dan alamat. Isian yang sudah Anda isi tidak ditimpa. Periksa hasil sebelum menyimpan.</p>
<div class="flex flex-wrap items-center gap-3">
    <button type="button" class="panel-secondary min-h-11 px-4 py-2" @click="lookup()" :disabled="loading || !$refs.mapsUrl.value.trim()">Baca ulang tautan</button>
    <p id="map-status-{{ $item?->id ?? 'new' }}" role="status" aria-live="polite" class="text-white/80" x-text="message"></p>
</div>
<label>Nama tempat<input class="{{ $field }}" name="location" x-ref="location" @input="edited('location')" value="{{ $input('location', $item?->location) }}" required></label>
<label>Alamat lengkap<textarea class="{{ $field }}" name="location_detail" x-ref="location_detail" @input="edited('location_detail')">{{ $input('location_detail', $item?->location_detail) }}</textarea></label>
