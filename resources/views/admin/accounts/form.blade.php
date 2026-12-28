@extends('layouts.admin')
@section('title', ($account ? 'Edit ' : 'Tambah ').($staff ? 'staf' : 'pengguna'))
@section('content')
    @php
        $prefix = $staff ? 'admin.admins.' : 'admin.users.';
        $roles = ['admin' => $staff ? 'Admin' : 'Admin (Vendor)', 'editor' => 'Editor'];
        if ($staff) $roles['super_admin'] = 'Super Admin';
        $control = 'w-full min-h-11 rounded-xl bg-[#080508] border-white/30 text-white';
    @endphp
    <x-workspace.panel class="mx-auto max-w-3xl glass-card" :title="($account ? 'Edit ' : 'Tambah ').($staff ? 'staf' : 'pengguna')">
        <x-slot:actions><x-workspace.button variant="secondary" :href="route($prefix.'index')">Kembali</x-workspace.button></x-slot:actions>
        <form method="post" action="{{ $account ? route($prefix.'update', $account) : route($prefix.'store') }}" class="grid gap-5 md:grid-cols-2">
            @csrf
            @if($account) @method('PUT') @endif
            <x-workspace.field name="name" label="Nama lengkap" required>
                <input class="{{ $control }}" id="name" name="name" value="{{ old('name', $account?->name) }}" maxlength="255" required>
            </x-workspace.field>
            <x-workspace.field name="email" label="Email" required>
                <input class="{{ $control }}" id="email" type="email" name="email" value="{{ old('email', $account?->email) }}" maxlength="255" required>
            </x-workspace.field>
            @unless($staff)
                <x-workspace.field name="phone" label="Telepon (opsional)">
                    <input class="{{ $control }}" id="phone" type="tel" name="phone" value="{{ old('phone', $account?->phone) }}" maxlength="20">
                </x-workspace.field>
            @endunless
            <x-workspace.field name="role" label="Peran" required>
                <select class="{{ $control }}" name="role" id="role" required>
                    @if(!isset($roles[old('role', $account?->role ?? 'admin')]))
                        <option selected disabled value="">Pilih peran</option>
                    @endif
                    @foreach($roles as $role => $label)
                        <option value="{{ $role }}" @selected(old('role', $account?->role ?? 'admin') === $role)>{{ $label }}</option>
                    @endforeach
                </select>
            </x-workspace.field>
            <x-workspace.field name="password" :label="$account ? 'Kata sandi baru (kosongkan jika tetap)' : 'Kata sandi'" :required="!$account">
                <input class="{{ $control }}" type="password" autocomplete="new-password" id="password" name="password" minlength="8" @required(!$account)>
            </x-workspace.field>
            <div>
                <input type="hidden" name="is_active" value="0">
                <label class="inline-flex min-h-11 items-center gap-3">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $account?->is_active ?? true))> Akun aktif
                </label>
                @error('is_active')<p role="alert" class="text-rose-200">{{ $message }}</p>@enderror
            </div>
            <div class="md:col-span-2"><x-workspace.button>{{ $account ? 'Simpan perubahan' : 'Buat akun' }}</x-workspace.button></div>
        </form>
    </x-workspace.panel>
@endsection
