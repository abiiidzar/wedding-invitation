<aside class="hidden xl:block sticky top-20" aria-label="Pratinjau pribadi">
    <iframe src="{{ $previewUrl }}" data-preview @load="paint($el)" title="Pratinjau pribadi undangan" class="w-full h-[75vh] rounded-xl" @refresh-preview.window="$el.src = $el.src"></iframe>
    <p class="mt-3 text-white/80" x-show="tab !== 'colors'">Pratinjau diperbarui setelah perubahan disimpan.</p>
</aside>
<dialog x-ref="sizes" aria-label="Ukuran pratinjau" @close="visible = false" class="m-auto w-screen h-dvh max-w-none max-h-none bg-[#080508] text-white">
    <div x-data="{ desktop: false }">
    <div class="flex justify-center gap-2 h-16">
        <button class="min-h-11 px-3" :aria-pressed="!desktop" :class="!desktop && 'text-[#D4AF37]'" @click="desktop = false">Ponsel</button>
        <button class="min-h-11 px-3" :aria-pressed="desktop" :class="desktop && 'text-[#D4AF37]'" @click="desktop = true">Desktop</button>
        <button class="min-h-11 px-3" @click="$refs.sizes.close()">Tutup</button>
    </div>
    <div class="overflow-auto h-[calc(100dvh-4rem)]">
        <template x-if="visible">
            <iframe src="{{ $previewUrl }}" data-preview @load="paint($el)" title="Pratinjau pribadi sesuai ukuran" class="mx-auto h-full max-w-none"
                    :style="{ width: desktop ? '1280px' : 'min(390px, 100%)' }" @refresh-preview.window="$el.src = $el.src"></iframe>
        </template>
    </div>
    </div>
</dialog>
