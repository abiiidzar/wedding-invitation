<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - Wedding Platform</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#080508] text-white flex min-h-screen" style="font-family: 'Poppins', sans-serif;" x-data="{ open: false, wide: window.innerWidth >= 1024, closeMenu() { this.open = false; this.$nextTick(() => this.$refs.menu.focus()) } }" @resize.window="wide = window.innerWidth >= 1024" @keydown.escape.window="if(open) closeMenu()">

    <!-- Sidebar -->
    @php $editorMenu = request()->routeIs('workspace.editor', 'admin.invitations.show'); @endphp
    <aside id="admin-menu" :inert="!open && {{ $editorMenu ? 'true' : '!wide' }}" class="fixed {{ $editorMenu ? '' : 'lg:static lg:translate-x-0' }} inset-y-0 left-0 z-50 w-64 shrink-0 glass-card border-r border-[#D4AF37]/10 transform transition-transform duration-300" :class="open ? 'translate-x-0' : '-translate-x-full'">
        <div class="p-6 border-b border-[#D4AF37]/10">
            <a href="{{ route('dashboard') }}" class="flex min-h-11 items-center gap-3">
                <div class="w-10 h-10 rounded-full flex items-center justify-center" style="background: linear-gradient(135deg, #D4AF37, #A8881A);">
                    <svg class="w-6 h-6 text-black" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/></svg>
                </div>
                <div>
                    <p class="font-playfair text-lg gold-text leading-none">{{ auth()->user()->isCustomer() ? 'Undangan Anda' : 'Wedding Admin' }}</p>
                    <p class="text-white/65 text-[10px] tracking-wider mt-1">Premium Platform</p>
                </div>
            </a>
        </div>

        <nav aria-label="Menu global" class="p-4 space-y-1 overflow-y-auto h-[calc(100dvh-200px)] [&_a]:min-h-11 [&_a:focus-visible]:outline [&_a:focus-visible]:outline-[#D4AF37]">
            <button x-show="open" @click="closeMenu()" class="min-h-11 px-4 text-sm text-[#F3D878]" style="display:none">Tutup menu</button>
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('dashboard') ? 'bg-[#D4AF37]/10 text-[#D4AF37]' : 'text-white/50 hover:bg-white/5 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard
            </a>

            @if(auth()->user()->isAdmin())
            <div class="pt-4">
                <p class="px-4 text-xs text-white/70 mb-2">Pengelolaan global</p>
                <a href="{{ route('admin.invitations.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('admin.invitations.*') ? 'bg-[#D4AF37]/10 text-[#D4AF37]' : 'text-white/50 hover:bg-white/5 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Undangan
                </a>
                <a href="{{ route('admin.guests.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('admin.guests.*') ? 'bg-[#D4AF37]/10 text-[#D4AF37]' : 'text-white/50 hover:bg-white/5 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Semua tamu
                </a>
                <a href="{{ route('admin.themes.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('admin.themes.*') ? 'bg-[#D4AF37]/10 text-[#D4AF37]' : 'text-white/50 hover:bg-white/5 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path></svg>
                    Tema
                </a>
                <p class="px-4 pt-4 text-xs text-white/70 mb-2">Akun</p>
                <a href="{{ route('admin.users.index') }}" @if(request()->routeIs('admin.users.*')) aria-current="page" @endif class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('admin.users.*') ? 'bg-[#D4AF37]/10 text-[#D4AF37]' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
                    <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="7" r="4"/><path stroke-linecap="round" d="M4 21v-2a8 6 0 0 1 16 0v2"/></svg>
                    Pengguna
                </a>
                <a href="{{ route('admin.customers.create') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium {{ request()->routeIs('admin.customers.*') ? 'bg-[#D4AF37]/10 text-[#D4AF37]' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
                    <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 21v-2a6 6 0 0 0-12 0v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8M16 10h6m-3-3v6"/></svg>
                    Tambah Pelanggan
                </a>
            </div>
            @endif

            @if(auth()->user()->isSuperAdmin())
            <div class="pt-4">
                <p class="px-4 text-xs text-white/70 mb-2">Super Admin</p>
                <a href="{{ route('admin.admins.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('admin.admins.*') ? 'bg-[#D4AF37]/10 text-[#D4AF37]' : 'text-white/50 hover:bg-white/5 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    Admin dan staf
                </a>
            </div>
            @endif
        </nav>

        <!-- Logout -->
        <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-[#D4AF37]/10">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full min-h-11 flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-sm text-red-300 hover:bg-red-500/10 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div :inert="open && {{ $editorMenu ? 'true' : '!wide' }}" class="flex-1 flex flex-col min-h-screen min-w-0 lg:ml-0">
        <!-- Topbar -->
        <header class="h-16 glass-card border-b border-[#D4AF37]/10 flex items-center justify-between px-6 sticky top-0 z-40">
            <button x-ref="menu" @click="open = !open; if(open) $nextTick(() => document.querySelector('#admin-menu a').focus())" aria-label="Menu utama" aria-controls="admin-menu" :aria-expanded="open" class="{{ $editorMenu ? '' : 'lg:hidden' }} min-h-11 min-w-11 text-white/75 hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>

            <div class="hidden lg:block">
                <h2 class="font-playfair text-xl text-white">@yield('title', 'Dashboard')</h2>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('profile.edit') }}" aria-label="Profil" class="flex min-h-11 min-w-11 items-center gap-3 group">
                    <div class="text-right hidden md:block">
                        <p class="text-sm text-white font-medium">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-[#D4AF37] capitalize">{{ auth()->user()->role }}</p>
                    </div>
                    <span class="relative grid h-10 w-10 place-items-center overflow-hidden rounded-full border border-[#D4AF37]/30 group-hover:border-[#D4AF37]">
                        {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                        @if(auth()->user()->avatar)
                            <img src="{{ auth()->user()->avatar_url }}" alt="" onerror="this.hidden=true" class="absolute inset-0 h-full w-full object-cover">
                        @endif
                    </span>
                </a>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 min-w-0 p-4 sm:p-6">
            @if(session('error'))
                <p role="alert" class="mb-5 rounded-xl bg-rose-500/10 p-4 text-rose-200">{{ session('error') }}</p>
            @endif
            @if (session('success'))
                <div role="status" aria-live="polite" class="mb-6 bg-green-500/10 border border-green-500/30 text-green-400 text-sm rounded-xl p-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(request()->is('admin/*') && ! $editorMenu)
                <div class="mx-auto max-w-7xl [overflow-wrap:anywhere] [&_:focus-visible]:outline [&_:focus-visible]:outline-2 [&_:focus-visible]:outline-offset-2 [&_:focus-visible]:outline-[#D4AF37] [&_button]:min-h-11 [&_a]:min-h-11 [&_a]:inline-flex [&_a]:items-center [&_label]:text-white/80 [&_label:has(input[type=checkbox])]:min-h-11 [&_input[type=color]]:min-h-11 [&_input[type=color]]:min-w-11">
                    @yield('content')
                </div>
            @else
                @yield('content')
            @endif
        </main>
    </div>

    <!-- Mobile Overlay -->
    <div x-show="open" x-transition.opacity class="fixed inset-0 bg-black/50 z-40 {{ $editorMenu ? '' : 'lg:hidden' }}" @click="closeMenu()" style="display: none;"></div>
</body>
</html>
