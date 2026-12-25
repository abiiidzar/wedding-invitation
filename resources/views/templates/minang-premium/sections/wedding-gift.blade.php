<section id="gift" class="relative py-20 px-6 section-dark overflow-hidden">
    <div class="max-w-2xl mx-auto">
        <div class="text-center mb-12">
            <p class="text-[#D4AF37]/60 text-[10px] tracking-[6px] uppercase font-poppins mb-2">Hadiah</p>
            <h2 class="font-playfair text-3xl md:text-4xl text-white">Kirim Hadiah</h2>
            <div class="flex items-center gap-3 my-5 w-full max-w-xs mx-auto">
                <div class="flex-1 h-px" style="background: linear-gradient(to right, transparent, #D4AF37);"></div>
                <svg width="20" height="20" viewBox="0 0 100 100" class="text-[#D4AF37] shrink-0"><g transform="translate(50,50)"><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(45)"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(90)"></rect><rect x="-7" y="-44" width="14" height="88" rx="2" fill="currentColor" transform="rotate(135)"></rect><circle r="13" fill="currentColor"></circle></g></svg>
                <div class="flex-1 h-px" style="background: linear-gradient(to left, transparent, #D4AF37);"></div>
            </div>
            <p class="text-white/40 text-sm font-poppins leading-relaxed max-w-sm mx-auto">Doa restu Anda adalah hadiah terbesar bagi kami. Namun jika ingin memberikan tanda kasih, berikut informasinya.</p>
        </div>

        <div class="space-y-5">
            @foreach($weddingGifts as $gift)
            <div class="glass-card rounded-2xl p-6" x-data="copyAccount()">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0" style="background: linear-gradient(135deg, #D4AF37, #A8881A);">
                        <x-front.icon name="bank" class="w-5 h-5 text-black" />
                    </div>
                    <div>
                        <p class="text-white/40 text-[9px] tracking-[3px] uppercase font-poppins">Transfer Bank</p>
                        <p class="text-white font-poppins font-medium">{{ $gift->bank_name }}</p>
                    </div>
                </div>
                <div class="bg-white/5 rounded-xl p-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p x-ref="accountNumber" class="text-[#D4AF37] font-poppins font-semibold text-lg tracking-widest">{{ $gift->account_number }}</p>
                        <p class="text-white/40 text-xs font-poppins">{{ $gift->account_holder }}</p>
                    </div>
                    <button type="button" @click="copyNumber($refs.accountNumber.textContent)" :disabled="copying" aria-live="polite"
                        class="shrink-0 px-4 py-2 rounded-lg text-xs font-poppins font-semibold transition-all duration-300" :style="copied ? 'background: linear-gradient(135deg, #22c55e, #16a34a); color: #000;' : 'background: linear-gradient(135deg, #D4AF37, #A8881A); color: #000;'" x-text="copied ? 'Disalin' : 'Salin'"></button>
                </div>
                <p hidden :hidden="!copyFailed" role="alert" class="mt-2 text-xs text-white/80">Gagal menyalin. Coba lagi atau salin nomor rekening secara manual.</p>
            </div>
            @endforeach

            @foreach($giftsWithQr as $gift)
            <div data-photo-frame class="glass-card rounded-2xl p-6 text-center">
                <p class="text-white/40 text-[9px] tracking-[3px] uppercase font-poppins mb-3">Kode QR {{ $gift->bank_name }}</p>
                <div class="w-36 h-36 mx-auto bg-white rounded-xl flex items-center justify-center mb-3 p-2">
                    <img src="{{ $gift->qr_image_url }}" alt="Kode QR {{ $gift->account_holder }}" loading="lazy" decoding="async" class="w-full h-full object-contain">
                </div>
                <p class="text-white/40 text-xs font-poppins">{{ $gift->account_holder }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
