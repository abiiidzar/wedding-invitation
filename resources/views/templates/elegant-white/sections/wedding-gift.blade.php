<section id="gift" class="letter-part" aria-labelledby="gift-title">
    <h2 id="gift-title">Hadiah pernikahan</h2>
    @foreach ($weddingGifts as $key => $gift)
        <article class="letter-account" x-data="copyAccount()">
            <div>
                <h3>Transfer Bank {{ $gift->bank_name }}</h3>
                <p x-ref="accountNumber">{{ $gift->account_number }}</p>
                <p>Atas nama {{ $gift->account_holder }}</p>
                <button type="button" class="letter-link" @click="copyNumber($refs.accountNumber.textContent)"
                        :disabled="copying" aria-live="polite" x-text="copied ? 'Nomor disalin' : 'Salin nomor rekening'"></button>
                <p hidden :hidden="!copyFailed" role="alert">Gagal menyalin. Coba lagi atau salin nomor secara manual.</p>
            </div>
            @if ($giftsWithQr->has($key))
                <img src="{{ $gift->qr_image_url }}" alt="Kode QR {{ $gift->account_holder }}" loading="lazy" decoding="async"
                     x-init="if ($el.complete && !$el.naturalWidth) $el.remove()" x-on:error="$el.remove()">
            @endif
        </article>
    @endforeach
</section>
