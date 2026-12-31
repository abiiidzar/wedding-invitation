@props(['point' => null, 'editable' => false])
<div x-data="eventPin(@js($point), @js($editable))">
    <div x-ref="canvas" x-show="!failed" data-tiles="{{ config('services.maps.tiles') }}"
         role="region" aria-label="{{ $editable ? 'Pilih titik acara' : 'Peta lokasi acara' }}" {{ $attributes }}></div>
    <p role="status" x-cloak x-show="failed" x-text="failed ? 'Peta belum bisa dimuat.' : ''"></p>
</div>
