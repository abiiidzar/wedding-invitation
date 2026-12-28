@if($errors->any())
    <div role="alert" aria-labelledby="workspace-errors-title" class="rounded-xl border border-rose-300/30 bg-rose-400/10 p-4 text-rose-100">
        <h2 id="workspace-errors-title" class="font-semibold">Periksa kembali isian berikut</h2>
        <ul class="mt-2 list-inside list-disc text-sm">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
