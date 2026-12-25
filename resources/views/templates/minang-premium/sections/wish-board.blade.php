<section id="wishes" class="relative py-20 px-6 section-dark overflow-hidden" x-data="wishBoard()">
    <div class="max-w-xl mx-auto">
        <div class="text-center mb-12">
            <p class="text-[#D4AF37]/60 text-[10px] tracking-[6px] uppercase font-poppins mb-2">Ucapan</p>
            <h2 class="font-playfair text-3xl md:text-4xl text-white">Doa & Harapan</h2>
            <div class="flex items-center gap-3 my-5 w-full max-w-xs mx-auto">
                <div class="flex-1 h-px" style="background: linear-gradient(to right, transparent, #D4AF37);"></div>
                <svg width="20" height="20" viewBox="0 0 100 100" class="text-[#D4AF37] shrink-0"><g transform="translate(50,50)"><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(45)"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(90)"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(135)"></rect><circle r="13" fill="currentColor"></circle></g></svg>
                <div class="flex-1 h-px" style="background: linear-gradient(to left, transparent, #D4AF37);"></div>
            </div>
        </div>

        <form @submit.prevent="submitWish()" class="glass-card rounded-2xl p-5 mb-6 space-y-3">
            <input type="text" :value="guestName" readonly class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm font-poppins focus:outline-none">
            <textarea x-model="newMsg" rows="2" class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-2.5 text-white text-sm font-poppins focus:outline-none resize-none" placeholder="Tuliskan ucapan dan doa Anda..."></textarea>
            <button type="submit" class="w-full py-2.5 rounded-xl text-xs font-poppins font-semibold tracking-wider transition-opacity hover:opacity-90" style="background: linear-gradient(135deg, #D4AF37, #A8881A); color: #000;">Kirim Ucapan</button>
        </form>

        <div class="space-y-3 max-h-96 overflow-y-auto pr-1">
            <template x-for="w in wishes" :key="w.id">
                <div class="glass-card rounded-2xl p-4 flex gap-3 hover:border-[#D4AF37]/30 transition-colors">
                    <div class="w-9 h-9 rounded-full shrink-0 flex items-center justify-center text-black font-poppins font-bold text-sm" style="background: linear-gradient(135deg, #D4AF37, #A8881A);" x-text="w.guest_name.charAt(0)"></div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <p class="text-white/80 text-sm font-poppins font-medium truncate" x-text="w.guest_name"></p>
                            <p class="text-white/25 text-[9px] font-poppins shrink-0" x-text="new Date(w.created_at).toLocaleTimeString()"></p>
                        </div>
                        <p class="text-white/50 text-xs font-poppins leading-relaxed" x-text="w.message"></p>
                        <button @click="toggleLike(w.id)" class="mt-2 flex items-center gap-1 text-[9px] font-poppins transition-colors" :class="w.liked ? 'text-[#D4AF37]' : 'text-white/25 hover:text-white/50'">
                            <svg class="w-3 h-3" :fill="w.liked ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                            <span x-text="w.likes"></span>
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</section>

<script>
    function wishBoard() {
        return {
            wishes: [],
            newMsg: '',
            async init() {
                const response = await fetch(`/invitation/${this.slug}/${this.token}/wishes`);
                this.wishes = await response.json();
                this.wishes.forEach(w => w.liked = false);
            },
            async submitWish() {
                if (!this.newMsg.trim()) return;
                const token = document.querySelector('meta[name="csrf-token"]').content;
                const response = await fetch(`/invitation/${this.slug}/${this.token}/wishes`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
                    body: JSON.stringify({ message: this.newMsg })
                });
                if (response.ok) {
                    const newWish = await response.json();
                    this.wishes.unshift({...newWish.wish, liked: false});
                    this.newMsg = '';
                }
            },
            async toggleLike(id) {
                const token = document.querySelector('meta[name="csrf-token"]').content;
                const wish = this.wishes.find(w => w.id === id);
                if (!wish) return;

                // Optimistic UI
                wish.liked = !wish.liked;
                wish.likes += wish.liked ? 1 : -1;

                await fetch(`/wishes/${id}/like`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': token }
                });
            }
        }
    }
</script>
