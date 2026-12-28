@props(['label'])

<div {{ $attributes->class(['overflow-hidden rounded-2xl border border-[#D4AF37]/15 bg-[#120D11]']) }}>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-white/85 [&_th]:p-4 [&_th]:font-medium [&_td]:p-4 [&_tr]:border-b [&_tr]:border-white/10 max-xl:block max-xl:[&_thead]:sr-only max-xl:[&_tbody]:block max-xl:[&_tr]:grid max-xl:[&_tr]:gap-2 max-xl:[&_tr]:p-4 max-xl:[&_td]:p-0 max-xl:[&_td]:min-w-0 max-xl:[&_td[data-label]]:before:content-[attr(data-label)] max-xl:[&_td[data-label]]:before:text-white/65 max-xl:[&_td[data-label]]:before:mr-2">
            <caption class="sr-only">{{ $label }}</caption>
            {{ $slot }}
        </table>
    </div>
</div>
