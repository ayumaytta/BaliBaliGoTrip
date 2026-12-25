<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Airport Transfer — {{ $setting->site_name ?? 'Bali Bali Go Trip' }}</title>
    <link rel="icon" type="image/png" href="{{ !empty($setting->logo) ? asset('storage/' . $setting->logo) : 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=150&q=80' }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    @include('partials.navbar')

   <!-- HERO BANNER -->
    <section class="relative bg-slate-900 text-white py-16 sm:py-20 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1506012787146-f92b2d7d6d96?auto=format&fit=crop&w=1920&q=80" alt="Bali Airport Transfer" class="absolute inset-0 w-full h-full object-cover object-center opacity-55">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/50 to-slate-900/35"></div>

        <div class="relative max-w-4xl mx-auto px-4 text-center">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest bg-teal-500/20 text-teal-300 border border-teal-400/30 mb-4">
                Comfortable & Reliable Transfers
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight drop-shadow-sm">Bali Airport & Private Transfer</h1>
            <p class="text-slate-100 text-sm sm:text-base max-w-xl mx-auto mt-3">
                Enjoy a smooth and comfortable journey with our private transportation services. Our friendly drivers ensure convenient pickups and reliable transfers to your destination across Bali.
            </p>

            <div class="flex flex-wrap items-center justify-center gap-3 mt-7 text-xs font-semibold text-slate-100">
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-slate-950/50 backdrop-blur-xs border border-white/20 whitespace-nowrap">
                    <svg class="w-3.5 h-3.5 text-teal-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    Easy Booking
                </span>
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-slate-950/50 backdrop-blur-xs border border-white/20 whitespace-nowrap">
                    <svg class="w-3.5 h-3.5 text-teal-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    Friendly Service
                </span>
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-slate-950/50 backdrop-blur-xs border border-white/20 whitespace-nowrap">
                    <svg class="w-3.5 h-3.5 text-teal-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    On-Time Service
                </span>
            </div>
        </div>
    </section>

    <!-- DAFTAR KARTU RUTE + CUSTOM TRANSFER REQUEST FORM DENGAN PETA -->
    <main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-16">
        @if($transfers->count() > 0)
            <div class="grid grid-cols-1 {{ $transfers->count() === 1 ? 'max-w-lg mx-auto' : 'md:grid-cols-2' }} gap-7">
                @foreach($transfers as $item)
                    <div class="group bg-white rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-xl hover:border-teal-500/40 transition-all duration-300 overflow-hidden flex flex-col justify-between">
                        
                        <div class="h-1.5 w-full bg-gradient-to-r from-teal-500 via-emerald-400 to-teal-600"></div>

                        <div class="p-6 sm:p-7">
                            <div class="flex items-center justify-between gap-2 mb-6">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-teal-50 text-teal-700 border border-teal-200/70 whitespace-nowrap shrink-0">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                                    Up to {{ $item->max_passengers }} Passengers
                                </span>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 whitespace-nowrap">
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
                            <div class="min-w-0">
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
                                    class="inline-flex items-center gap-1.5 px-5 py-3 rounded-xl bg-slate-900 group-hover:bg-teal-600 text-white font-bold text-xs sm:text-sm shadow-sm transition cursor-pointer whitespace-nowrap shrink-0">
                                <span>Select &amp; Book</span>
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- CUSTOM TRANSFER REQUEST FORM DENGAN INTERACTIVE MAPS UNTUK PICKUP & DROP-OFF -->
        <section class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/90 shadow-sm">
            <div class="max-w-2xl mb-7">
                <span class="text-xs font-bold uppercase tracking-widest text-teal-600">Destination Not Listed?</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Request Custom Airport / Area Transfer</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1.5 leading-relaxed">
                    Need pickup or drop-off in another area of Bali? Pin your exact pickup & drop-off locations on the map below and we will confirm the rate directly on WhatsApp.
                </p>
            </div>

            @auth
                <form id="customTransferForm" action="{{ route('transfer.custom') }}" method="POST" autocomplete="off" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Full Name *</label>
                            <input type="text" name="name" value="{{ Auth::user()->role !== 'admin' ? Auth::user()->name : '' }}" required placeholder="e.g. Sarah Jenkins"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">WhatsApp Number *</label>
                            <input type="text" name="phone" value="{{ Auth::user()->role !== 'admin' ? Auth::user()->phone : '' }}" required placeholder="e.g. +61 412 345 678"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none">
                        </div>
                    </div>

                    <!-- PICKUP & DROP-OFF LOCATION + MAPS -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- PICKUP CARD -->
                        <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200/90 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <label class="text-xs font-extrabold uppercase tracking-wider text-teal-700 flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-teal-600 inline-block shrink-0"></span>
                                    Pickup Location &amp; Pin *
                                </label>
                                <a id="pickupGmapLink" href="https://www.google.com/maps?q=-8.748169,115.167523" target="_blank" class="text-[11px] font-bold text-teal-600 hover:underline whitespace-nowrap shrink-0">
                                    Google Maps &nearr;
                                </a>
                            </div>

                            <input type="text" name="pickup_point" id="pickupPointInput" required placeholder="e.g. Ngurah Rai Airport / Seminyak Hotel"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none">

                            <div class="flex gap-2">
                                <input type="text" id="pickupMapSearch" placeholder="Search pickup place on map..."
                                       onkeydown="if(event.key==='Enter'){event.preventDefault(); searchTransferMap('pickup');}"
                                       class="flex-1 px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs focus:ring-2 focus:ring-teal-500 focus:outline-none">
                                <button type="button" onclick="searchTransferMap('pickup')"
                                        class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold whitespace-nowrap shrink-0">
                                    Find
                                </button>
                            </div>

                            <div id="pickupMap" class="w-full h-48 rounded-xl border border-slate-300 z-10"></div>
                            <p id="pickupCoordText" class="text-[11px] text-slate-500">Pin: -8.748169, 115.167523 (Click or drag marker)</p>

                            <input type="hidden" name="pickup_lat" id="pickupLat" value="-8.748169">
                            <input type="hidden" name="pickup_lng" id="pickupLng" value="115.167523">
                        </div>

                        <!-- DROP-OFF CARD -->
                        <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200/90 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <label class="text-xs font-extrabold uppercase tracking-wider text-amber-700 flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500 inline-block shrink-0"></span>
                                    Drop-off Area / Hotel &amp; Pin *
                                </label>
                                <a id="dropoffGmapLink" href="https://www.google.com/maps?q=-8.506853,115.262478" target="_blank" class="text-[11px] font-bold text-amber-600 hover:underline whitespace-nowrap shrink-0">
                                    Google Maps &nearr;
                                </a>
                            </div>

                            <input type="text" name="dropoff_area" id="dropoffAreaInput" required placeholder="e.g. Ubud Center / Amed / Munduk Villa"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none">

                            <div class="flex gap-2">
                                <input type="text" id="dropoffMapSearch" placeholder="Search drop-off place on map..."
                                       onkeydown="if(event.key==='Enter'){event.preventDefault(); searchTransferMap('dropoff');}"
                                       class="flex-1 px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs focus:ring-2 focus:ring-teal-500 focus:outline-none">
                                <button type="button" onclick="searchTransferMap('dropoff')"
                                        class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold whitespace-nowrap shrink-0">
                                    Find
                                </button>
                            </div>

                            <div id="dropoffMap" class="w-full h-48 rounded-xl border border-slate-300 z-10"></div>
                            <p id="dropoffCoordText" class="text-[11px] text-slate-500">Pin: -8.506853, 115.262478 (Click or drag marker)</p>

                            <input type="hidden" name="dropoff_lat" id="dropoffLat" value="-8.506853">
                            <input type="hidden" name="dropoff_lng" id="dropoffLng" value="115.262478">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Pickup Date *</label>
                            <input type="date" name="tour_date" min="{{ date('Y-m-d') }}" required
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Passengers *</label>
                            <input type="number" name="participants" value="2" min="1" required
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Flight No. / Notes (Optional)</label>
                            <input type="text" name="notes" placeholder="e.g. GA402 at 14:30"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none">
                        </div>
                    </div>

                    <button type="submit" class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm shadow-md transition whitespace-nowrap">
                        <span>Request Quote via WhatsApp</span>
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                        </svg>
                    </button>
                </form>
            @else
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 text-center space-y-3">
                    <p class="text-sm font-bold text-slate-800">Please Login or Sign Up to Request a Custom Transfer</p>
                    <p class="text-xs text-slate-500">Create a free traveler account once so your contact details auto-fill on every booking.</p>
                    <div class="flex items-center justify-center gap-3 pt-1">
                        <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl text-xs font-bold border border-slate-300 text-slate-700 hover:bg-slate-100 transition whitespace-nowrap">Login</a>
                        <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-teal-600 text-white hover:bg-teal-700 transition whitespace-nowrap">Sign Up</a>
                    </div>
                </div>
            @endauth
        </section>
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

            @auth
                <form id="modalBookingForm" method="POST" autocomplete="off" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Full Name *</label>
                        <input type="text" name="name" value="{{ Auth::user()->role !== 'admin' ? Auth::user()->name : '' }}" required placeholder="e.g. John Doe"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">WhatsApp Number *</label>
                        <input type="text" name="phone" value="{{ Auth::user()->role !== 'admin' ? Auth::user()->phone : '' }}" required placeholder="e.g. +61 412 345 678"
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

                    <button type="submit" class="w-full py-3.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm shadow-md transition mt-2 whitespace-nowrap">
                        Confirm &amp; Continue to WhatsApp
                    </button>
                </form>
            @else
                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 text-center space-y-3">
                    <p class="text-sm font-bold text-slate-800">Please Login or Sign Up to Book</p>
                    <p class="text-xs text-slate-500">Save your contact details once so future bookings only take seconds.</p>
                    <div class="flex items-center justify-center gap-3 pt-1">
                        <a href="{{ route('login') }}" class="flex-1 py-2.5 rounded-xl text-xs font-bold border border-slate-300 text-slate-700 hover:bg-slate-100 transition whitespace-nowrap">Login</a>
                        <a href="{{ route('register') }}" class="flex-1 py-2.5 rounded-xl text-xs font-bold bg-teal-600 text-white hover:bg-teal-700 transition whitespace-nowrap">Sign Up</a>
                    </div>
                </div>
            @endauth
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

            const modalForm = document.getElementById('modalBookingForm');
            if (modalForm) {
                modalForm.action = actionUrl;
            }
            document.getElementById('modalRouteTitle').innerText = routeTitle;
            document.getElementById('modalPrice').innerText = 'Fixed Rate: ' + priceText + ' (Max ' + maxPax + ' Pax)';
            
            const paxInput = document.getElementById('modalParticipants');
            if (paxInput) {
                paxInput.max = maxPax;
                if (parseInt(paxInput.value) > maxPax) {
                    paxInput.value = maxPax;
                }
            }

            const modal = document.getElementById('bookingModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function closeBookingModal() {
            const modal = document.getElementById('bookingModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        document.getElementById('bookingModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeBookingModal();
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeBookingModal();
            }
        });

        // INTERACTIVE MAPS FOR PICKUP & DROP-OFF (CUSTOM TRANSFER)
        const transferMaps = {};

        function initTransferMap(type, lat, lng) {
            const mapEl = document.getElementById(`${type}Map`);
            if (!mapEl) return;

            const map = L.map(`${type}Map`, { scrollWheelZoom: false }).setView([lat, lng], 12);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            const marker = L.marker([lat, lng], { draggable: true }).addTo(map);

            function syncCoords(newLat, newLng) {
                document.getElementById(`${type}Lat`).value = newLat.toFixed(6);
                document.getElementById(`${type}Lng`).value = newLng.toFixed(6);
                document.getElementById(`${type}CoordText`).innerText = `Pin: ${newLat.toFixed(6)}, ${newLng.toFixed(6)} (Click or drag marker)`;
                document.getElementById(`${type}GmapLink`).href = `https://www.google.com/maps?q=${newLat.toFixed(6)},${newLng.toFixed(6)}`;
            }

            marker.on('dragend', function() {
                const pos = marker.getLatLng();
                syncCoords(pos.lat, pos.lng);
            });

            map.on('click', function(e) {
                marker.setLatLng(e.latlng);
                syncCoords(e.latlng.lat, e.latlng.lng);
            });

            transferMaps[type] = { map, marker, syncCoords };
        }

        function searchTransferMap(type) {
            const query = document.getElementById(`${type}MapSearch`).value;
            if (!query) return;

            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query + ' Bali')}`)
                .then(res => res.json())
                .then(data => {
                    if (data && data.length > 0) {
                        const lat = parseFloat(data[0].lat);
                        const lon = parseFloat(data[0].lon);
                        const obj = transferMaps[type];
                        obj.map.setView([lat, lon], 14);
                        obj.marker.setLatLng([lat, lon]);
                        obj.syncCoords(lat, lon);

                        const textInput = document.getElementById(type === 'pickup' ? 'pickupPointInput' : 'dropoffAreaInput');
                        if (textInput && !textInput.value.trim()) {
                            textInput.value = query;
                        }
                    } else {
                        alert('Location not found. Please click directly on the map to pin the spot.');
                    }
                });
        }

        document.addEventListener('DOMContentLoaded', function() {
            initTransferMap('pickup', -8.748169, 115.167523);  // Default: Ngurah Rai Airport
            initTransferMap('dropoff', -8.506853, 115.262478); // Default: Ubud Center
        });

        window.addEventListener('pageshow', function() {
            const modalForm = document.getElementById('modalBookingForm');
            if (modalForm) modalForm.reset();
            const customForm = document.getElementById('customTransferForm');
            if (customForm) customForm.reset();
            closeBookingModal();
        });
    </script>

</body>
</html>