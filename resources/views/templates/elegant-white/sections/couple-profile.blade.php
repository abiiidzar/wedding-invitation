<section id="couple" class="letter-couple" aria-label="Mempelai">
    @foreach (['groom' => 'Putra dari', 'bride' => 'Putri dari'] as $role => $label)
        @php
            $name = filled($couple->{$role.'_name'}) ? trim($couple->{$role.'_name'}) : ($role === 'groom' ? $groom : $bride);
            $parents = $couple->{$role.'_parents'};
        @endphp
        @continue($name === '')
        <article class="letter-profile" aria-labelledby="{{ $role }}-name">
            @if (filled($couple->{$role.'_photo'}))
                <img src="{{ $couple->{$role.'_photo_url'} }}" alt="Foto {{ $name }}" loading="lazy" decoding="async"
                     x-init="if ($el.complete && !$el.naturalWidth) $el.remove()" x-on:error="$el.remove()">
            @endif
            <div>
                <h2 id="{{ $role }}-name" dir="auto">{{ $name }}</h2>
                @if (filled($parents))
                    <p><span>{{ $label }}</span> <bdi>{{ $parents }}</bdi></p>
                @endif
            </div>
        </article>
    @endforeach
</section>
