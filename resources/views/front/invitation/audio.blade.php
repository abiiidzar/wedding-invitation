@php
    $track = $invitation->musics->first();
    $volume = $track->pivot->volume ?? null;
@endphp
<audio x-ref="audio" x-init="initMusic($el)" loop @if($publicPlayer && $volume === null)autoplay @endif
       @if($volume !== null) data-volume="{{ $volume }}" @endif
       @if($publicPlayer && $volume !== null) data-autoplay="true" @endif
       data-start="{{ $track->pivot->start_seconds ?? 0 }}" playsinline
       preload="{{ $publicPlayer ? 'auto' : 'none' }}" src="{{ $track->file_url }}"></audio>
