@extends('layouts.admin')
@section('title', 'Kelola Tamu')
@section('content')
    <div class="space-y-5">
        <header class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="font-playfair text-2xl">Daftar Tamu</h1>
                <p class="mt-1 text-sm text-white/75">Pilih judul undangan untuk membuka daftar tamu di ruang kerjanya.</p>
            </div>
            <x-workspace.button :href="route('admin.guests.create')">Tambah Tamu</x-workspace.button>
        </header>
        <form action="{{ route('admin.guests.index') }}" method="get" class="flex flex-wrap items-end gap-3">
            <label class="min-w-0 w-full sm:w-80">Undangan
                <select name="invitation_id" class="mt-1 block min-h-11 w-full rounded-xl border-white/30 bg-[#120D11] text-sm text-white">
                    <option value="">Semua Undangan</option>
                    @foreach($invitations as $inv)
                        <option value="{{ $inv->id }}" @selected(request('invitation_id') == $inv->id)>{{ $inv->title }}</option>
                    @endforeach
                </select>
            </label>
            <x-workspace.button variant="secondary">Filter</x-workspace.button>
        </form>
        @if($guests->isEmpty())
            <x-workspace.empty-state title="Belum ada tamu" description="Periksa pilihan undangan atau tambahkan tamu baru." />
        @else
            <x-workspace.table label="Tamu semua undangan dalam akses Anda">
                <thead><tr><th>Tamu</th><th>Kategori</th><th>Undangan</th><th>Status</th><th>Tindakan</th></tr></thead>
                <tbody>
                    @foreach($guests as $guest)
                        <tr>
                            <td>{{ $guest->name }}<span class="block text-white/70">{{ $guest->phone ?: 'Tanpa nomor' }}</span></td>
                            <td data-label="Kategori:">{{ $guest->category_label }}</td>
                            <td data-label="Undangan:"><a class="text-[#F3D878] underline" href="{{ route('workspace.guests.index', $guest->invitation) }}">{{ $guest->invitation->title }}</a></td>
                            <td><x-workspace.status :label="$guest->status_label" /></td>
                            <td>
                                <div class="flex flex-wrap gap-2">
                                    <x-workspace.button variant="secondary" :href="route('admin.guests.show', $guest)">Detail</x-workspace.button>
                                    <x-workspace.button variant="secondary" :href="route('admin.guests.edit', $guest)">Edit</x-workspace.button>
                                    <form method="post" action="{{ route('admin.guests.destroy', $guest) }}" onsubmit="return confirm('Hapus tamu dan RSVP serta nonaktifkan tautannya? Ucapan dan log tetap ada tanpa relasi tamu.')">
                                        @csrf @method('DELETE')
                                        <x-workspace.button variant="danger">Hapus</x-workspace.button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-workspace.table>
        @endif
        {{ $guests->links() }}
    </div>
@endsection
