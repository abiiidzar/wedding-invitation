@extends('layouts.admin')
@section('title', 'Kelola Tamu')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between flex-wrap gap-4">
        <div>
            <h2 class="font-playfair text-2xl text-white">Daftar Tamu</h2>
            <p class="text-white/40 text-sm mt-1">Kelola data tamu undangan dan generate link unik.</p>
        </div>
        <a href="{{ route('admin.guests.create') }}" class="px-5 py-2.5 rounded-xl font-poppins font-semibold text-sm tracking-wider transition-all duration-300 hover:opacity-90 flex items-center gap-2" style="background: linear-gradient(135deg, #D4AF37, #A8881A); color: #000;">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Tamu
        </a>
    </div>

    <!-- Filter & Table Card -->
    <div class="glass-card rounded-2xl overflow-hidden">
        <!-- Filter -->
        <div class="p-4 border-b border-[#D4AF37]/10 flex items-center gap-4">
            <form method="GET" action="{{ route('admin.guests.index') }}" class="flex items-center gap-3 w-full md:w-auto">
                <select name="invitation_id" class="bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50 transition-colors">
                    <option value="">Semua Undangan</option>
                    @foreach($invitations as $inv)
                        <option value="{{ $inv->id }}" class="bg-[#080508]" @selected(request('invitation_id') == $inv->id)>{{ $inv->title }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 rounded-xl text-sm text-[#D4AF37] border border-[#D4AF37]/30 hover:bg-[#D4AF37]/10 transition-colors">
                    Filter
                </button>
            </form>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="border-b border-[#D4AF37]/10">
                    <tr>
                        <th class="p-4 text-white/40 text-xs uppercase tracking-wider font-medium">Nama Tamu</th>
                        <th class="p-4 text-white/40 text-xs uppercase tracking-wider font-medium">Kategori</th>
                        <th class="p-4 text-white/40 text-xs uppercase tracking-wider font-medium">Undangan</th>
                        <th class="p-4 text-white/40 text-xs uppercase tracking-wider font-medium">Status</th>
                        <th class="p-4 text-white/40 text-xs uppercase tracking-wider font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D4AF37]/5">
                    @forelse($guests as $guest)
                    <tr class="hover:bg-white/5 transition-colors">
                        <td class="p-4">
                            <p class="text-white font-medium text-sm">{{ $guest->name }}</p>
                            <p class="text-white/30 text-xs">{{ $guest->phone ?? 'No Phone' }}</p>
                        </td>
                        <td class="p-4">
                            <span class="text-white/60 text-sm capitalize">{{ $guest->category }}</span>
                        </td>
                        <td class="p-4">
                            <span class="text-white/60 text-sm">{{ $guest->invitation->title }}</span>
                        </td>
                        <td class="p-4">
                            @php
                                $statusColors = [
                                    'unopened' => 'bg-gray-500/10 text-gray-400 border-gray-500/20',
                                    'opened' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                                    'rsvped' => 'bg-green-500/10 text-green-400 border-green-500/20',
                                    'checked_in' => 'bg-purple-500/10 text-purple-400 border-purple-500/20'
                                ];
                            @endphp
                            <span class="px-2.5 py-1 text-[10px] rounded-full border {{ $statusColors[$guest->status] ?? $statusColors['unopened'] }} uppercase tracking-wider">
                                {{ $guest->status_label }}
                            </span>
                        </td>
                        <td class="p-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.guests.show', $guest) }}" class="p-2 rounded-lg text-white/40 hover:bg-[#D4AF37]/10 hover:text-[#D4AF37] transition-colors" title="Lihat Detail">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                </a>
                                <a href="{{ route('admin.guests.edit', $guest) }}" class="p-2 rounded-lg text-white/40 hover:bg-blue-500/10 hover:text-blue-400 transition-colors" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                <form action="{{ route('admin.guests.destroy', $guest) }}" method="POST" onsubmit="return confirm('Hapus tamu ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 rounded-lg text-white/40 hover:bg-red-500/10 hover:text-red-400 transition-colors" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-white/30 text-sm">Belum ada data tamu.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-[#D4AF37]/10">
            {{ $guests->links() }}
        </div>
    </div>
</div>
@endsection
