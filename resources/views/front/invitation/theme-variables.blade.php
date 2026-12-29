@if(isset($demoSlug))
    <link rel="stylesheet" href="{{ asset('catalog/colors.css') }}">
    <script defer src="{{ asset('catalog/colors.js') }}"></script>
@endif
@if($invitation->theme && $invitation->colorOptions())
    <style>
        :where(html) {
            @foreach($invitation->theme->css_variables as $property => $value)
                @php $pattern = $property === '--font-display' ? '/^[a-zA-Z0-9 ,_-]+$/D' : '/^#(?:[a-fA-F0-9]{3}|[a-fA-F0-9]{6})$/D'; @endphp
                @if(is_string($value) && preg_match($pattern, $value))
                    {{ $property }}: {{ $value }};
                @endif
            @endforeach
        }
    </style>
@endif
