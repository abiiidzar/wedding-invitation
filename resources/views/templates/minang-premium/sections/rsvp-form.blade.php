<section id="rsvp" class="relative py-20 px-6 section-maroon overflow-hidden" x-data="rsvpForm()">
    <div class="max-w-lg mx-auto">
        <div class="text-center mb-12">
            <p class="text-[#D4AF37]/60 text-[10px] tracking-[6px] uppercase font-poppins mb-2">Konfirmasi</p>
            <h2 class="font-playfair text-3xl md:text-4xl text-white">RSVP</h2>
            <div class="flex items-center gap-3 my-5 w-full max-w-xs mx-auto">
                <div class="flex-1 h-px" style="background: linear-gradient(to right, transparent, #D4AF37);"></div>
                <svg width="20" height="20" viewBox="0 0 100 100" class="text-[#D4AF37] shrink-0"><g transform="translate(50,50)"><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(45)"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(90)"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(135)"></rect><circle r="13" fill="currentColor"></circle></g></svg>
                <div class="flex-1 h-px" style="background: linear-gradient(to left, transparent, #D4AF37);"></div>
            </div>
        </div>

        <template x-if="!submitted">
            <form @submit.prevent="submit()" class="glass-card rounded-3xl p-7 space-y-5">
                <div>
                    <label class="text-white/40 text-[9px] tracking-[3px] uppercase font-poppins block mb-2">Nama Tamu</label>
                    <input type="text" :value="guestName" readonly class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-3 text-white text-sm font-poppins focus:outline-none">
                </div>
                <div>
                    <label class="text-white/40 text-[9px] tracking-[3px] uppercase font-poppins block mb-2">Kehadiran</label>
                    <div class="flex gap-3">
                        <button type="button" @click="form.attend = 'hadir'" class="flex-1 py-2.5 rounded-xl text-xs font-poppins font-medium transition-all duration-300" :class="form.attend === 'hadir' ? 'text-black' : 'bg-white/5 border border-[#D4AF37]/20 text-white/50'" :style="form.attend === 'hadir' ? 'background: linear-gradient(135deg, #D4AF37, #A8881A)' : ''">✅ Hadir</button>
                        <button type="button" @click="form.attend = 'tidak_hadir'" class="flex-1 py-2.5 rounded-xl text-xs font-poppins font-medium transition-all duration-300" :class="form.attend === 'tidak_hadir' ? 'text-black' : 'bg-white/5 border border-[#D4AF37]/20 text-white/50'" :style="form.attend === 'tidak_hadir' ? 'background: linear-gradient(135deg, #D4AF37, #A8881A)' : ''">❌ Tidak Hadir</button>
                    </div>
                </div>
                <div x-show="form.attend === 'hadir'" x-transition>
                    <label class="text-white/40 text-[9px] tracking-[3px] uppercase font-poppins block mb-2">Jumlah Tamu</label>
                    <select x-model="form.count" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-3 text-white text-sm font-poppins focus:outline-none">
                        <option value="1" class="bg-[#1a0d00]">1 orang</option>
                        <option value="2" class="bg-[#1a0d00]">2 orang</option>
                        <option value="3" class="bg-[#1a0d00]">3 orang</option>
                    </select>
                </div>
                <div>
                    <label class="text-white/40 text-[9px] tracking-[3px] uppercase font-poppins block mb-2">Pesan</label>
                    <textarea x-model="form.message" rows="3" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-3 text-white text-sm font-poppins focus:outline-none resize-none" placeholder="Tuliskan ucapan dan doa..."></textarea>
                </div>
                <button type="submit" class="w-full py-3.5 rounded-xl font-poppins font-semibold text-sm tracking-wider transition-all duration-300 hover:opacity-90" style="background: linear-gradient(135deg, #D4AF37 0%, #F0D060 50%, #A8881A 100%); color: #000;">Kirim Konfirmasi</button>
            </form>
        </template>

        <template x-if="submitted">
            <div class="glass-card rounded-3xl p-10 text-center" style="animation: zoomIn 0.5s ease forwards;">
                <div class="w-16 h-16 rounded-full mx-auto mb-5 flex items-center justify-center" style="background: linear-gradient(135deg, #D4AF37, #A8881A);">
                    <svg class="w-8 h-8 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <h3 class="font-playfair text-2xl text-white mb-2">Terima Kasih!</h3>
                <p class="text-[#D4AF37] font-poppins mb-1" x-text="guestName"></p>
                <p class="text-white/50 text-sm font-poppins">Konfirmasi Anda telah kami terima.</p>
            </div>
        </template>
    </div>
</section>

<script>
    function rsvpForm() {
        return {
            submitted: false,
            form: { attend: 'hadir', count: '1', message: '' },
            async submit() {
                const token = document.querySelector('meta[name="csrf-token"]').content;
                const response = await fetch(`/invitation/${this.slug}/${this.token}/rsvp`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
                    body: JSON.stringify({ attendance: this.form.attend, guest_count: this.form.count, message: this.form.message })
                });
                if (response.ok) this.submitted = true;
            }
        }
    }
</script>
