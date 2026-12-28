@props(['invitation', 'active'])

<nav aria-label="Ruang kerja undangan" class="-mx-1 flex flex-wrap gap-1 border-b border-[#D4AF37]/10 px-1">
    @php
        $items = ['overview' => ['Ringkasan', route('workspace.show', $invitation)]];
        if ($invitation->canEditContent(auth()->user())) {
            $items['editor'] = ['Edit Undangan', route('workspace.editor', $invitation)];
        }
        $items['guests'] = ['Daftar Tamu', route('workspace.guests.index', $invitation)];
        $items['share'] = ['Bagikan Undangan', route('workspace.guests.share', $invitation)];
        $items['responses'] = ['RSVP dan Ucapan', route('workspace.responses', $invitation)];
        if (request()->routeIs('workspace.guests.share')) {
            $active = 'share';
        }
    @endphp
    @foreach ($items as $key => [$label, $href])
        <a href="{{ $href }}" @if($active === $key) aria-current="page" @endif
            class="inline-flex min-h-11 shrink-0 items-center border-b-2 px-3 text-sm font-medium focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-[#D4AF37] {{ $active === $key ? 'border-[#D4AF37] text-[#D4AF37]' : 'border-transparent text-white/70 hover:text-white' }}">
            {{ $label }}
        </a>
    @endforeach
</nav>
