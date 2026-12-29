@if($colors)
    <div data-color-picker role="radiogroup" aria-label="Warna {{ $slug }}">
        <span aria-live="polite">{{ $colors[$variant][0] }}</span>
        <div>
            @foreach($colors as $key => [$label, $surface, $accent])
                <label title="{{ $label }}">
                    <input type="radio" name="color-{{ $slug }}" value="{{ $key }}" aria-label="{{ $label }}"
                           data-preview-src="{{ asset('themes/'.$slug.'/preview'.($loop->first ? '' : '-'.$key).'.webp') }}"
                           style="--swatch: {{ $surface }}; --detail: {{ $accent }}" @checked($variant === $key)>
                </label>
            @endforeach
        </div>
    </div>
@endif
