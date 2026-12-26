<section id="wishes" class="letter-part" aria-labelledby="wishes-title">
    <h2 id="wishes-title">Buku tamu</h2>
    @if (filled($invitationConfig['token']))
        <div x-data="wishBoard(slug, token)">
            <form class="letter-form" @submit.prevent="submitWish()" :aria-busy="submitting">
                <label>Ucapan dari {{ $invitationConfig['guestName'] }}
                    <textarea x-model="newMsg" required minlength="3" maxlength="500" rows="3" :readonly="submitting"></textarea>
                </label>
                <p role="alert" x-show="error" x-text="error"></p>
                <button type="submit" :disabled="loading || loadFailed || submitting || newMsg.trim().length < 3"
                        x-text="submitting ? 'Mengirim...' : 'Kirim ucapan'"></button>
            </form>
            <p role="status" x-show="loading">Memuat ucapan...</p>
            <p role="alert" x-show="loadFailed">Ucapan gagal dimuat. <button type="button" class="letter-link" @click="init()">Coba lagi</button></p>
            <p x-show="!loading && !loadFailed && !wishes.length">Belum ada ucapan.</p>
            <ol class="letter-wishes" aria-live="polite">
                <template x-for="wish in wishes" :key="wish.id">
                    <li>
                        <strong x-text="wish.guest_name"></strong>
                        <time :datetime="wish.created_at" x-text="new Date(wish.created_at).toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' })"></time>
                        <p dir="auto" x-text="wish.message"></p>
                        <button type="button" class="letter-link" @click="likeWish(wish)" :disabled="wish.liking || wish.liked">
                            <x-front.icon name="heart" width="20" height="20" />
                            <span x-text="wish.liked ? 'Disukai' : 'Suka'"></span> <span x-text="wish.likes"></span>
                        </button>
                        <p role="alert" x-show="wish.likeFailed">Tanda suka belum tersimpan. Coba lagi.</p>
                    </li>
                </template>
            </ol>
        </div>
    @else
        <p>Gunakan tautan undangan pribadi untuk membaca dan mengirim ucapan.</p>
    @endif
</section>
