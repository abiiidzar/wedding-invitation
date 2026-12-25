@extends('layouts.admin')
@section('title', 'Kelola User')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-4">
        <div>
            <h2 class="font-playfair text-2xl text-white">Daftar User</h2>
            <p class="text-white/40 text-sm mt-1">Akun pengantin atau vendor yang menggunakan platform.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="px-5 py-2.5 rounded-xl font-poppins font-semibold text-sm tracking-wider transition-all duration-300 hover:opacity-90 flex items-center gap-2" style="background: linear-gradient(135deg, #D4AF37, #A8881A); color: #000;">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah User
        </a>
    </div>

    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="border-b border-[#D4AF37]/10">
                    <tr>
                        <th class="p-4 text-white/40 text-xs uppercase tracking-wider font-medium">Nama User</th>
                        <th class="p-4 text-white/40 text-xs uppercase tracking-wider font-medium">Kontak</th>
                        <th class="p-4 text-white/40 text-xs uppercase tracking-wider font-medium">Role</th>
                        <th class="p-4 text-white/40 text-xs uppercase tracking-wider font-medium">Status</th>
                        <th class="p-4 text-white/40 text-xs uppercase tracking-wider font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D4AF37]/5">
                    @forelse($users as $user)
                    <tr class="hover:bg-white/5 transition-colors">
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ $user->avatar_url }}" alt="Avatar" class="w-10 h-10 rounded-full object-cover border border-[#D4AF37]/30">
                                <div>
                                    <p class="text-white font-medium text-sm">{{ $user->name }}</p>
                                    <p class="text-white/30 text-xs">ID: {{ $user->id }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="p-4">
                            <p class="text-white/60 text-sm">{{ $user->email }}</p>
                            <p class="text-white/30 text-xs">{{ $user->phone ?? '-' }}</p>
                        </td>
                        <td class="p-4">
                            <span class="px-2.5 py-1 text-[10px] rounded-full bg-blue-500/10 text-blue-400 border border-blue-500/20 uppercase">{{ $user->role }}</span>
                        </td>
                        <td class="p-4">
                            @if($user->is_active)
                                <span class="px-2.5 py-1 text-[10px] rounded-full bg-green-500/10 text-green-400 border border-green-500/20">Aktif</span>
                            @else
                                <span class="px-2.5 py-1 text-[10px] rounded-full bg-red-500/10 text-red-400 border border-red-500/20">Nonaktif</span>
                            @endif
                        </td>
                        <td class="p-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.users.edit', $user) }}" class="p-2 rounded-lg text-white/40 hover:bg-blue-500/10 hover:text-blue-400 transition-colors" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus user ini?')">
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
                        <td colspan="5" class="p-8 text-center text-white/30 text-sm">Belum ada user terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-[#D4AF37]/10">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection
