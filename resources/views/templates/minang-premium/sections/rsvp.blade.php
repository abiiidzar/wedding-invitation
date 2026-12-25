<section id="rsvp" class="relative py-20 px-6 bg-black">
    <div class="max-w-lg mx-auto text-center">
        <p class="text-[#D4AF37] text-xs tracking-[5px] uppercase mb-2">Konfirmasi</p>
        <h2 class="text-3xl md:text-4xl text-white mb-12" style="font-family: 'Cormorant Garamond', serif;">RSVP Kehadiran</h2>

        <div class="glass-card rounded-2xl p-8 border border-[#D4AF37]/10 text-left" x-data="rsvpForm()">
            <template x-if="!submitted">
                <form @submit.prevent="submit()" class="space-y-5">
                    <div>
                        <label class="text-white/40 text-[10px] uppercase tracking-wider block mb-2">Nama Tamu</label>
                        <input type="text" :value="guestName" readonly class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-lg px-4 py-3 text-white text-sm focus:outline-none">
                    </div>
                    <div>
                        <label class="text-white/40 text-[10px] uppercase tracking-wider block mb-2">Kehadiran</label>
                        <div class="flex gap-3">
                            <button type="button" @click="form.attend = 'hadir'" class="flex-1 py-2.5 rounded-lg text-xs font-medium transition-all" :class="form.attend === 'hadir' ? 'bg-[#D4AF37] text-black' : 'bg-white/5 text-white/50 border border-[#D4AF37]/20'">Hadir</button>
                            <button type="button" @click="form.attend = 'tidak_hadir'" class="flex-1 py-2.5 rounded-lg text-xs font-medium transition-all" :class="form.attend === 'tidak_hadir' ? 'bg-[#D4AF37] text-black' : 'bg-white/5 text-white/50 border border-[#D4AF37]/20'">Tidak Hadir</button>
                        </div>
                    </div>
                    <div>
                        <label class="text-white/40 text-[10px] uppercase tracking-wider block mb-2">Ucapan & Doa</label>
                        <textarea x-model="form.message" rows="3" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-lg px-4 py-3 text-white text-sm focus:outline-none resize-none" placeholder="Tuliskan ucapan..."></textarea>
                    </div>
                    <button type="submit" class="w-full py-3 bg-[#D4AF37] text-black rounded-lg text-xs font-bold tracking-wider uppercase hover:bg-white transition-colors">Kirim Konfirmasi</button>
                </form>
            </template>
            <template x-if="submitted">
                <div class="text-center py-8">
                    <svg class="w-12 h-12 mx-auto text-[#D4AF37] mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <h3 class="text-xl text-white mb-2" style="font-family: 'Cormorant Garamond', serif;">Terima Kasih!</h3>
                    <p class="text-white/50 text-sm">Konfirmasi Anda telah kami terima.</p>
                </div>
            </template>
        </div>
    </div>
</section>
