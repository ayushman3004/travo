{{-- ============================================================
    Navbar Component — TRAVO style transparent nav with mobile drawer
    ============================================================ --}}
<nav x-data="{ mobileOpen: false, scrolled: false }"
     x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 50 })"
     class="fixed top-0 left-0 right-0 z-50 transition-all duration-300"
     :class="scrolled ? 'bg-travo-darkest/95 backdrop-blur-md shadow-lg shadow-black/20' : 'bg-transparent'">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 md:h-20">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center space-x-1 group">
                <span class="text-2xl font-display font-bold text-white tracking-wider">
                    TRAV<span class="text-travo-green">O</span>
                </span>
            </a>

            {{-- Desktop Navigation --}}
            <div class="hidden md:flex items-center space-x-1 lg:space-x-2">
                {{-- Home --}}
                <a href="{{ route('home') }}"
                   class="px-2 py-1.5 lg:px-4 lg:py-2 rounded-lg text-xs lg:text-sm font-medium transition-all duration-200 {{ request()->routeIs('home') ? 'text-white bg-white/15' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
                    Home
                </a>

                @auth
                    {{-- Holiday Packages --}}
                    <a href="{{ route('packages.index') }}"
                       class="px-2 py-1.5 lg:px-4 lg:py-2 rounded-lg text-xs lg:text-sm font-medium transition-all duration-200 {{ request()->routeIs('packages.*') ? 'text-white bg-white/15' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
                        Packages
                    </a>

                    {{-- AI Trip Planner --}}
                    <a href="{{ route('ai-planner.index') }}"
                       class="px-2 py-1.5 lg:px-4 lg:py-2 rounded-lg text-xs lg:text-sm font-medium transition-all duration-200 {{ request()->routeIs('ai-planner.*') ? 'text-white bg-white/15' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
                        AI Planner
                    </a>

                    {{-- Custom Trip Planner --}}
                    <a href="{{ route('trips.create') }}"
                       class="px-2 py-1.5 lg:px-4 lg:py-2 rounded-lg text-xs lg:text-sm font-medium transition-all duration-200 {{ request()->routeIs('trips.create') ? 'text-white bg-white/15' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
                        Plan Trip
                    </a>

                    {{-- Saved Trips / My Trips --}}
                    <a href="{{ route('trips.index') }}"
                       class="px-2 py-1.5 lg:px-4 lg:py-2 rounded-lg text-xs lg:text-sm font-medium transition-all duration-200 {{ request()->routeIs('trips.index') ? 'text-white bg-white/15' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
                        My Trips
                    </a>

                    {{-- Dashboard --}}
                    <a href="{{ route('dashboard') }}"
                       class="px-2 py-1.5 lg:px-4 lg:py-2 rounded-lg text-xs lg:text-sm font-medium transition-all duration-200 {{ request()->routeIs('dashboard') ? 'text-white bg-white/15' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
                        Dashboard
                    </a>
                @endauth

                @hasrole('admin')
                    <a href="{{ route('admin.panel') }}"
                       class="px-2 py-1.5 lg:px-4 lg:py-2 rounded-lg text-xs lg:text-sm font-medium text-purple-300 hover:bg-white/10 transition-all duration-200">
                        Admin Panel
                    </a>
                @endhasrole
            </div>

            {{-- Desktop Auth / User Menu --}}
            <div class="hidden md:flex items-center space-x-3">
                @guest
                    <a href="{{ route('login') }}" 
                       class="px-5 py-2 rounded-lg text-sm font-medium text-white/80 hover:text-white transition-all duration-200">
                        Login
                    </a>
                    <a href="{{ route('register') }}" 
                       class="px-6 py-2.5 rounded-lg text-sm font-bold text-white bg-travo-green hover:bg-travo-green-dark transition-all duration-300 shadow-md hover:shadow-lg">
                        Sign up
                    </a>
                @endguest

                @auth
                    <div x-data="{ dropdownOpen: false }" class="relative">
                        <button @click="dropdownOpen = !dropdownOpen" 
                                class="flex items-center space-x-2 px-3 py-2 rounded-xl transition-all duration-200 hover:bg-white/10">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-travo-green to-emerald-600 flex items-center justify-center text-white text-sm font-semibold overflow-hidden">
                                @if(auth()->user()->avatar)
                                    <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
                                @else
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                @endif
                            </div>
                            <span class="text-sm font-medium text-white">
                                {{ auth()->user()->name }}
                            </span>
                            <svg class="w-4 h-4 text-white/70 transition-all duration-200" 
                                 :class="dropdownOpen ? 'rotate-180' : ''" 
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        {{-- Dropdown Menu --}}
                        <div x-show="dropdownOpen"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             @click.outside="dropdownOpen = false"
                             class="absolute right-0 mt-2 w-56 bg-travo-darker rounded-xl shadow-lg border border-white/10 py-2 z-50">
                            <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-300 hover:bg-white/10 hover:text-white transition-colors">
                                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                                Dashboard
                            </a>
                            <a href="{{ route('trips.index') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-300 hover:bg-white/10 hover:text-white transition-colors">
                                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                                My Trips
                            </a>
                            <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-300 hover:bg-white/10 hover:text-white transition-colors">
                                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                Profile
                            </a>
                            <div class="border-t border-white/10 my-1"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex items-center w-full px-4 py-2.5 text-sm text-red-400 hover:bg-red-500/10 transition-colors">
                                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                                    Log out
                                </button>
                            </form>
                        </div>
                    </div>
                @endauth
            </div>

            {{-- Mobile Hamburger --}}
            <button @click="mobileOpen = !mobileOpen" class="md:hidden p-2 rounded-lg transition-all duration-200 hover:bg-white/10">
                <svg x-show="!mobileOpen" class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="mobileOpen" x-cloak class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Drawer --}}
    <div x-show="mobileOpen"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-4"
         x-cloak
         class="md:hidden bg-travo-darkest/95 backdrop-blur-md border-t border-white/10">
        <div class="px-4 py-4 space-y-1">
            <div class="px-4 py-1.5 border-b border-white/5 mb-1">
                <span class="text-[10px] font-bold uppercase tracking-wider text-travo-muted">Purpose</span>
            </div>
            
            <a href="{{ route('home') }}" @click="mobileOpen = false" class="block px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-white/5 transition-colors">
                <span class="block text-white">Home</span>
                <span class="block text-xs text-gray-400">Landing page</span>
            </a>
            <a href="{{ route('packages.index') }}" @click="mobileOpen = false" class="block px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-white/5 transition-colors">
                <span class="block text-white">Holiday Packages</span>
                <span class="block text-xs text-gray-400">Browse curated packages</span>
            </a>
            <a href="{{ route('ai-planner.index') }}" @click="mobileOpen = false" class="block px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-white/5 transition-colors">
                <span class="block text-white">AI Trip Planner</span>
                <span class="block text-xs text-gray-400">AI-powered itinerary</span>
            </a>
            <a href="{{ route('trips.create') }}" @click="mobileOpen = false" class="block px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-white/5 transition-colors">
                <span class="block text-white">Trip Planner</span>
                <span class="block text-xs text-gray-400">Create itinerary</span>
            </a>
            <a href="{{ route('trips.index') }}" @click="mobileOpen = false" class="block px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-white/5 transition-colors">
                <span class="block text-white">Saved Trips</span>
                <span class="block text-xs text-gray-400">Bookmarked trips</span>
            </a>
            <a href="{{ route('dashboard') }}#reviews-section" @click="mobileOpen = false" class="block px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-white/5 transition-colors">
                <span class="block text-white">Reviews</span>
                <span class="block text-xs text-gray-400">Community reviews</span>
            </a>
            <a href="{{ route('dashboard') }}" @click="mobileOpen = false" class="block px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-white/5 transition-colors">
                <span class="block text-white">Dashboard</span>
                <span class="block text-xs text-gray-400">User activity</span>
            </a>

            @auth
                @hasrole('admin')
                    <a href="{{ route('admin.panel') }}" @click="mobileOpen = false" class="block px-4 py-3 rounded-lg text-sm font-medium text-purple-400 hover:bg-white/5">⚙️ Admin Panel</a>
                @endhasrole
                <a href="{{ route('profile.edit') }}" @click="mobileOpen = false" class="block px-4 py-3 rounded-lg text-sm font-medium text-gray-300 hover:bg-white/5">👤 Profile</a>
                <div class="border-t border-white/10 my-2"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left px-4 py-3 rounded-lg text-sm font-medium text-red-400 hover:bg-red-500/10">🚪 Log out</button>
                </form>
            @else
                <div class="border-t border-white/10 my-2"></div>
                <div class="flex space-x-3 px-4 py-2">
                    <a href="{{ route('login') }}" class="flex-1 text-center px-4 py-2.5 rounded-lg text-sm font-medium text-white border border-white/20 hover:bg-white/10 transition-all">Log in</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center px-4 py-2.5 rounded-lg text-sm font-bold text-white bg-travo-green hover:bg-travo-green-dark transition-all">Sign up</a>
                </div>
            @endauth
        </div>
    </div>
</nav>

{{-- Spacer to prevent content from going under fixed nav --}}
<div class="h-16 md:h-20"></div>
