@if ($sections['rsvp'])
    <section id="rsvp" class="{{ $partClass }}" aria-labelledby="rsvp-title">
        <h2 id="rsvp-title" class="{{ $headingClass }}">Konfirmasi kehadiran</h2>
        <p>Contoh jawaban: Hadir, 2 orang.</p>
        <p class="mt-2 text-sm">Konfirmasi hanya dapat dikirim melalui tautan tamu.</p>
    </section>
@endif
@if ($sections['wishes'])
    <section id="wishes" class="{{ $partClass }}" aria-labelledby="wishes-title">
        <h2 id="wishes-title" class="{{ $headingClass }}">Ucapan dan doa</h2>
        <blockquote>Semoga rumah kalian selalu penuh tawa dan cerita baik.</blockquote>
        <p class="mt-2 text-sm">Contoh ucapan. Hanya tamu yang dapat mengirim ucapan dan memberi tanda suka.</p>
    </section>
@endif
