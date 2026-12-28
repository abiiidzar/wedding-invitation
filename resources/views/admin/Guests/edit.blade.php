@extends('layouts.admin')
@section('title', 'Edit Tamu')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="font-playfair text-2xl text-white">Edit Tamu</h2>
            <p class="text-white/40 text-sm mt-1">Ubah data tamu undangan.</p>
        </div>
        <x-workspace.button variant="secondary" :href="route('admin.guests.index')">Kembali</x-workspace.button>
    </div>

    <div class="glass-card rounded-2xl p-6 md:p-8">
        <x-workspace.form-errors />
        <form method="POST" action="{{ route('admin.guests.update', $guest) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="md:col-span-2">
                    <label for="invitation_id" class="block text-white/50 text-xs tracking-[2px] uppercase mb-2">Undangan</label>
                    <select id="invitation_id" name="invitation_id" required class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50 transition-colors">
                        @foreach($invitations as $inv)
                            <option value="{{ $inv->id }}" class="bg-[#080508]" @selected(old('invitation_id', $guest->invitation_id) == $inv->id)>{{ $inv->title }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="name" class="block text-white/50 text-xs tracking-[2px] uppercase mb-2">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $guest->name) }}" required class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50 transition-colors">
                </div>

                <div>
                    <label for="phone" class="block text-white/50 text-xs tracking-[2px] uppercase mb-2">No. WhatsApp</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $guest->phone) }}" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50 transition-colors">
                </div>

                <div>
                    <label for="category" class="block text-white/50 text-xs tracking-[2px] uppercase mb-2">Kategori</label>
                    <select id="category" name="category" required class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50 transition-colors">
                        @php($cats = ['keluarga' => 'Keluarga', 'teman' => 'Teman', 'rekan_kerja' => 'Rekan Kerja', 'vip' => 'VIP', 'lainnya' => 'Lainnya'])
                        @foreach($cats as $val => $label)
                            <option value="{{ $val }}" class="bg-[#080508]" @selected(old('category', $guest->category) == $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="status" class="block text-white/50 text-xs tracking-[2px] uppercase mb-2">Status Manual</label>
                    <select id="status" name="status" required class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50 transition-colors">
                        @php($statuses = ['unopened' => 'Belum Buka', 'opened' => 'Sudah Buka', 'rsvped' => 'Sudah RSVP', 'checked_in' => 'Check-in'])
                        @foreach($statuses as $val => $label)
                            <option value="{{ $val }}" class="bg-[#080508]" @selected(old('status', $guest->status) == $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="address" class="block text-white/50 text-xs tracking-[2px] uppercase mb-2">Alamat</label>
                    <textarea id="address" name="address" rows="2" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-[#D4AF37]/50 transition-colors resize-none">{{ old('address', $guest->address) }}</textarea>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-6 py-2.5 rounded-xl font-poppins font-semibold text-sm tracking-wider transition-all duration-300 hover:opacity-90" style="background: linear-gradient(135deg, #D4AF37, #A8881A); color: #000;">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
