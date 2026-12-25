<div class="fixed inset-0 pointer-events-none z-10 overflow-hidden">
    @php $petals = range(0, 11); @endphp
    @foreach($petals as $i)
        <div class="absolute w-3 h-4 rounded-full" style="left: {{ ($i * 8.5 + 5) % 100 }}%; top: 0; background: radial-gradient(ellipse, rgba(212,175,55,0.4) 0%, rgba(122,31,43,0.3) 100%); border-radius: 50% 0 50% 0; animation: petal-fall {{ 6 + ($i * 0.8) % 5 }}s {{ ($i * 0.7) % 6 }}s infinite linear;"></div>
    @endforeach
</div>
