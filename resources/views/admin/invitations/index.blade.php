@extends('layouts.admin')
@section('title', 'Kelola Undangan')
@section('content')
    <div class="space-y-5">
        <header class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="font-playfair text-2xl">Daftar Undangan</h1>
                <p class="mt-1 text-sm text-white/75">Buka ruang kerja untuk mengelola konten, tamu, dan respons.</p>
            </div>
            <x-workspace.button :href="route('admin.invitations.create')">Buat Undangan</x-workspace.button>
        </header>
        @if($invitations->isEmpty())
            <x-workspace.empty-state title="Belum ada undangan dibuat." description="Undangan yang Anda kelola akan tampil di sini." />
        @else
            <x-workspace.table label="Daftar undangan">
                <thead><tr><th>Judul Undangan</th><th>Tema</th><th>Pemilik</th><th>Status</th><th>Tindakan</th></tr></thead>
                <tbody>
                    @foreach($invitations as $invitation)
                        <tr>
                            <td><p class="font-medium text-white">{{ $invitation->title }}</p><p class="text-xs text-white/70">/invitation/{{ $invitation->slug }}</p></td>
                            <td data-label="Tema:">{{ $invitation->theme?->name ?? 'Tidak tersedia' }}</td>
                            <td data-label="Pemilik:">{{ $invitation->user?->name ?? 'Belum ditetapkan' }}</td>
                            <td><x-workspace.status :label="$invitation->is_active ? 'Aktif' : 'Nonaktif'" :tone="$invitation->is_active ? 'success' : 'warning'" /></td>
                            <td>
                                <div class="flex flex-wrap gap-2">
                                    <x-workspace.button :href="route('workspace.show', $invitation)">Ruang kerja</x-workspace.button>
                                    <x-workspace.button variant="secondary" :href="route('admin.invitations.show', $invitation)">Detail</x-workspace.button>
                                    <x-workspace.button variant="secondary" :href="route('admin.invitations.edit', $invitation)">Edit pesanan</x-workspace.button>
                                    @if(auth()->user()->isSuperAdmin() || $invitation->user_id === auth()->id())
                                        <form method="post" action="{{ route('admin.invitations.destroy', $invitation) }}" onsubmit="return confirm('Hapus undangan ini beserta data terkait secara permanen?')">
                                            @csrf @method('DELETE')
                                            <x-workspace.button variant="danger">Hapus</x-workspace.button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-workspace.table>
        @endif
        {{ $invitations->links() }}
    </div>
@endsection
