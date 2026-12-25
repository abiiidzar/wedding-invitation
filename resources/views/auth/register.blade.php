<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-minang-gradient py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8 glass p-8 rounded-2xl">
            <div class="text-center">
                <h2 class="text-3xl font-display font-bold text-gold">
                    Create Account
                </h2>
                <p class="mt-2 text-sm text-white/60">
                    Register as wedding organizer
                </p>
            </div>

            <form class="mt-8 space-y-6" method="POST" action="{{ route('register') }}">
                @csrf

                <div class="space-y-4">
                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-white/80">
                            Full Name
                        </label>
                        <input id="name" name="name" type="text" required
                               class="form-input mt-1 block w-full bg-white/5 border-white/10 text-white placeholder-white/50 focus:border-gold focus:ring-gold/20"
                               placeholder="John Doe"
                               value="{{ old('name') }}">
                        @error('name')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-white/80">
                            Email Address
                        </label>
                        <input id="email" name="email" type="email" required
                               class="form-input mt-1 block w-full bg-white/5 border-white/10 text-white placeholder-white/50 focus:border-gold focus:ring-gold/20"
                               placeholder="you@example.com"
                               value="{{ old('email') }}">
                        @error('email')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-white/80">
                            Phone Number
                        </label>
                        <input id="phone" name="phone" type="tel"
                               class="form-input mt-1 block w-full bg-white/5 border-white/10 text-white placeholder-white/50 focus:border-gold focus:ring-gold/20"
                               placeholder="081234567890"
                               value="{{ old('phone') }}">
                        @error('phone')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-white/80">
                            Password
                        </label>
                        <input id="password" name="password" type="password" required
                               class="form-input mt-1 block w-full bg-white/5 border-white/10 text-white placeholder-white/50 focus:border-gold focus:ring-gold/20"
                               placeholder="••••••••">
                        @error('password')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-white/80">
                            Confirm Password
                        </label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required
                               class="form-input mt-1 block w-full bg-white/5 border-white/10 text-white placeholder-white/50 focus:border-gold focus:ring-gold/20"
                               placeholder="••••••••">
                    </div>
                </div>

                <div>
                    <button type="submit"
                            class="btn-gold w-full flex justify-center py-3 px-4 text-base font-semibold">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                        Register
                    </button>
                </div>

                <div class="text-center">
                    <p class="text-sm text-white/60">
                        Already have an account?
                        <a href="{{ route('login') }}" class="text-gold hover:text-gold-light transition-colors">
                            Sign in
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
