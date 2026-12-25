<nav x-data="{ open: false }" class="bg-white/5 backdrop-blur-lg border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Left Side -->
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <span class="text-2xl font-display text-gold">Wedding</span>
                        <span class="text-2xl font-display text-white">Platform</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>

                    @auth
                        @if(auth()->user()->isAdmin())
                            <x-nav-link :href="route('admin.invitations.index')" :active="request()->routeIs('admin.invitations.*')">
                                Invitations
                            </x-nav-link>
                            <x-nav-link :href="route('admin.guests.index')" :active="request()->routeIs('admin.guests.*')">
                                Guests
                            </x-nav-link>
                            <x-nav-link :href="route('admin.themes.index')" :active="request()->routeIs('admin.themes.*')">
                                Themes
                            </x-nav-link>
                            @if(auth()->user()->isSuperAdmin())
                                <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                                    Users
                                </x-nav-link>
                            @endif
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Right Side -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <!-- User Dropdown -->
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center text-sm font-medium text-white/80 hover:text-white transition-colors">
                            <div class="w-8 h-8 rounded-full overflow-hidden bg-gold/20">
                                @if(auth()->user()->avatar)
                                    <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gold font-bold">
                                        {{ substr(auth()->user()->name, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                            <span class="ms-2">{{ auth()->user()->name }}</span>
                            <svg class="ms-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>
                        <x-dropdown-link :href="route('admin.invitations.index')">
                            My Invitations
                        </x-dropdown-link>
                        <x-dropdown-link :href="route('admin.guests.index')">
                            My Guests
                        </x-dropdown-link>
                        <x-dropdown-link :href="route('admin.themes.index')">
                            Themes
                        </x-dropdown-link>

                        <div class="border-t border-white/10"></div>

                        <!-- Role Badge -->
                        <div class="px-4 py-2">
                            <span class="text-xs px-2 py-1 rounded-full bg-gold/20 text-gold">
                                {{ auth()->user()->role_label }}
                            </span>
                        </div>

                        <!-- Logout -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                             onclick="event.preventDefault(); this.closest('form').submit();">
                                Logout
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Mobile Menu Button -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-white/60 hover:text-white hover:bg-white/10 focus:outline-none focus:bg-white/10 transition-colors">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="block">
                Dashboard
            </x-nav-link>

            @auth
                @if(auth()->user()->isAdmin())
                    <x-nav-link :href="route('admin.invitations.index')" :active="request()->routeIs('admin.invitations.*')" class="block">
                        Invitations
                    </x-nav-link>
                    <x-nav-link :href="route('admin.guests.index')" :active="request()->routeIs('admin.guests.*')" class="block">
                        Guests
                    </x-nav-link>
                    <x-nav-link :href="route('admin.themes.index')" :active="request()->routeIs('admin.themes.*')" class="block">
                        Themes
                    </x-nav-link>
                    @if(auth()->user()->isSuperAdmin())
                        <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')" class="block">
                            Users
                        </x-nav-link>
                    @endif
                @endif
            @endauth
        </div>

        <!-- Mobile User Menu -->
        <div class="pt-4 pb-1 border-t border-white/10">
            <div class="px-4">
                <div class="font-medium text-white">{{ auth()->user()->name }}</div>
                <div class="text-sm text-white/60">{{ auth()->user()->email }}</div>
            </div>
            <div class="mt-3 space-y-1">
                <x-nav-link :href="route('profile.edit')" class="block">
                    Profile
                </x-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-nav-link :href="route('logout')"
                                 onclick="event.preventDefault(); this.closest('form').submit();"
                                 class="block">
                        Logout
                    </x-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
