<aside @if($mode === 'demo') data-demo-links @endif class="mx-auto max-w-lg px-6 py-6 text-center text-base" aria-label="{{ $mode === 'demo' ? 'Demo undangan' : 'Pratinjau pribadi' }}">
    @if ($mode === 'demo')
        <p class="mb-2 text-sm leading-relaxed">Kami bisa menambahkan lagu pilihan Anda ke undangan. Sampaikan judul lagu dan nama penyanyi kepada admin saat memesan lewat WhatsApp.</p>
        <details>
            <summary class="cursor-pointer py-3 font-semibold underline underline-offset-4">Pilih layanan untuk tema ini</summary>
            @foreach (config('catalog.services') as $value => [$label, $description])
                <a class="block py-3 text-left" href="{{ isset($demoSlug) ? route('catalog.services', ['slug' => $demoSlug, 'service_type' => $value] + $filters) : route('catalog.index') }}">
                    <strong class="block underline underline-offset-4">{{ $label }}</strong>{{ $description }}
                </a>
            @endforeach
        </details>
        <a class="inline-block py-3 underline underline-offset-4" href="{{ route('catalog.index', $filters ?? []) }}#tema-{{ $demoSlug ?? '' }}">Kembali ke katalog</a>
    @else
        <strong>Pratinjau pribadi</strong>
        @if (!$invitation->couple || !$mainEvent)
            <p>Belum diisi: {{ collect(['data mempelai' => !$invitation->couple, 'jadwal acara' => !$mainEvent])->filter()->keys()->join(' dan ') }}.</p>
        @endif
        @if(auth()->user()?->isCustomer())
            <a class="inline-block py-3 underline underline-offset-4" href="{{ route('dashboard') }}">Kembali ke dashboard</a>
        @else
            <a x-show="window.self === window.top" class="inline-block py-3 underline underline-offset-4" href="{{ route('admin.invitations.show', $invitation) }}">Kembali ke editor</a>
        @endif
    @endif
</aside>
