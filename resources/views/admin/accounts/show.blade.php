@extends('layouts.admin')
@section('title', 'Detail akun')
@section('content')
    @php($prefix = $staff ? 'admin.admins.' : 'admin.users.')
    <x-workspace.panel class="mx-auto max-w-3xl" :title="$account->name" :description="str_replace('_', ' ', $account->role)">
        <x-slot:actions><x-workspace.status :label="$account->is_active ? 'Aktif' : 'Nonaktif'" :tone="$account->is_active ? 'success' : 'warning'" /></x-slot:actions>
        <p>{{ $account->email }}</p>
        @unless($staff)<p class="text-white/75">{{ $account->phone ?: 'Tanpa telepon' }}</p>@endunless
        <div class="mt-5 flex flex-wrap gap-2">
            <x-workspace.button :href="route($prefix.'edit', $account)">Edit akun</x-workspace.button>
            <x-workspace.button variant="secondary" :href="route($prefix.'index')">Kembali</x-workspace.button>
        </div>
    </x-workspace.panel>
@endsection
