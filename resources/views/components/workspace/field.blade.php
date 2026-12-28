@props(['label', 'name', 'required' => false, 'hint' => null])

<div class="space-y-2">
    <label for="{{ $name }}" class="block text-sm font-medium text-white/85">
        {{ $label }}
        @if($required)<span class="text-[#E9C85A]">(wajib)</span>@endif
    </label>
    {{ $slot }}
    @if($hint)<p id="{{ $name }}-hint" class="text-sm text-white/60">{{ $hint }}</p>@endif
    @error($name)<p id="{{ $name }}-error" role="alert" class="text-sm text-rose-200">{{ $message }}</p>@enderror
</div>
