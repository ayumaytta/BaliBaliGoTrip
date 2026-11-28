<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $destination->name }} — {{ $setting->site_name ?? 'Bali Bali Go Trip' }}</title>
    <link rel="icon" type="image/png" href="{{ !empty($setting->logo) ? asset('storage/' . $setting->logo) : 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=150&q=80' }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">

    @include('partials.navbar')

    @php
        $allPhotos = [];
        if (!empty($destination->image)) {
            $allPhotos[] = asset('storage/' . $destination->image);
        }
        if (!empty($destination->extra_images) && is_array($destination->extra_images)) {
            foreach ($destination->extra_images as $extra) {
                $allPhotos[] = asset('storage/' . $extra);
            }
        }
    @endphp

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 py-10 space-y-8">
        <div>
            <a href="{{ route('destinations.public') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-semibold text-slate-700 border border-slate-300 bg-white hover:bg-slate-100 transition">
                &larr; All Destinations
            </a>
        </div>

        <!-- Multi-Photo dengan Fitur Klik untuk View Fullscreen -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <button type="button" onclick="openDestLightbox(0)"
                    class="group relative {{ !empty($destination->extra_images) ? 'md:col-span-2' : 'md:col-span-3' }} h-72 sm:h-96 rounded-3xl overflow-hidden bg-slate-200 shadow-sm text-left focus:outline-none">
                <img src="{{ asset('storage/' . $destination->image) }}" alt="{{ $destination->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition flex items-end justify-between p-5">
                    <span class="text-xs font-bold text-white bg-slate-900/75 px-3 py-1.5 rounded-full backdrop-blur-xs">
                        Click to view full photo
                    </span>
                </div>
            </button>

            @if(!empty($destination->extra_images) && count($destination->extra_images) > 0)
                <div class="grid grid-cols-2 md:grid-cols-1 gap-4 max-h-96 overflow-y-auto">
                    @foreach($destination->extra_images as $idx => $extra)
                        <button type="button" onclick="openDestLightbox({{ $idx + 1 }})"
                                class="group relative h-44 rounded-2xl overflow-hidden bg-slate-200 shadow-sm text-left focus:outline-none">
                            <img src="{{ asset('storage/' . $extra) }}" alt="{{ $destination->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <div class="absolute inset-0 bg-slate-950/30 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                <span class="text-[11px] font-bold text-white bg-slate-900/80 px-3 py-1 rounded-full">View Photo</span>
                            </div>
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            <!-- Description & Maps -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm">
                    <span class="text-xs font-bold uppercase tracking-wider text-teal-600">Destination Overview</span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1 mb-4">{{ $destination->name }}</h1>
                    <div class="text-slate-600 text-sm sm:text-base leading-relaxed whitespace-pre-line">
                        {{ $destination->description }}
                    </div>
                </div>

                @if(!empty($destination->google_maps))
                    @php
                        $coords = explode(',', $destination->google_maps);
                        $hasCoords = count($coords) === 2 && is_numeric(trim($coords[0])) && is_numeric(trim($coords[1]));
                        $lat = $hasCoords ? trim($coords[0]) : '-8.409518';
                        $lng = $hasCoords ? trim($coords[1]) : '115.188919';
                    @endphp
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm">
                        <div class="flex items-center justify-between mb-3.5">
                            <h2 class="text-base font-bold text-slate-900 inline-flex items-center gap-2">
                                <span class="w-7 h-7 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                </span>
                                Location Map
                            </h2>
                            <a href="https://www.google.com/maps?q={{ $hasCoords ? $lat . ',' . $lng : urlencode($destination->name . ' Bali') }}" 
                               target="_blank" 
                               class="inline-flex items-center gap-1 text-xs font-bold text-teal-600 hover:underline">
                                Open in Google Maps
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/></svg>
                            </a>
                        </div>

                        @if($hasCoords)
                            <div id="destinationMap" class="w-full h-56 sm:h-64 rounded-2xl border border-slate-200 z-10"></div>
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    const lat = parseFloat("{{ $lat }}");
                                    const lng = parseFloat("{{ $lng }}");
                                    const map = L.map('destinationMap', { scrollWheelZoom: false }).setView([lat, lng], 13);
                                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                        attribution: '&copy; OpenStreetMap'
                                    }).addTo(map);
                                    L.marker([lat, lng]).addTo(map)
                                        .bindPopup("<b>{{ addslashes($destination->name) }}</b>");
                                });
                            </script>
                        @else
                            <div class="rounded-2xl overflow-hidden h-56 sm:h-64 bg-slate-100 border border-slate-200">
                                {!! $destination->google_maps !!}
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Custom Trip Booking Form -->
            <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-md sticky top-24">
                <span class="text-[11px] font-bold uppercase tracking-wider text-teal-600">Custom Private Trip</span>
                <h2 class="text-xl font-extrabold text-slate-900 mt-1">Visit {{ $destination->name }}</h2>
                <p class="text-xs text-slate-500 mt-1 mb-5 leading-relaxed">
                    Number of guests, pickup hotel/area, and custom pricing will be discussed directly with our team on WhatsApp.
                </p>

                <form id="destinationBookingForm" action="{{ route('destinations.book', $destination->id) }}" method="POST" autocomplete="off" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Your Full Name *</label>
                        <input type="text" name="name" value="{{ Auth::check() && Auth::user()->role !== 'admin' ? Auth::user()->name : '' }}" required placeholder="e.g. Sarah Jenkins"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">WhatsApp Number *</label>
                        <input type="text" name="phone" value="{{ Auth::check() && Auth::user()->role !== 'admin' ? Auth::user()->phone : '' }}" required placeholder="e.g. +61 412 345 678"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Preferred Date *</label>
                        <input type="date" name="tour_date" min="{{ date('Y-m-d') }}" required
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none">
                    </div>

                    <button type="submit" class="w-full py-3.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm shadow-md transition">
                        Book & Discuss on WhatsApp &rarr;
                    </button>
                </form>
            </div>
        </div>
    </main>

    <!-- PHOTO LIGHTBOX MODAL -->
    <div id="destPhotoLightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/85 backdrop-blur-sm p-4">
        <div class="relative max-w-4xl w-full flex flex-col items-center">
            <button type="button" onclick="closeDestLightbox()" aria-label="Close"
                    class="self-end mb-3 w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <div class="relative w-full bg-slate-900 rounded-3xl overflow-hidden shadow-2xl border border-white/10 flex items-center justify-center">
                <img id="destLightboxImg" src="" alt="{{ $destination->name }}" class="max-h-[75vh] w-auto object-contain">

                @if(count($allPhotos) > 1)
                    <button type="button" onclick="changeDestPhoto(-1)" aria-label="Previous Photo"
                            class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-slate-900/75 hover:bg-slate-900 text-white flex items-center justify-center transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                    </button>
                    <button type="button" onclick="changeDestPhoto(1)" aria-label="Next Photo"
                            class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-slate-900/75 hover:bg-slate-900 text-white flex items-center justify-center transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    </button>
                @endif
            </div>

            <div class="mt-3 text-center text-white">
                <p class="text-sm font-bold">{{ $destination->name }}</p>
                <p id="destPhotoCounter" class="text-xs text-slate-300 mt-0.5"></p>
            </div>
        </div>
    </div>

    <footer class="bg-slate-950 text-slate-400 py-8 border-t border-slate-800 text-center text-xs mt-12">
        &copy; {{ date('Y') }} {{ $setting->site_name ?? 'Bali Bali Go Trip' }}. All rights reserved.
    </footer>

    <script>
        const destPhotos = @json($allPhotos);
        let currentPhotoIndex = 0;

        function openDestLightbox(index) {
            if (!destPhotos.length) return;
            currentPhotoIndex = index;
            updateDestLightbox();
            const modal = document.getElementById('destPhotoLightbox');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeDestLightbox() {
            const modal = document.getElementById('destPhotoLightbox');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function changeDestPhoto(step) {
            currentPhotoIndex = (currentPhotoIndex + step + destPhotos.length) % destPhotos.length;
            updateDestLightbox();
        }

        function updateDestLightbox() {
            document.getElementById('destLightboxImg').src = destPhotos[currentPhotoIndex];
            document.getElementById('destPhotoCounter').innerText = `Photo ${currentPhotoIndex + 1} of ${destPhotos.length}`;
        }

        document.getElementById('destPhotoLightbox').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDestLightbox();
            }
        });

        window.addEventListener('pageshow', function() {
            const form = document.getElementById('destinationBookingForm');
            if (form) form.reset();
        });
    </script>
</body>
</html>