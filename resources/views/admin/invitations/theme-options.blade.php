@php
    $currentId = $invitation->theme_id ?? null;
    $selectedId = old('theme_id', $currentId);
@endphp
@if($themes->isEmpty())
    <option value="" disabled selected>Belum ada template yang tersedia</option>
@elseif($currentId && ! $themes->contains($currentId))
    <option value="" disabled @selected(! $themes->contains($selectedId))>Template sebelumnya tidak tersedia. Pilih pengganti</option>
@else
    <option value="" disabled @selected(! $themes->contains($selectedId))>Pilih tema undangan</option>
@endif
@foreach($themes as $theme)
    <option value="{{ $theme->id }}" class="bg-[#080508]" @selected($selectedId == $theme->id)>{{ $theme->name }}</option>
@endforeach
