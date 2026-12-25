<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Undangan Pernikahan</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">

    <!-- Vite CSS & JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream text-charcoal">

    <!-- TEST TAMPILAN: Coba pakai class custom yang sudah dibuat -->
    <div class="min-h-screen flex items-center justify-center">
        <div class="glass-dark text-white p-10 rounded-2xl text-center shadow-2xl">
            <h1 class="font-display text-4xl text-gold mb-4">The Wedding Of</h1>
            <p class="font-body text-cream-light">Setup Frontend Berhasil (Laravel 13 + TW v4)</p>
            <button
                @click="$store.music.togglePlay()"
                class="mt-6 px-6 py-2 bg-gold text-maroon-dark font-bold rounded-full hover:bg-gold-light transition">
                Music: <span x-text="$store.music.isPlaying ? 'Pause' : 'Play'"></span>
            </button>
        </div>
    </div>

</body>
</html>
