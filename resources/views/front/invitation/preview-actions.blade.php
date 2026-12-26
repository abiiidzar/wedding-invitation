<aside class="mx-auto max-w-lg px-6 py-6 text-center text-base" aria-label="{{ $mode === 'demo' ? 'Demo undangan' : 'Pratinjau pribadi' }}">
    @if ($mode === 'demo')
        <details>
            <summary class="cursor-pointer py-3 font-semibold underline underline-offset-4">Pilih layanan untuk tema ini</summary>
            <fieldset class="mt-3 text-left">
                <legend class="font-medium">Siapa yang akan mengisi undangan?</legend>
                @foreach (['self_service' => ['Buat Sendiri', 'Anda mengisi dan menerbitkan undangan sendiri.'],
                           'full_service' => ['Terima Beres', 'Admin mengisi undangan dan menerbitkannya setelah Anda setujui.']] as $value => [$label, $description])
                    <label class="flex cursor-pointer items-start gap-3 py-3">
                        <input class="mt-1 h-5 w-5 shrink-0" type="radio" name="service_type" value="{{ $value }}">
                        <span><strong class="block">{{ $label }}</strong>{{ $description }}</span>
                    </label>
                @endforeach
            </fieldset>
            <p class="text-sm">Pilihan ini hanya untuk demo. Belum ada pesanan yang dibuat.</p>
        </details>
    @else
        <strong>Pratinjau pribadi</strong>
        @if (!$invitation->couple || !$mainEvent)
            <p>Belum diisi: {{ collect(['data mempelai' => !$invitation->couple, 'jadwal acara' => !$mainEvent])->filter()->keys()->join(' dan ') }}.</p>
        @endif
        <a x-show="window.self === window.top" class="inline-block py-3 underline underline-offset-4" href="{{ route('admin.invitations.show', $invitation) }}">Kembali ke editor</a>
    @endif
</aside>
