@php($suffix = isset($variant) && $variant !== array_key_first($design['colors']) ? '-'.$variant : '')
<img src="{{ asset('themes/'.$design['slug'].'/preview'.$suffix.'.webp') }}" alt="Sampul {{ $design['name'] }}" width="800" height="1000">
<span hidden>Gambar tidak tersedia</span>
