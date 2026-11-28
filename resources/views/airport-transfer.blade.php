<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Airport Transfer — {{ $setting->site_name ?? 'Bali Bali Go Trip' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    <!-- NAVBAR -->
    <header class="bg-white/95 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ !empty($setting->logo) ? asset('storage/' . $setting->logo) : 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=150&q=80' }}" 
                     alt="Logo" 
                     class="w-10 h-10 rounded-full object-cover border-2 border-teal-600 shadow-sm">
                <div>
                    <span class="font-extrabold text-lg text-slate-900 block leading-none">{{ $setting->site_name ?? 'Bali Bali Go Trip' }}</span>
                    <span class="text-[10px] font-bold text-teal-600 uppercase tracking-wider">Private Transfer</span>
                </div>
            </a>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-semibold text-slate-700 border border-slate-300 hover:bg-slate-100 transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                Back to Home
            </a>
        </div>
    </header>

    <!-- HERO BANNER -->
    <section class="relative bg-slate-900 text-white py-16 sm:py-20 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1544644181-1484b3fdfc62?auto=format&fit=crop&w=1920&q=80" 
             alt="Bali Airport Transfer" 
             class="absolute inset-0 w-full h-full object-cover opacity-25">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/70 to-slate-900/60"></div>

        <div class="relative max-w-4xl mx-auto px-4 text-center">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest bg-teal-500/20 text-teal-300 border border-teal-400/30 mb-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                Reliable & Punctual Pickup
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight">Bali Airport & Area Transfer</h1>
            <p class="text-slate-300 text-sm sm:text-base max-w-xl mx-auto mt-3">
                Hassle-free private transfer with English-speaking driver, flight tracking, and zero hidden fees.
            </p>

            <!-- Benefit Pills -->
            <div class="flex flex-wrap items-center justify-center gap-3 mt-7 text-xs font-semibold text-slate-200">
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15">
                    <svg class="w-3.5 h-3.5 text-teal-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    Free Airport Waiting
                </span>
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15">
                    <svg class="w-3.5 h-3.5 text-teal-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    Private AC Vehicle
                </span>
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15">
                    <svg class="w-3.5 h-3.5 text-teal-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    Fuel & Parking Included
                </span>
            </div>
        </div>
    </section>

    <!-- DAFTAR KARTU RUTE -->
    <main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-14">
        @if($transfers->count() > 0)
            <div class="grid grid-cols-1 {{ $transfers->count() === 1 ? 'max-w-lg mx-auto' : 'md:grid-cols-2' }} gap-7">
                @foreach($transfers as $item)
                    <div class="group bg-white rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-xl hover:border-teal-500/40 transition-all duration-300 overflow-hidden flex flex-col justify-between">
                        
                        <div class="h-1.5 w-full bg-gradient-to-r from-teal-500 via-emerald-400 to-teal-600"></div>

                        <div class="p-6 sm:p-7">
                            <div class="flex items-center justify-between gap-2 mb-6">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-teal-50 text-teal-700 border border-teal-200/70">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                                    Up to {{ $item->max_passengers }} Passengers
                                </span>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                    One-Way Private
                                </span>
                            </div>

                            <div class="relative pl-7 space-y-5 my-2">
                                <div class="absolute left-[9px] top-2.5 bottom-2.5 w-0.5 border-l-2 border-dashed border-slate-300"></div>

                                <div class="relative">
                                    <span class="absolute -left-7 top-1 w-5 h-5 rounded-full bg-teal-100 border-2 border-teal-600 flex items-center justify-center">
                                        <span class="w-2 h-2 rounded-full bg-teal-600"></span>
                                    </span>
                                    <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400 block">Pickup Point</span>
                                    <p class="text-sm sm:text-base font-bold text-slate-800 mt-0.5">{{ $item->origin_area }}</p>
                                </div>

                                <div class="relative">
                                    <span class="absolute -left-7 top-1 w-5 h-5 rounded-full bg-amber-100 border-2 border-amber-500 flex items-center justify-center">
                                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                    </span>
                                    <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400 block">Drop-off Area</span>
                                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-0.5">{{ $item->area }}</h2>
                                </div>
                            </div>
                        </div>

                        <div class="relative flex items-center justify-between px-4">
                            <div class="w-5 h-5 rounded-full bg-slate-50 border border-slate-200 -ml-6"></div>
                            <div class="flex-1 border-t border-dashed border-slate-200 mx-2"></div>
                            <div class="w-5 h-5 rounded-full bg-slate-50 border border-slate-200 -mr-6"></div>
                        </div>

                        <div class="px-6 sm:px-7 py-5 bg-slate-50/70 flex items-center justify-between gap-4">
                            <div>
                                <span class="text-[10px] uppercase tracking-wider text-slate-400 font-bold block">Total Fixed Price</span>
                                <span class="text-xl sm:text-2xl font-extrabold text-teal-600">
                                    IDR {{ number_format($item->price, 0, ',', '.') }}
                                </span>
                            </div>

                            <button type="button"
                                    data-action="{{ route('transfer.book', $item->id) }}"
                                    data-route="{{ $item->origin_area }} → {{ $item->area }}"
                                    data-price="IDR {{ number_format($item->price, 0, ',', '.') }}"
                                    data-pax="{{ $item->max_passengers }}"
                                    onclick="openBookingModal(this)"
                                    class="inline-flex items-center gap-1.5 px-5 py-3 rounded-xl bg-slate-900 group-hover:bg-teal-600 text-white font-bold text-xs sm:text-sm shadow-sm transition cursor-pointer">
                                Select & Book
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white border border-dashed border-slate-300 rounded-3xl p-12 text-center text-slate-500 text-sm">
                No transfer routes available yet.
            </div>
        @endif
    </main>

    <!-- MODAL POPUP FORM BOOKING -->
    <div id="bookingModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 backdrop-blur-sm p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-slate-200 relative">
            <button type="button" onclick="closeBookingModal()" class="absolute top-5 right-5 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <span class="text-[11px] font-bold uppercase tracking-wider text-teal-600">Book Private Transfer</span>
            <h3 id="modalRouteTitle" class="text-xl font-extrabold text-slate-900 mt-1">Route</h3>
            <p id="modalPrice" class="text-sm font-bold text-teal-600 mt-0.5 mb-5">IDR 0</p>

            <form id="modalBookingForm" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Full Name *</label>
                    <input type="text" name="name" required placeholder="e.g. John Doe"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">WhatsApp Number *</label>
                    <input type="text" name="phone" required placeholder="e.g. +61 412 345 678"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Pickup Date *</label>
                        <input type="date" name="tour_date" min="{{ date('Y-m-d') }}" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Passengers *</label>
                        <input type="number" id="modalParticipants" name="participants" value="2" min="1" max="10" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none">
                    </div>
                </div>

                <button type="submit" class="w-full py-3.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm shadow-md transition mt-2">
                    Confirm & Continue to WhatsApp
                </button>
            </form>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="bg-slate-950 text-slate-400 py-8 border-t border-slate-800 text-center text-xs">
        &copy; {{ date('Y') }} {{ $setting->site_name ?? 'Bali Bali Go Trip' }}. All rights reserved.
    </footer>

    <script>
        function openBookingModal(btn) {
            const actionUrl = btn.getAttribute('data-action');
            const routeTitle = btn.getAttribute('data-route');
            const priceText = btn.getAttribute('data-price');
            const maxPax = parseInt(btn.getAttribute('data-pax'));

            document.getElementById('modalBookingForm').action = actionUrl;
            document.getElementById('modalRouteTitle').innerText = routeTitle;
            document.getElementById('modalPrice').innerText = 'Fixed Rate: ' + priceText + ' (Max ' + maxPax + ' Pax)';
            
            const paxInput = document.getElementById('modalParticipants');
            paxInput.max = maxPax;
            if (parseInt(paxInput.value) > maxPax) {
                paxInput.value = maxPax;
            }

            const modal = document.getElementById('bookingModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeBookingModal() {
            const modal = document.getElementById('bookingModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.getElementById('bookingModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeBookingModal();
            }
        });
    </script>

    <script>
    window.addEventListener('pageshow', function() {
        const form = document.getElementById('transferForm');
        if (form) form.reset();
        const modal = document.getElementById('transferModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    });
</script>

</body>
</html>