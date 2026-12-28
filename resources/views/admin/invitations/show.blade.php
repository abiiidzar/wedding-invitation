@extends(request()->routeIs('workspace.editor') ? 'layouts.workspace' : 'layouts.admin')
@section('title', 'Edit Undangan')
@section(request()->routeIs('workspace.editor') ? 'workspace-content' : 'content')
@php
    $workspaceEditor = request()->routeIs('workspace.editor');
    $contentRoute = auth()->user()->isAdmin() ? 'admin.invitations.' : 'invitations.';
    $previewUrl = route('invitations.preview', $invitation);
    $canEdit = $invitation->canEditContent(auth()->user());
    $sections = $workspaceEditor ? [] : ['settings' => 'Pengaturan Dasar'];
    if ($canEdit) {
        $sections += ['couple' => 'Data Mempelai', 'events' => 'Rangkaian Acara', 'stories' => 'Cerita Cinta',
            'gifts' => 'Hadiah', 'galleries' => 'Galeri Foto', 'musics' => 'Musik'];
    }
    $saved = session('editor.'.$invitation->id);
    $active = $saved['section'] ?? request()->query('section');
    if (!is_string($active) || !isset($sections[$active])) $active = array_key_first($sections);
    $field = 'block mt-1 w-full min-w-0 rounded-xl border border-white/30 bg-[#171117] px-3 py-3 text-sm text-white focus:border-[#D4AF37]';
    $primary = 'rounded-xl bg-[#D4AF37] px-5 py-3 text-black font-semibold disabled:opacity-50';
@endphp
<div class="space-y-5 text-sm [overflow-wrap:anywhere]" x-data="invitationEditor('{{ $active }}')"
     @input="mark($event)" @change="mark($event)" @submit="saving($event)"
     @beforeunload.window="if (dirty.length) { $event.preventDefault(); $event.returnValue = true }">
    @unless($workspaceEditor)
        <h2 class="font-playfair text-2xl">{{ $invitation->title }}</h2>
        <p>Slug: {{ $invitation->slug }} · <a class="underline" href="{{ route('workspace.show', $invitation) }}">Ruang kerja</a></p>
        <x-workspace.form-errors />
    @endunless
    @if($invitation->service_type === 'self_service')
        <p>Buat Sendiri: pelanggan mengedit dan menerbitkan undangan. Template, layanan, pembayaran, kuota dan masa aktif dikelola oleh admin.</p>
    @elseif($invitation->service_type && !$canEdit)
        <p>Konten terkunci. Periksa pemilik, pembayaran, status aktif, masa berlaku dan kuota tamu.</p>
    @elseif($invitation->service_type && !$invitation->published_at)
        @if($invitation->hasOwnerApproval())
            <form method="POST" action="{{ route('invitations.publish', $invitation) }}">
                @csrf
                <button class="{{ $primary }}">Terbitkan undangan yang disetujui</button>
            </form>
        @else
            <p>Menunggu persetujuan pelanggan sebelum terbit. Perubahan isi memerlukan persetujuan baru.</p>
        @endif
    @endif
    @if($invitation->service_type && $invitation->published_at)
        <p>Sudah terbit. Perubahan isi akan mengembalikan undangan ke draf.</p>
    @endif
    <div class="grid gap-5 lg:grid-cols-[11rem_minmax(0,1fr)] xl:grid-cols-[11rem_minmax(0,1fr)_390px] items-start">
        <nav aria-label="Bagian editor" class="lg:sticky lg:top-20 space-y-2">
            <select aria-label="Pilih bagian" class="lg:hidden {{ $field }}" :value="tab" @change="choose($el.value); $el.value = tab">
                @foreach($sections as $key => $label)
                    <option value="{{ $key }}" @selected($active === $key)>{{ $label }}</option>
                @endforeach
            </select>
            @foreach($sections as $key => $label)
                <button class="hidden lg:block w-full text-left rounded-lg px-3 py-3 hover:bg-white/5"
                        :aria-current="tab === '{{ $key }}' ? 'page' : null" :class="tab === '{{ $key }}' && 'text-[#D4AF37] bg-white/10'"
                        @click="choose('{{ $key }}')">{{ $label }}</button>
            @endforeach
            <a class="inline-block py-3 text-[#D4AF37] underline" href="{{ $previewUrl }}" target="_blank" rel="noopener">Pratinjau layar penuh</a>
            <button class="block py-3 text-left" @click="visible = true; $refs.sizes.showModal()">Ponsel / desktop</button>
            <p role="status" x-show="dirty.length" style="display:none">Ada perubahan belum disimpan.</p>
        </nav>
        <div class="glass-card rounded-2xl p-4 sm:p-6 min-w-0">
            @foreach($sections as $section => $label)
                @php
                    $retry = $errors->any() && ($saved['section'] ?? null) === $section;
                    $value = fn ($key, $default = null) => $retry ? old($key, $default) : $default;
                @endphp
                <section x-show="tab === '{{ $section }}'" @if($active !== $section) style="display:none" @endif>
                    <h2 class="font-playfair text-xl mb-4">{{ $label }}</h2>
                    @if(in_array($section, ['events', 'stories', 'gifts']))
                        @include('admin.invitations.editor.entries')
                    @else
                        @include('admin.invitations.editor.'.$section)
                    @endif
                </section>
            @endforeach
        </div>
        @include('admin.invitations.editor.preview')
    </div>
</div>
<script>
function invitationEditor(tab) {
    return {
        tab, dirty: [], visible: false,
        mark(event) {
            const form = event.target.form
            if (form && !this.dirty.includes(form)) this.dirty.push(form)
        },
        choose(next) {
            if (next === this.tab || (this.dirty.length && !confirm('Perubahan belum disimpan. Tetap pindah bagian?'))) return
            this.tab = next
            const url = new URL(location.href)
            url.searchParams.set('section', next)
            history.replaceState(history.state, '', url)
        },
        saving(event) {
            if (event.defaultPrevented) return
            if (this.dirty.some(form => form !== event.target) && !confirm('Perubahan di formulir lain akan hilang. Lanjutkan?')) {
                event.preventDefault()
                return
            }
            this.dirty = []
        },
    }
}
</script>
@endsection
