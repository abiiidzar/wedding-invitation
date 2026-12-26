<section id="timeline" class="letter-stories" aria-labelledby="timeline-title">
    <h2 id="timeline-title">Cerita Kami</h2>
    <div class="letter-story-list">
        @foreach ($invitation->stories as $story)
            <article class="letter-story">
                @if (filled($story->photo))
                    <img src="{{ $story->photo_url }}" alt="{{ $story->title ?: 'Cerita mempelai' }}" loading="lazy" decoding="async"
                         x-init="if ($el.complete && !$el.naturalWidth) $el.remove()" x-on:error="$el.remove()">
                @endif
                <div class="letter-story-copy">
                    <div class="letter-story-meta">
                        @if ($story->date)
                            <time datetime="{{ $story->date->toDateString() }}">{{ $story->date->copy()->locale('id')->translatedFormat('F Y') }}</time>
                        @endif
                        @if (filled($story->location))
                            <span>{{ $story->location }}</span>
                        @endif
                    </div>
                    <h3>{{ $story->title ?: ($story->type_label ?: 'Sebuah cerita') }}</h3>
                    @if (filled($story->description))
                        <p>{{ $story->description }}</p>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
</section>
