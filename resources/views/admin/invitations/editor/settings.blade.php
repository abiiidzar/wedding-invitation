<form method="POST" action="{{ route('admin.invitations.update', $invitation) }}" class="grid gap-4 md:grid-cols-2">
    @csrf
    @method('PUT')
    <label class="md:col-span-2">Judul Undangan
        <input name="title" value="{{ $saved ? $invitation->title : old('title', $invitation->title) }}" class="{{ $field }}" required>
    </label>
    <label>Tema Undangan
        <select name="theme_id" class="{{ $field }}" required>
            @include('admin.invitations.theme-options')
        </select>
    </label>
    <label>Kapasitas Tamu
        <input type="number" name="max_guests" value="{{ old('max_guests', $invitation->max_guests) }}" class="{{ $field }}" required>
    </label>
    @include('admin.invitations.order-fields')
    <input type="hidden" name="is_active" value="0">
    <label class="py-3"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $invitation->is_active))> Aktifkan pesanan</label>
    <button class="{{ $primary }}">Simpan Pengaturan</button>
</form>
