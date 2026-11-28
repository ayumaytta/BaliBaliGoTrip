<header class="h-16 bg-white border-b border-slate-200/80 px-4 sm:px-6 flex items-center justify-between sticky top-0 z-30">
    <div class="flex items-center gap-3">
        <!-- Mobile Sidebar Toggle Button -->
        <button type="button" onclick="toggleAdminSidebar()" aria-label="Toggle Admin Menu"
                class="md:hidden inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-300 bg-slate-50 text-slate-800 hover:bg-slate-100 text-xs font-bold transition">
            <i class="bi bi-list text-base text-teal-600"></i>
            <span>Menu</span>
        </button>

        <span class="text-sm font-bold text-slate-800">Admin Panel</span>
        <span class="hidden sm:inline-block text-slate-300">|</span>
        <span class="hidden sm:inline-block text-xs text-slate-500">Sistem Manajemen Tour & Travel</span>
    </div>

    <div class="flex items-center gap-3 sm:gap-4">
        <div class="flex items-center gap-3">
            <div class="text-right hidden sm:block">
                <span class="text-xs font-bold text-slate-800 block leading-none">Administrator</span>
                <span class="text-[11px] text-teal-600 font-medium">Online</span>
            </div>
            <div class="w-9 h-9 rounded-full bg-teal-600 text-white flex items-center justify-center font-bold text-sm shadow-sm">
                A
            </div>
        </div>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="px-3 sm:px-3.5 py-2 rounded-xl text-xs font-bold bg-red-50 text-red-600 hover:bg-red-100 border border-red-200 transition flex items-center gap-1.5">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</header>

<script>
    function toggleAdminSidebar() {
        const sidebar = document.getElementById('adminSidebar');
        const backdrop = document.getElementById('adminMobileBackdrop');
        if (sidebar && backdrop) {
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }
    }
</script>