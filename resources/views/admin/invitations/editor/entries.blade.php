@php
    $noun = ['events' => 'acara', 'stories' => 'cerita', 'gifts' => 'rekening'][$section];
    $prefix = $contentRoute.$section.'.';
@endphp
@foreach([...$invitation->$section, null] as $item)
    @php
        $failed = $retry && $saved['row'] === $item?->id;
        $input = fn ($key, $default = null) => $failed ? old($key, $default) : $default;
    @endphp
    <details class="border-t border-white/15" @if($failed || (!$item && $loop->first)) open @endif>
        <summary class="cursor-pointer py-4 text-[#D4AF37]">
            @if(!$item)
                Tambah {{ $noun }}
            @elseif($section === 'events')
                {{ $item->name }} · {{ $item->date->format('d/m/Y') }} · {{ $item->formatted_time }} · {{ $item->location }}
            @elseif($section === 'stories')
                {{ $item->title }} · {{ $item->date?->format('d/m/Y') }}
            @else
                {{ $item->bank_name }} · {{ $item->account_number }} · {{ $item->account_holder }}
            @endif
        </summary>
        <form class="grid gap-4 mb-3" method="POST" action="{{ $item ? route($prefix.'update', [$invitation, $item]) : route($prefix.'store', $invitation) }}"
              @if($section === 'events') x-data="eventMapLookup(@js(route('workspace.map-details', $invitation)), @js(route('workspace.places', $invitation)), @js($input('latitude', $item?->latitude)), @js($input('longitude', $item?->longitude)))" @submit="cancelLookup()" @endif>
            @csrf
            @if($item)
                @method('PUT')
            @endif
            @include('admin.invitations.editor.'.$section)
            <button class="{{ $primary }} justify-self-start">Simpan {{ $noun }}</button>
        </form>
        @if($item)
            <form method="POST" action="{{ route($prefix.'destroy', [$invitation, $item]) }}" onsubmit="return confirm('Hapus {{ $noun }} ini?')">
                @csrf
                @method('DELETE')
                <button class="py-3 text-red-300">Hapus {{ $noun }}</button>
            </form>
        @endif
    </details>
@endforeach
