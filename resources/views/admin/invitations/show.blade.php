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
        if ($invitation->canChooseColor(auth()->user())) {
            $sections['colors'] = 'Warna undangan';
        }
    }
    $saved = session('editor.'.$invitation->id);
    $active = $saved['section'] ?? request()->query('section');
    if (!is_string($active) || !isset($sections[$active])) $active = array_key_first($sections);
    $field = 'block mt-1 w-full min-w-0 rounded-xl border border-white/30 bg-[#171117] px-3 py-3 text-sm text-white focus:border-[#D4AF37]';
    $primary = 'panel-primary px-5 py-3 font-semibold';
@endphp
<div class="space-y-5 text-sm [overflow-wrap:anywhere]" x-data="invitationEditor('{{ $active }}'@if(isset($sections['colors'])), @js($invitation->colorVariant())@endif)"
     @input="mark($event)" @change="mark($event)" @submit="saving($event)"
     @beforeunload.window="if (dirty.length) { $event.preventDefault(); $event.returnValue = true }">
    @unless($workspaceEditor)
        <h2 class="font-playfair text-2xl">{{ $invitation->title }}</h2>
        <p>Slug: {{ $invitation->slug }} · <a class="underline" href="{{ route('workspace.show', $invitation) }}">Ruang kerja</a></p>
        <x-workspace.form-errors />
        @if($invitation->service_type && $invitation->user?->isCustomer())
            @if(!$invitation->readyForAccess())
                <p>Pengiriman akses terkunci. Periksa status aktif, tema, paket, pembayaran, masa berlaku dan kuota.</p>
            @elseif(!$invitation->user->isActive() && $invitation->user->email_verified_at)
                <p>Akun dinonaktifkan. Hubungi super admin.</p>
            @else
                <form method="POST" action="{{ route('admin.invitations.access', $invitation) }}" class="flex flex-wrap items-center gap-3">
                    @csrf
                    <x-workspace.button variant="secondary">{{ $invitation->user->isActive() ? 'Kirim tautan ruang kerja' : 'Kirim tautan aktivasi' }}</x-workspace.button>
                    <span>{{ $invitation->user->email }}</span>
                </form>
            @endif
        @endif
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
            <a class="inline-block py-3 text-[#D4AF37] underline" href="{{ $previewUrl }}" :href="variant ? '{{ $previewUrl }}?variant=' + variant : '{{ $previewUrl }}'" target="_blank" rel="noopener">Pratinjau layar penuh</a>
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
function invitationEditor(tab, variant) {
    return {
        tab, variant, dirty: [], visible: false,
        paint(frame) {
            const root = frame.contentDocument?.documentElement
            if (this.variant && root?.hasAttribute('data-variant')) root.dataset.variant = this.variant
        },
        changeColor(value) {
            this.variant = value
            this.$root.querySelectorAll('iframe[data-preview]').forEach(frame => this.paint(frame))
        },
        mark(event) {
            const form = event.target.form
            if (event.target.name === 'variant' && event.target.defaultChecked) {
                this.dirty = this.dirty.filter(item => item !== form)
                return
            }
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

function eventMapLookup(endpoint, placesEndpoint, lat, lon) {
    let timer, controller, revision = 0, applying = false
    const touched = {}, generated = {}
    const fields = ['location', 'location_detail']
    return {
        loading: false, message: '', picker: false, query: '', results: [], settingLink: false,
        point: [lat, lon].every((v, i) => v != null && v !== '' && Math.abs(Number(v)) <= (i ? 180 : 90)) ? [Number(lat), Number(lon)] : null,
        edited(field) {
            if (!applying) touched[field] = true
        },
        cancelLookup() {
            clearTimeout(timer)
            controller?.abort()
            revision++
            this.loading = false
        },
        destroy() { this.cancelLookup() },
        resetSource() {
            this.cancelLookup()
            this.message = ''
            this.results = []
            // Drop only our own uncorrected values when their source link changes.
            for (const field of fields) {
                if (!touched[field] && this.$refs[field].value === generated[field]) this.setField(field, '')
                delete generated[field]
            }
        },
        scheduleLookup() {
            this.resetSource()
            this.point = null
            if (this.$refs.mapsUrl.value.trim()) timer = setTimeout(() => this.lookup(), 500)
        },
        locate() {
            this.cancelLookup()
            const current = revision
            const unavailable = () => {
                if (current === revision) this.message = 'Lokasi perangkat tidak tersedia. Pilih titik di peta atau isi manual.'
            }
            if (!navigator.geolocation) return unavailable()
            this.message = 'Menunggu lokasi perangkat...'
            navigator.geolocation.getCurrentPosition(({ coords }) => {
                if (current === revision) this.selectPoint([coords.latitude, coords.longitude])
            }, unavailable, { timeout: 10000, enableHighAccuracy: true })
        },
        searchPlaces() {
            if (this.loading || this.query.trim().length < 3) return
            this.results = []
            return this.lookup({ query: this.query.trim() })
        },
        selectPoint(coords, place) {
            this.resetSource()
            this.point = coords.map(v => Number(v.toFixed(6)))
            this.settingLink = true
            try {
                this.setField('mapsUrl', 'https://www.google.com/maps?q=' + this.point.map(v => v.toFixed(6)).join(','))
            } finally { this.settingLink = false }
            if (place) return this.fillDetails(place)
            return this.lookup({ lat: this.point[0], lon: this.point[1] })
        },
        fillDetails(data) {
            let filled = 0
            for (const field of fields) {
                if (!touched[field] && !this.$refs[field].value.trim() && typeof data[field] === 'string' && data[field].trim()) {
                    generated[field] = data[field]
                    this.setField(field, data[field])
                    filled++
                }
            }
            this.message = filled
                ? 'Periksa nama tempat dan alamat sebelum menyimpan. Alamat dari pin bisa merujuk ke tempat terdekat.'
                : 'Tidak ada kolom yang diisi otomatis. Isian Anda tetap dipertahankan; lengkapi manual bila perlu.'
        },
        setField(field, value) {
            applying = true
            try {
                this.$refs[field].value = value
                this.$refs[field].dispatchEvent(new Event('input', { bubbles: true }))
            } finally { applying = false }
        },
        async lookup(params = null) {
            this.cancelLookup()
            const current = revision, url = this.$refs.mapsUrl.value.trim()
            if (!params && !url) { this.message = ''; return }
            this.loading = true
            this.message = 'Membaca detail lokasi...'
            controller = new AbortController()
            try {
                const response = await fetch(params ? placesEndpoint : endpoint, {
                    method: 'POST', credentials: 'same-origin', signal: controller.signal,
                    headers: { 'Content-Type': 'application/json', Accept: 'application/json',
                        'X-CSRF-TOKEN': this.$refs.mapsUrl.form.elements._token.value },
                    body: JSON.stringify(params ?? { url }),
                })
                if (current !== revision || url !== this.$refs.mapsUrl.value.trim()) return
                if (!response.ok) {
                    this.message = response.status === 429
                        ? 'Terlalu sering meminta detail lokasi. Tunggu sebentar atau isi lokasi manual.'
                        : params ? 'Pencarian lokasi gagal. Coba lagi atau isi manual.'
                        : 'Detail belum dapat dibaca. Tautan tetap ada; isi lokasi dan alamat manual.'
                    return
                }
                const data = await response.json()
                if (current !== revision || url !== this.$refs.mapsUrl.value.trim()) return
                if (params?.query) {
                    this.results = data
                    this.message = data.length ? 'Pilih salah satu hasil pencarian.' : 'Tempat tidak ditemukan. Coba alamat lain.'
                } else {
                    this.fillDetails(params ? data[0] ?? {} : data)
                }
            } catch (error) {
                if (current === revision && error.name !== 'AbortError') {
                    this.message = 'Detail belum dapat dibaca. Tautan tetap ada; isi lokasi dan alamat manual.'
                }
            } finally {
                if (current === revision) this.loading = false
            }
        },
    }
}
</script>
@endsection
