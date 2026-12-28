@extends('layouts.admin')
@section('title', $staff ? 'Admin dan staf' : 'Pengguna')
@section('content')
    @php($prefix = $staff ? 'admin.admins.' : 'admin.users.')
    <div class="space-y-5">
        <header class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="font-playfair text-2xl">{{ $staff ? 'Admin dan staf' : 'Pengguna' }}</h1>
                <p class="mt-1 text-sm text-white/75">{{ $staff ? 'Kelola akses tim, termasuk peran super admin.' : 'Daftar akun internal. Akun pelanggan dibuat secara terpisah.' }}</p>
            </div>
            <x-workspace.button :href="route($prefix.'create')">{{ $staff ? 'Tambah staf' : 'Tambah pengguna' }}</x-workspace.button>
        </header>
        @if($accounts->isEmpty())
            <x-workspace.empty-state title="Tidak ada akun di halaman ini" description="Kembali ke halaman pertama atau tambahkan akun." />
        @else
            <x-workspace.table label="Akun internal">
                <thead><tr><th>Nama</th><th>Kontak</th><th>Peran</th><th>Status</th><th>Tindakan</th></tr></thead>
                <tbody>
                    @foreach($accounts as $account)
                        <tr>
                            <td>
                                <a class="gap-3 font-medium text-[#F3D878] hover:underline" href="{{ route($prefix.'show', $account) }}">
                                    @if($account->avatar)
                                        <img class="h-10 w-10 shrink-0 rounded-full object-cover" src="{{ $account->avatar_url }}" alt="">
                                    @endif
                                    <span>{{ $account->name }} <span class="block text-xs text-white/70">ID: {{ $account->id }}</span></span>
                                </a>
                            </td>
                            <td>{{ $account->email }} @unless($staff)<span class="block text-white/70">{{ $account->phone ?: 'Tanpa telepon' }}</span>@endunless</td>
                            <td data-label="Peran:">{{ str_replace('_', ' ', $account->role) }}</td>
                            <td data-label="Status:"><x-workspace.status :label="$account->is_active ? 'Aktif' : 'Nonaktif'" :tone="$account->is_active ? 'success' : 'warning'" /></td>
                            <td>
                                <div class="flex flex-wrap gap-2">
                                    <x-workspace.button variant="secondary" :href="route($prefix.'edit', $account)" aria-label="Edit {{ $account->name }}">Edit</x-workspace.button>
                                    @if(!$staff || auth()->id() !== $account->id)
                                        <form method="post" action="{{ route($prefix.'destroy', $account) }}" onsubmit="return confirm('Hapus akun ' + this.dataset.name + ' secara permanen?')" data-name="{{ $account->name }}">
                                            @csrf @method('DELETE')
                                            <x-workspace.button variant="danger" aria-label="Hapus {{ $account->name }}">Hapus</x-workspace.button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-workspace.table>
        @endif
        {{ $accounts->links() }}
    </div>
@endsection
