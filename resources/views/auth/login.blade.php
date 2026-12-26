<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Platform Undangan Premium</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#080508] text-white flex items-center justify-center min-h-screen relative overflow-hidden" style="font-family: 'Poppins', sans-serif;">

    <!-- Background Ornamen (Opsional: Hindari render error jika gambar tidak ada) -->
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0" style="background: radial-gradient(ellipse at center, #1a0d00 0%, #080508 60%, #000 100%);"></div>
        <!-- Pola Geometris -->
        <div class="absolute inset-0 opacity-[0.03]" style="background-image: url('data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23D4AF37' fill-opacity='1'%3E%3Cpath d='M40 0l5 15h15l-12 9 5 15-13-9-13 9 5-15-12-9h15z'/%3E%3C/g%3E%3C/svg%3E'); background-size: 80px 80px;"></div>
    </div>

    <!-- Login Card -->
    <div class="relative z-10 w-full max-w-md mx-4">
        <div class="glass-card rounded-3xl p-8 md:p-10 shadow-2xl">

            <!-- Logo & Title -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full mb-4" style="background: linear-gradient(135deg, #D4AF37, #A8881A); box-shadow: 0 0 20px rgba(212,175,55,0.3);">
                    <svg class="w-8 h-8 text-black" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                    </svg>
                </div>
                <h1 class="font-playfair text-3xl font-bold gold-text">Admin Panel</h1>
                <p class="text-white/40 text-sm mt-2 tracking-wider">Platform Undangan Pernikahan Premium</p>
            </div>

            <!-- Session Status -->
            <div x-data="{ show: true }" x-show="show" x-transition class="mb-4" style="display: none;">
                @if (session('status'))
                    <div class="bg-green-500/10 border border-green-500/30 text-green-400 text-sm rounded-xl p-3 flex items-center justify-between">
                        <span>{{ session('status') }}</span>
                        <button @click="show = false" class="text-green-400 hover:text-green-200">&times;</button>
                    </div>
                @endif
            </div>

            <!-- Error Global -->
            @if ($errors->any())
                <div class="bg-red-500/10 border border-red-500/30 text-red-400 text-sm rounded-xl p-3 mb-4">
                    Email atau password yang Anda masukkan salah.
                </div>
            @endif

            <!-- Form -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="mb-5">
                    <label for="email" class="block text-white/50 text-xs tracking-[2px] uppercase mb-2">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-3 text-white text-sm font-poppins placeholder:text-white/20 focus:outline-none focus:border-[#D4AF37]/50 transition-colors"
                        placeholder="superadmin@wedding.com"
                    >
                    @error('email')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <label for="password" class="block text-white/50 text-xs tracking-[2px]  mb-2">password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        class="w-full bg-white/5 border border-[#D4AF37]/20 rounded-xl px-4 py-3 text-white text-sm font-poppins placeholder:text-white/20 focus:outline-none focus:border-[#D4AF37]/50 transition-colors"
                        placeholder="••••••••"
                    >
                    @error('password')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between mb-6">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="remember" class="sr-only" @checked(old('remember'))>
                        <span class="w-4 h-4 rounded border border-[#D4AF37]/30 bg-white/5 flex items-center justify-center mr-2">
                            <svg class="w-3 h-3 text-[#D4AF37] hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </span>
                        <span class="text-white/50 text-sm">Ingat saya</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-sm text-[#D4AF37]/70 hover:text-[#D4AF37] transition-colors">
                            Lupa password?
                        </a>
                    @endif
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    class="w-full py-3.5 rounded-xl font-poppins font-semibold text-sm tracking-wider transition-all duration-300 hover:opacity-90 hover:shadow-lg hover:shadow-[#D4AF37]/20"
                    style="background: linear-gradient(135deg, #D4AF37 0%, #F0D060 50%, #A8881A 100%); color: #000;"
                >
                    Masuk ke Dashboard
                </button>
            </form>

            <!-- Footer Note -->
            <div class="mt-8 text-center">
                <p class="text-white/30 text-xs">
                    &copy; {{ date('Y') }} Platform Undangan Digital. All rights reserved.
                </p>
                <p class="text-white/30 text-xs">
                    superadmin@wedding.com
                </p>
            </div>
        </div>
    </div>

    <!-- Script for Custom Checkbox -->
    <script>
        document.querySelectorAll('label.flex input[type="checkbox"]').forEach(checkbox => {
            const checkSvg = checkbox.nextElementSibling.querySelector('svg');
            if (checkbox.checked) checkSvg.classList.remove('hidden');
            checkbox.addEventListener('change', () => {
                if (checkbox.checked) checkSvg.classList.remove('hidden');
                else checkSvg.classList.add('hidden');
            });
        });
    </script>
</body>
</html>
