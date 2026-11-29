<!-- Mobile Backdrop -->
<div id="adminMobileBackdrop" onclick="toggleAdminSidebar()" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-40 hidden md:hidden"></div>

<!-- Sidebar -->
<aside id="adminSidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 text-slate-200 flex-shrink-0 flex flex-col transform -translate-x-full md:translate-x-0 md:static transition-transform duration-200 ease-in-out">
    <div class="h-16 flex items-center justify-between px-6 border-b border-slate-800">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 text-white font-bold text-lg tracking-tight">
            <span class="w-8 h-8 rounded-lg bg-teal-500 text-slate-950 flex items-center justify-center font-extrabold text-sm">BB</span>
            <span>BaliBaliGoTrip</span>
        </a>
        <button type="button" onclick="toggleAdminSidebar()" aria-label="Tutup Menu" class="md:hidden text-slate-400 hover:text-white p-1">
            <i class="bi bi-x-lg text-lg"></i>
        </button>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-1.5 text-sm font-medium overflow-y-auto">
        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('destinations.index') }}"
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('destinations.*') ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}">
            <i class="bi bi-geo-alt-fill"></i>
            <span>Destinations</span>
        </a>

        <a href="{{ route('tour-packages.index') }}"
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('tour-packages.*') ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}">
            <i class="bi bi-briefcase-fill"></i>
            <span>Tour Packages</span>
        </a>

        <a href="{{ route('admin.bookings.index') }}"
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.bookings.*') ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}">
            <i class="bi bi-calendar-check-fill"></i>
            <span>Bookings</span>
        </a>

        <a href="{{ route('admin.tourists.index') }}"
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.tourists.*') ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}">
            <i class="bi bi-people-fill"></i>
            <span>Tourists (Sign Up)</span>
        </a>

        <a href="{{ route('galleries.index') }}"
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('galleries.*') ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}">
            <i class="bi bi-images"></i>
            <span>Gallery</span>
        </a>

        <a href="{{ route('airport-transfers.index') }}"
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('airport-transfers.*') ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}">
            <i class="bi bi-airplane-fill"></i>
            <span>Airport Transfers</span>
        </a>

        <a href="{{ route('admin.settings.index') }}"
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.settings.*') ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}">
            <i class="bi bi-gear-fill"></i>
            <span>Settings</span>
        </a>
    </nav>
</aside>