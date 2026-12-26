<section id="rsvp" class="letter-part" aria-labelledby="rsvp-title">
    <h2 id="rsvp-title">Konfirmasi kehadiran</h2>
    @if (filled($invitationConfig['token']))
        <div x-data="rsvpForm(@js($guest->hasRsvped()))">
            <p>{{ $invitationConfig['guestName'] }}</p>
            <template x-if="!submitted">
                <form class="letter-form" @submit.prevent="submit()" :aria-busy="submitting">
                    <fieldset :disabled="submitting">
                        <legend>Apakah Anda akan hadir?</legend>
                        <label><input type="radio" name="attendance" value="hadir" x-model="form.attend"> Hadir</label>
                        <label><input type="radio" name="attendance" value="tidak_hadir" x-model="form.attend"> Tidak hadir</label>
                    </fieldset>
                    <label x-show="form.attend === 'hadir'">Jumlah tamu, termasuk Anda
                        <select x-model="form.count" :disabled="submitting">
                            @foreach (range(1, 5) as $count)
                                <option value="{{ $count }}">{{ $count }} orang</option>
                            @endforeach
                        </select>
                    </label>
                    <label>Pesan untuk mempelai (opsional)
                        <textarea x-model="form.message" maxlength="500" rows="3" :readonly="submitting"></textarea>
                    </label>
                    <p role="alert" x-show="error" x-text="error"></p>
                    <button type="submit" :disabled="submitting" x-text="submitting ? 'Mengirim...' : 'Kirim konfirmasi'"></button>
                </form>
            </template>
            <p role="status" x-text="submitted ? 'Terima kasih, konfirmasi Anda sudah kami terima.' : ''"></p>
        </div>
    @else
        <p>Gunakan tautan undangan pribadi untuk mengonfirmasi kehadiran.</p>
    @endif
</section>
