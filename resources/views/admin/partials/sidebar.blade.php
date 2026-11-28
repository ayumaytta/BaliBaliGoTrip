<!-- Mobile Backdrop Overlay -->
<div id="adminMobileBackdrop" onclick="toggleAdminSidebar()" class="fixed inset-0 z-40 bg-slate-950/60 backdrop-blur-xs hidden md:hidden"></div>

<aside id="adminSidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 text-slate-300 flex-shrink-0 transform -translate-x-full md:translate-x-0 md:static md:flex flex-col border-r border-slate-800 transition-transform duration-300 ease-in-out">
    <!-- Brand -->
    <div class="h-16 flex items-center justify-between px-6 border-b border-slate-800">
        <div class="flex items-center gap-3">
            <span class="w-8 h-8 rounded-lg bg-teal-500 text-slate-950 flex items-center justify-center font-extrabold text-base">
                B
            </span>
            <div>
                <span class="font-extrabold text-white text-sm tracking-tight block leading-none">BaliBaliGoTrip</span>
                <span class="text-[10px] font-semibold text-teal-400 uppercase tracking-wider">Admin Workspace</span>
            </div>
        </div>
        <button type="button" onclick="toggleAdminSidebar()" class="md:hidden text-slate-400 hover:text-white p-1">
            <i class="bi bi-x-lg text-lg"></i>
        </button>
    </div>

    <!-- Menu Navigasi -->
    <nav class="flex-1 px-4 py-6 space-y-1.5 text-sm font-medium overflow-y-auto">
        <a href="{{ route('admin.dashboard') }}" 
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-teal-600 text-white font-semibold shadow-sm' : 'hover:bg-slate-800 hover:text-white' }}">
            <i class="bi bi-speedometer2 text-base"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('destinations.index') }}" 
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('destinations.*') ? 'bg-teal-600 text-white font-semibold shadow-sm' : 'hover:bg-slate-800 hover:text-white' }}">
            <i class="bi bi-geo-alt text-base"></i>
            <span>Destinations</span>
        </a>

        <a href="{{ route('tour-packages.index') }}" 
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('tour-packages.*') ? 'bg-teal-600 text-white font-semibold shadow-sm' : 'hover:bg-slate-800 hover:text-white' }}">
            <i class="bi bi-briefcase text-base"></i>
            <span>Tour Packages</span>
        </a>

        <a href="{{ route('admin.bookings.index') }}" 
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.bookings.*') ? 'bg-teal-600 text-white font-semibold shadow-sm' : 'hover:bg-slate-800 hover:text-white' }}">
            <i class="bi bi-calendar-check text-base"></i>
            <span>Bookings</span>
        </a>

        <a href="{{ route('galleries.index') }}" 
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('galleries.*') ? 'bg-teal-600 text-white font-semibold shadow-sm' : 'hover:bg-slate-800 hover:text-white' }}">
            <i class="bi bi-images text-base"></i>
            <span>Gallery</span>
        </a>

        <a href="{{ route('airport-transfers.index') }}" 
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('airport-transfers.*') ? 'bg-teal-600 text-white font-semibold shadow-sm' : 'hover:bg-slate-800 hover:text-white' }}">
            <i class="bi bi-airplane text-base"></i>
            <span>Airport Transfers</span>
        </a>

        <a href="{{ route('admin.settings.index') }}" 
           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.settings.*') ? 'bg-teal-600 text-white font-semibold shadow-sm' : 'hover:bg-slate-800 hover:text-white' }}">
            <i class="bi bi-gear text-base"></i>
            <span>Settings</span>
        </a>
    </nav>

    <!-- Link Lihat Website -->
    <div class="p-4 border-t border-slate-800">
        <a href="{{ route('home') }}" target="_blank" class="flex items-center justify-center gap-2 w-full py-2.5 px-4 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-white transition">
            <i class="bi bi-box-arrow-up-right"></i>
            <span>Lihat Website</span>
        </a>
    </div>
</aside>