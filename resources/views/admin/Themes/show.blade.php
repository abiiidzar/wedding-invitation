@extends('layouts.admin')
@section('title', 'Detail tema')
@section('content')
    <x-workspace.panel class="mx-auto max-w-3xl" :title="$theme->name" :description="$theme->slug">
        <x-slot:actions><x-workspace.status :label="$theme->is_active ? 'Aktif' : 'Nonaktif'" :tone="$theme->is_active ? 'success' : 'warning'" /></x-slot:actions>
        <p>Font: {{ $theme->font_family ?: 'Belum diatur' }}</p>
        <p class="mt-2 text-white/75">Warna utama: {{ $theme->primary_color ?: 'Belum diatur' }}</p>
        <div class="mt-5 flex flex-wrap gap-2">
            <x-workspace.button :href="route('admin.themes.edit', $theme)">Edit tema</x-workspace.button>
            <x-workspace.button variant="secondary" :href="route('admin.themes.index')">Kembali</x-workspace.button>
        </div>
    </x-workspace.panel>
@endsection
