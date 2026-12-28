@php
    $link = route('invitation.show', ['slug' => $invitation->slug, 'token' => $guest->token]);
    $couple = $invitation->couple?->full_name ?: $invitation->title;
    $message = "Halo {$guest->name},\n\nKami mengundang Anda ke pernikahan {$couple}.\nSilakan buka undangan pribadi Anda:\n{$link}";
    $phone = preg_replace('/[\s().-]/', '', (string) $guest->phone);
    $phone = preg_replace('/^(?:\+62|0|(?=8))/', '62', $phone);
    $phone = preg_match('/^\+?[1-9]\d{7,14}$/', $phone) ? ltrim($phone, '+') : '';
@endphp
@once
    <script>
        async function copyInvitation(text, output) {
            output.replaceChildren();
            try {
                await navigator.clipboard.writeText(text);
            } catch {
                const field = document.createElement('textarea');
                field.readOnly = true;
                field.value = text;
                field.className = 'block w-full rounded-lg bg-black/30 p-2 text-white';
                field.setAttribute('aria-label', 'Teks untuk disalin');
                output.append('Salin teks berikut secara manual:', field);
                field.select();
                try {
                    if (!document.execCommand('copy')) return;
                } catch { return; }
            }
            output.textContent = 'Berhasil disalin.';
        }
    </script>
@endonce
<div class="min-w-0 space-y-2 text-left text-sm" x-data>
    <p class="text-white/75">{{ $guest->is_sent ? 'Ditandai terkirim' : 'Pengiriman belum dikonfirmasi' }}{{ $guest->is_sent && $guest->sent_at ? ' · '.$guest->sent_at->format('d/m/Y H:i') : '' }}</p>
    <div class="flex flex-wrap gap-2">
        <x-workspace.button type="button" variant="secondary" data-link="{{ $link }}"
            @click="copyInvitation($el.dataset.link, $refs.result)">Salin tautan</x-workspace.button>
        <x-workspace.button :href="'https://wa.me/'.$phone.'?text='.rawurlencode($message)" target="_blank" rel="noopener noreferrer">Buka WhatsApp</x-workspace.button>
    </div>
    <details class="whitespace-normal text-white/80">
        <summary class="min-h-11 cursor-pointer py-3 text-[#F3D878]">Pratinjau pesan</summary>
        <p x-ref="message" class="mb-3 whitespace-pre-line [overflow-wrap:anywhere]">{{ $message }}</p>
        <x-workspace.button type="button" variant="secondary" @click="copyInvitation($refs.message.textContent, $refs.result)">Salin pesan</x-workspace.button>
        <p class="mt-2">{{ $phone ? 'Periksa penerima sebelum mengirim.' : 'Pilih penerima di WhatsApp.' }} Membuka WhatsApp tidak mengirim pesan.</p>
    </details>
    <div role="status" x-ref="result" class="text-white/80"></div>
</div>
