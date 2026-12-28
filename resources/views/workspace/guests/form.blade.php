<x-workspace.panel :title="$editing ? 'Edit tamu' : 'Tambah tamu'">
    <form id="guest-form" method="post" class="grid scroll-mt-24 gap-4 sm:grid-cols-2"
          action="{{ $editing ? route('workspace.guests.update', ['guest' => $editing] + $params) : route('workspace.guests.store', $params) }}">
        @csrf
        @if($editing) @method('PUT') @endif
        <x-workspace.field name="name" label="Nama lengkap" required>
            <input id="name" name="name" class="{{ $control }}" maxlength="255" required value="{{ old('name', $editing?->name) }}">
        </x-workspace.field>
        <x-workspace.field name="phone" label="WhatsApp (opsional)">
            <input id="phone" name="phone" class="{{ $control }}" type="tel" maxlength="20" value="{{ old('phone', $editing?->phone) }}">
        </x-workspace.field>
        <x-workspace.field name="category" label="Kategori">
            <select id="category" name="category" class="{{ $control }}">
                @foreach($categories as $value => $text)
                    <option value="{{ $value }}" @selected(old('category', $editing?->category ?? 'teman') === $value)>{{ $text }}</option>
                @endforeach
            </select>
        </x-workspace.field>
        <x-workspace.field name="address" label="Alamat (opsional)">
            <textarea id="address" name="address" rows="2" maxlength="500" class="{{ $control }}">{{ old('address', $editing?->address) }}</textarea>
        </x-workspace.field>
        <div class="flex flex-wrap gap-2 sm:col-span-2">
            <x-workspace.button>Simpan</x-workspace.button>
            @if(!$editing && $remaining > 1)<x-workspace.button name="again" value="1" variant="secondary">Simpan &amp; Tambah Lagi</x-workspace.button>@endif
            <x-workspace.button :href="route('workspace.guests.index', $params)" variant="secondary">Batal</x-workspace.button>
        </div>
    </form>
</x-workspace.panel>
