<header class="sticky top-0 inset-x-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-22 py-3">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3.5">
                <img src="{{ !empty($setting->logo) ? asset('storage/' . $setting->logo) : 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=150&q=80' }}" 
                     alt="Logo" 
                     class="w-12 h-12 sm:w-14 sm:h-14 rounded-full object-cover border-2 border-teal-600 shadow-sm">
                <div>
                    <span class="font-extrabold text-base sm:text-lg tracking-tight text-slate-900 block leading-none">
                        {{ $setting->site_name ?? 'Bali Bali Go Trip' }}
                    </span>
                    <span class="text-[10px] sm:text-[11px] font-semibold text-teal-600 tracking-wider uppercase mt-0.5 block">Tour & Travel</span>
                </div>
            </a>

            <!-- Desktop Menu -->
            <nav class="hidden xl:flex items-center gap-6 text-sm font-semibold text-slate-600">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-teal-600 font-bold' : 'hover:text-teal-600 transition' }}">Home</a>
                <a href="{{ route('destinations.public') }}" class="{{ request()->routeIs('destinations.*') ? 'text-teal-600 font-bold' : 'hover:text-teal-600 transition' }}">Destinations</a>
                <a href="{{ route('packages.index') }}" class="{{ request()->routeIs('packages.*') || request()->routeIs('booking.*') ? 'text-teal-600 font-bold' : 'hover:text-teal-600 transition' }}">Tour Packages</a>
                <a href="{{ route('airport.transfer') }}" class="{{ request()->routeIs('airport.transfer') ? 'text-teal-600 font-bold' : 'hover:text-teal-600 transition' }}">Airport Transfer</a>
                <a href="{{ route('galleries.public') }}" class="{{ request()->routeIs('galleries.public') ? 'text-teal-600 font-bold' : 'hover:text-teal-600 transition' }}">Gallery</a>
                <a href="{{ route('reviews.public') }}" class="{{ request()->routeIs('reviews.public') ? 'text-teal-600 font-bold' : 'hover:text-teal-600 transition' }}">Reviews</a>
                <a href="{{ route('home') }}#about-us" class="hover:text-teal-600 transition">About Us</a>
            </nav>

            <!-- Book a Tour (Tourist) + Login / Sign Up / My Account -->
            <div class="flex items-center gap-2">
                @if(!Auth::check() || Auth::user()->role !== 'admin')
                    <a href="{{ route('packages.index') }}" class="hidden sm:inline-block px-4 py-2 rounded-full text-xs font-bold bg-teal-600 text-white hover:bg-teal-700 transition shadow-sm">
                        Book a Tour
                    </a>
                @endif

                @auth
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-block px-4 py-2 rounded-full text-xs font-bold bg-slate-900 text-white hover:bg-slate-800 transition">
                            Admin Dashboard
                        </a>
                    @else
                        <a href="{{ route('tourist.profile') }}" title="Manage My Account"
                           class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs font-bold {{ request()->routeIs('tourist.profile') ? 'bg-teal-600 text-white' : 'bg-teal-50 text-teal-700 border border-teal-200 hover:bg-teal-100' }} transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                            <span>My Account</span>
                        </a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="hidden sm:inline-block">
                        @csrf
                        <button type="submit" class="px-3.5 py-2 rounded-full text-xs font-semibold text-red-600 border border-red-200 hover:bg-red-50 transition">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-block px-4 py-2 rounded-full text-xs font-bold text-slate-700 border border-slate-300 hover:bg-slate-100 transition">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="hidden sm:inline-block px-4 py-2 rounded-full text-xs font-bold bg-slate-900 text-white hover:bg-slate-800 transition">
                        Sign Up
                    </a>
                @endauth

                <!-- Mobile Menu Toggle Button -->
                <button type="button" onclick="toggleTouristMobileMenu()" aria-label="Toggle Menu"
                        class="xl:hidden inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full border border-slate-300 bg-slate-50 text-slate-800 hover:bg-slate-100 text-xs font-bold transition">
                    <svg id="touristMenuOpenIcon" class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                    </svg>
                    <svg id="touristMenuCloseIcon" class="w-4 h-4 text-teal-600 hidden" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    <span>Menu</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Dropdown Navigation -->
    <div id="touristMobileNavMenu" class="hidden xl:hidden bg-white border-t border-slate-200/80 px-4 pt-3 pb-5 space-y-1 shadow-xl">
        <a href="{{ route('home') }}" class="block px-3.5 py-2.5 rounded-xl text-sm {{ request()->routeIs('home') ? 'font-bold text-teal-600 bg-teal-50/70' : 'font-semibold text-slate-700 hover:bg-slate-50' }}">Home</a>
        <a href="{{ route('destinations.public') }}" class="block px-3.5 py-2.5 rounded-xl text-sm {{ request()->routeIs('destinations.*') ? 'font-bold text-teal-600 bg-teal-50/70' : 'font-semibold text-slate-700 hover:bg-slate-50' }}">Destinations</a>
        <a href="{{ route('packages.index') }}" class="block px-3.5 py-2.5 rounded-xl text-sm {{ request()->routeIs('packages.*') || request()->routeIs('booking.*') ? 'font-bold text-teal-600 bg-teal-50/70' : 'font-semibold text-slate-700 hover:bg-slate-50' }}">Tour Packages</a>
        <a href="{{ route('airport.transfer') }}" class="block px-3.5 py-2.5 rounded-xl text-sm {{ request()->routeIs('airport.transfer') ? 'font-bold text-teal-600 bg-teal-50/70' : 'font-semibold text-slate-700 hover:bg-slate-50' }}">Airport Transfer</a>
        <a href="{{ route('galleries.public') }}" class="block px-3.5 py-2.5 rounded-xl text-sm {{ request()->routeIs('galleries.public') ? 'font-bold text-teal-600 bg-teal-50/70' : 'font-semibold text-slate-700 hover:bg-slate-50' }}">Gallery</a>
        <a href="{{ route('reviews.public') }}" class="block px-3.5 py-2.5 rounded-xl text-sm {{ request()->routeIs('reviews.public') ? 'font-bold text-teal-600 bg-teal-50/70' : 'font-semibold text-slate-700 hover:bg-slate-50' }}">Reviews</a>
        <a href="{{ route('home') }}#about-us" onclick="toggleTouristMobileMenu()" class="block px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-50">About Us</a>

        <div class="pt-3 mt-2 border-t border-slate-100 space-y-2">
            @if(!Auth::check() || Auth::user()->role !== 'admin')
                <a href="{{ route('packages.index') }}" class="block w-full text-center py-2.5 rounded-xl text-xs font-bold bg-teal-600 text-white">
                    Book a Tour
                </a>
            @endif

            <div class="flex items-center gap-2">
                @auth
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="flex-1 text-center py-2.5 rounded-xl text-xs font-bold bg-slate-900 text-white">Admin Dashboard</a>
                    @else
                        <a href="{{ route('tourist.profile') }}" class="flex-1 text-center py-2.5 rounded-xl text-xs font-bold bg-teal-50 text-teal-700 border border-teal-200">
                            My Account ({{ Str::words(Auth::user()->name, 1, '') }})
                        </a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2.5 rounded-xl text-xs font-bold text-red-600 border border-red-200">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="flex-1 text-center py-2.5 rounded-xl text-xs font-bold text-slate-700 border border-slate-300">Login</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center py-2.5 rounded-xl text-xs font-bold bg-slate-900 text-white">Sign Up</a>
                @endauth
            </div>
        </div>
    </div>
</header>

<script>
    function toggleTouristMobileMenu() {
        const menu = document.getElementById('touristMobileNavMenu');
        const openIcon = document.getElementById('touristMenuOpenIcon');
        const closeIcon = document.getElementById('touristMenuCloseIcon');
        if (menu) {
            menu.classList.toggle('hidden');
            openIcon.classList.toggle('hidden');
            closeIcon.classList.toggle('hidden');
        }
    }
</script>