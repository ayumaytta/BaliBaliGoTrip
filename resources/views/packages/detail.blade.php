<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $package->title }} — {{ $setting->site_name ?? 'Bali Bali Go Trip' }}</title>
    <link rel="icon" type="image/png" href="{{ !empty($setting->logo) ? asset('storage/' . $setting->logo) : 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=150&q=80' }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    @include('partials.navbar')

    @php
        $mainImage = $package->image 
            ? (Str::startsWith($package->image, ['http://', 'https://']) ? $package->image : asset('storage/' . $package->image))
            : 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1200&q=80';
        $destText = $package->custom_destinations ?? ($package->destination->name ?? null);
        $stopsList = is_array($package->destination_stops) ? $package->destination_stops : [];

        $adultPrice = (int) $package->price;
        $childPrice = !is_null($package->child_price) ? (int) $package->child_price : $adultPrice;
        $minPax     = max(1, (int) ($package->min_pax ?? 1));

        $galleryItems = [];
        foreach ($stopsList as $idx => $stop) {
            if (!empty($stop['image'])) {
                $customDesc = trim($stop['description'] ?? '');
                $galleryItems[] = [
                    'image' => asset('storage/' . $stop['image']),
                    'title' => $stop['name'],
                    'desc'  => $customDesc !== '' ? $customDesc : ('Destination stop #' . ($idx + 1) . ' included in ' . $package->title . '.'),
                ];
            }
        }
        if (empty($galleryItems) && is_array($package->extra_images)) {
            foreach ($package->extra_images as $idx => $extra) {
                $customDesc = trim($stopsList[$idx]['description'] ?? '');
                $galleryItems[] = [
                    'image' => asset('storage/' . $extra),
                    'title' => $stopsList[$idx]['name'] ?? ($package->title . ' — Highlight #' . ($idx + 1)),
                    'desc'  => $customDesc !== '' ? $customDesc : ('Featured destination highlight included in ' . $package->title . '.'),
                ];
            }
        }
    @endphp

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <!-- BREADCRUMB & TITLE -->
        <div class="mb-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-semibold text-slate-500 min-w-0">
                    <a href="{{ route('home') }}" class="hover:text-teal-600 whitespace-nowrap shrink-0">Home</a>
                    <span class="shrink-0">/</span>
                    <a href="{{ route('packages.index') }}" class="hover:text-teal-600 whitespace-nowrap shrink-0">Tour Packages</a>
                    <span class="shrink-0">/</span>
                    <span class="text-slate-800 truncate min-w-0">{{ $package->title }}</span>
                </nav>

                <a href="{{ route('packages.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold text-slate-700 bg-white border border-slate-300 shadow-xs hover:bg-slate-50 hover:text-teal-600 hover:border-teal-300 transition whitespace-nowrap shrink-0 self-start sm:self-auto">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                    </svg>
                    <span>All Packages</span>
                </a>
            </div>

            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-4">
                {{ $package->title }}
            </h1>

            <div class="flex flex-wrap items-center gap-3 text-sm text-slate-600">
                @if($destText)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-teal-50 text-teal-700 font-semibold text-xs border border-teal-200">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                        {{ $destText }}
                    </span>
                @endif
                @if($package->duration)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 text-slate-700 font-semibold text-xs whitespace-nowrap shrink-0">
                        <svg class="w-3.5 h-3.5 text-teal-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ $package->duration }}
                    </span>
                @endif
                @if($package->category)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 text-slate-700 font-semibold text-xs">
                        <svg class="w-3.5 h-3.5 text-teal-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/></svg>
                        {{ $package->category }}
                    </span>
                @endif
            </div>
        </div>

        <!-- 2-COLUMN LAYOUT -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            
            <!-- LEFT COLUMN -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Main Cover Photo (Clickable to View Fullscreen) -->
                <button type="button"
                        data-img="{{ $mainImage }}"
                        data-title="{{ $package->title }}"
                        data-desc="{{ Str::limit(strip_tags($package->description), 220) }}"
                        onclick="openPhotoModal(this)"
                        class="group relative w-full rounded-2xl overflow-hidden bg-slate-200 shadow-sm aspect-[16/9] block text-left focus:outline-none cursor-zoom-in">
                    <img src="{{ $mainImage }}" alt="{{ $package->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition flex items-end justify-end p-5">
                        <span class="text-xs font-bold text-white bg-slate-900/75 px-3.5 py-1.5 rounded-full backdrop-blur-xs whitespace-nowrap">
                            Click to view full photo
                        </span>
                    </div>
                </button>

                <!-- Destinations Covered & Unified Map -->
                @if(count($stopsList) > 0)
                    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-5">
                        <h2 class="text-lg sm:text-xl font-bold text-slate-900 inline-flex items-center gap-2">
                            <span class="w-7 h-7 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                            </span>
                            Destinations Covered
                        </h2>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($stopsList as $index => $stop)
                                <div class="p-3.5 rounded-xl bg-teal-50/60 border border-teal-100 flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <span class="w-6 h-6 rounded-full bg-teal-600 text-white text-xs font-bold flex items-center justify-center shrink-0">
                                            {{ $index + 1 }}
                                        </span>
                                        <span class="text-sm font-bold text-slate-800 truncate">{{ $stop['name'] }}</span>
                                    </div>
                                    <a href="https://www.google.com/maps?q={{ $stop['lat'] }},{{ $stop['lng'] }}" target="_blank"
                                       class="inline-flex items-center gap-1 text-[11px] font-bold text-teal-700 hover:underline whitespace-nowrap shrink-0">
                                        Google Maps
                                        <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/></svg>
                                    </a>
                                </div>
                            @endforeach
                        </div>

                        <div id="packageStopsMap" class="w-full h-56 sm:h-64 rounded-2xl border border-slate-200 z-10"></div>
                    </div>

                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const stops = @json($stopsList);
                            if (stops.length > 0) {
                                const map = L.map('packageStopsMap', { scrollWheelZoom: false }).setView([stops[0].lat, stops[0].lng], 11);
                                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                    attribution: '&copy; OpenStreetMap'
                                }).addTo(map);

                                const bounds = [];
                                stops.forEach((stop, i) => {
                                    const lat = parseFloat(stop.lat);
                                    const lng = parseFloat(stop.lng);
                                    if (!isNaN(lat) && !isNaN(lng)) {
                                        L.marker([lat, lng]).addTo(map)
                                         .bindPopup(`<b>${i + 1}. ${stop.name}</b><br><a href="https://www.google.com/maps?q=${lat},${lng}" target="_blank">Open in Google Maps</a>`);
                                        bounds.push([lat, lng]);
                                    }
                                });

                                if (bounds.length > 1) {
                                    map.fitBounds(bounds, { padding: [35, 35] });
                                }
                            }
                        });
                    </script>
                @elseif(!empty($package->custom_destinations))
                    <div class="bg-teal-50/70 rounded-2xl p-5 border border-teal-100">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-teal-700 block">Destinations Covered</span>
                        <p class="text-sm sm:text-base font-bold text-slate-900 mt-1">{{ $package->custom_destinations }}</p>
                    </div>
                @endif

                <!-- Destination Photo Gallery -->
                @if(count($galleryItems) > 0 || ($package->images && $package->images->count() > 0))
                    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
                        <div class="flex items-center justify-between gap-3 mb-4">
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Destination Gallery</h2>
                            <span class="text-xs text-slate-400 whitespace-nowrap shrink-0">Click photo to view details</span>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                            @foreach($galleryItems as $item)
                                <button type="button"
                                        data-img="{{ $item['image'] }}"
                                        data-title="{{ $item['title'] }}"
                                        data-desc="{{ $item['desc'] }}"
                                        onclick="openPhotoModal(this)"
                                        class="group relative aspect-[4/3] rounded-xl overflow-hidden bg-slate-100 text-left focus:outline-none cursor-zoom-in">
                                    <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent opacity-90 flex flex-col justify-end p-3">
                                        <span class="text-xs font-bold text-white line-clamp-1">{{ $item['title'] }}</span>
                                        <span class="text-[10px] text-teal-300 font-medium">Tap to view &rarr;</span>
                                    </div>
                                </button>
                            @endforeach

                            @if($package->images)
                                @foreach($package->images as $idx => $image)
                                    @php
                                        $spotTitle = $package->title . ' — Gallery #' . ($idx + 1);
                                        $spotDesc  = 'Scenic destination view during your private ' . $package->title . ' experience.';
                                    @endphp
                                    <button type="button"
                                            data-img="{{ asset('storage/' . $image->image) }}"
                                            data-title="{{ $spotTitle }}"
                                            data-desc="{{ $spotDesc }}"
                                            onclick="openPhotoModal(this)"
                                            class="group relative aspect-[4/3] rounded-xl overflow-hidden bg-slate-100 text-left focus:outline-none cursor-zoom-in">
                                        <img src="{{ asset('storage/' . $image->image) }}" alt="{{ $spotTitle }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent opacity-90 flex flex-col justify-end p-3">
                                            <span class="text-xs font-bold text-white line-clamp-1">{{ $spotTitle }}</span>
                                            <span class="text-[10px] text-teal-300 font-medium">Tap to view &rarr;</span>
                                        </div>
                                    </button>
                                @endforeach
                            @endif
                        </div>
                    </div>
                @endif

                <!-- INFORMATION -->
                @if(!empty($package->description))
                    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
                        <h2 class="text-lg sm:text-xl font-bold text-slate-900 mb-4">Information</h2>
                        <div class="text-slate-600 text-sm sm:text-base leading-relaxed whitespace-pre-line">
                            {{ $package->description }}
                        </div>
                    </div>
                @endif

                <!-- ITINERARY -->
                @if(!empty($package->itinerary_text))
                    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
                        <h2 class="text-lg sm:text-xl font-bold text-slate-900 mb-4">Itinerary</h2>
                        <ul class="space-y-2.5 text-sm text-slate-700">
                            @foreach(array_filter(array_map('trim', explode("\n", $package->itinerary_text))) as $item)
                                <li class="flex items-start gap-2.5">
                                    <span class="w-2 h-2 rounded-full bg-teal-600 shrink-0 mt-2"></span>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- INCLUDED & EXCLUDED -->
                @if(!empty($package->included) || !empty($package->excluded))
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @if(!empty($package->included))
                            <div class="bg-emerald-50/70 rounded-2xl p-6 border border-emerald-200/80">
                                <h2 class="text-sm font-extrabold uppercase tracking-wider text-emerald-800 mb-4 flex items-center gap-2">
                                    <span class="w-6 h-6 rounded-full bg-emerald-600 text-white text-xs flex items-center justify-center shrink-0">✓</span>
                                    Included
                                </h2>
                                <ul class="space-y-2.5 text-sm text-slate-700">
                                    @foreach(array_filter(array_map('trim', explode("\n", $package->included))) as $item)
                                        <li class="flex items-start gap-2.5">
                                            <span class="text-emerald-600 font-bold mt-0.5 shrink-0">✓</span>
                                            <span>{{ $item }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if(!empty($package->excluded))
                            <div class="bg-rose-50/70 rounded-2xl p-6 border border-rose-200/80">
                                <h2 class="text-sm font-extrabold uppercase tracking-wider text-rose-800 mb-4 flex items-center gap-2">
                                    <span class="w-6 h-6 rounded-full bg-rose-500 text-white text-xs flex items-center justify-center shrink-0">✕</span>
                                    Excluded
                                </h2>
                                <ul class="space-y-2.5 text-sm text-slate-700">
                                    @foreach(array_filter(array_map('trim', explode("\n", $package->excluded))) as $item)
                                        <li class="flex items-start gap-2.5">
                                            <span class="text-rose-500 font-bold mt-0.5 shrink-0">✕</span>
                                            <span>{{ $item }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                @endif

                <!-- WHAT TO BRING -->
                @if(!empty($package->what_to_bring))
                    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
                        <h2 class="text-lg sm:text-xl font-bold text-slate-900 mb-4">What to Bring</h2>
                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-slate-700">
                            @foreach(array_filter(array_map('trim', explode("\n", $package->what_to_bring))) as $item)
                                <li class="flex items-start gap-2.5 p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                                    <span class="text-teal-600 font-bold shrink-0">•</span>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- WHAT TO KNOW -->
                @if(!empty($package->good_to_know))
                    <div class="bg-amber-50/70 rounded-2xl p-6 sm:p-8 border border-amber-200/80">
                        <h2 class="text-lg sm:text-xl font-bold text-amber-900 mb-4">What to Know</h2>
                        <ul class="space-y-2.5 text-sm text-slate-700">
                            @foreach(array_filter(array_map('trim', explode("\n", $package->good_to_know))) as $item)
                                <li class="flex items-start gap-2.5">
                                    <span class="w-5 h-5 rounded-full bg-amber-500 text-white text-[11px] font-bold flex items-center justify-center shrink-0 mt-0.5">!</span>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- TERMS OF PAYMENT & TERMS & CONDITIONS -->
                @if(!empty($package->terms_payment) || !empty($package->terms_conditions))
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @if(!empty($package->terms_payment))
                            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
                                <h2 class="text-sm font-extrabold uppercase tracking-wider text-slate-900 mb-3">Terms of Payment</h2>
                                <ul class="space-y-2 text-xs sm:text-sm text-slate-600 list-disc list-inside">
                                    @foreach(array_filter(array_map('trim', explode("\n", $package->terms_payment))) as $item)
                                        <li>{{ $item }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if(!empty($package->terms_conditions))
                            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
                                <h2 class="text-sm font-extrabold uppercase tracking-wider text-slate-900 mb-3">Terms & Conditions</h2>
                                <ul class="space-y-2 text-xs sm:text-sm text-slate-600 list-disc list-inside">
                                    @foreach(array_filter(array_map('trim', explode("\n", $package->terms_conditions))) as $item)
                                        <li>{{ $item }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Included Facilities (Legacy table) -->
                @if($package->facilities && $package->facilities->count() > 0)
                    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
                        <h2 class="text-lg sm:text-xl font-bold text-slate-900 mb-4">Included Facilities</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($package->facilities as $facility)
                                <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                                    <span class="w-6 h-6 rounded-full bg-teal-100 text-teal-700 flex items-center justify-center shrink-0">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                    </span>
                                    <span class="text-sm font-medium text-slate-700">{{ $facility->facility }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Structured Itinerary (Legacy table) -->
                @if($package->itineraries && $package->itineraries->count() > 0)
                    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
                        <h2 class="text-lg sm:text-xl font-bold text-slate-900 mb-6">Tour Schedule</h2>
                        <div class="relative border-l-2 border-teal-500 ml-3 space-y-6">
                            @foreach($package->itineraries as $item)
                                <div class="relative pl-6">
                                    <span class="absolute -left-[9px] top-1.5 w-4 h-4 rounded-full bg-teal-600 ring-4 ring-teal-50"></span>
                                    <span class="inline-block px-2.5 py-0.5 rounded-md text-xs font-bold bg-teal-50 text-teal-700 mb-1">
                                        {{ $item->time }}
                                    </span>
                                    <p class="text-sm sm:text-base font-medium text-slate-800">
                                        {{ $item->activity }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- RIGHT COLUMN: BOOKING SIDEBAR -->
            <div class="lg:sticky lg:top-28 bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-lg">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block">Starting From (Adult)</span>
                <div class="flex items-baseline gap-1.5 mt-1 mb-4">
                    <span class="text-3xl font-extrabold text-teal-600">
                        IDR {{ number_format($adultPrice, 0, ',', '.') }}
                    </span>
                    <span class="text-xs text-slate-500 font-medium">/ person</span>
                </div>

                @if(!is_null($package->child_price))
                    <div class="flex items-center justify-between text-xs py-2 px-3 rounded-lg bg-slate-50 border border-slate-100 mb-4">
                        <span class="font-semibold text-slate-600">Child Price</span>
                        <span class="font-bold text-slate-900">IDR {{ number_format($childPrice, 0, ',', '.') }} / child</span>
                    </div>
                @endif

                <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-semibold mb-6">
                    Minimum booking: {{ $minPax }} pax (total Adult + Child)
                </div>

                <a href="{{ route('booking.create', $package->slug) }}" 
                   class="w-full block text-center py-4 px-6 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm tracking-wide uppercase shadow-md shadow-teal-600/20 transition whitespace-nowrap">
                    Book Now
                </a>

                <p class="text-[11px] text-center text-slate-400 mt-4">
                    Free cancellation up to 24 hours before departure.
                </p>
            </div>

        </div>
    </main>

    <!-- LIGHTBOX MODAL FOR DESTINATION GALLERY & COVER -->
    <div id="photoLightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4">
        <div class="bg-white rounded-3xl max-w-2xl w-full overflow-hidden shadow-2xl border border-slate-200 relative">
            <button type="button" onclick="closePhotoModal()" class="absolute top-4 right-4 z-10 w-9 h-9 rounded-full bg-slate-900/75 hover:bg-slate-900 text-white flex items-center justify-center transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <div class="bg-slate-900 max-h-[65vh] overflow-hidden flex items-center justify-center">
                <img id="lightboxImg" src="" alt="Preview" class="w-full h-full object-contain max-h-[65vh]">
            </div>
            <div class="p-6">
                <span class="text-[11px] font-bold uppercase tracking-wider text-teal-600">Tour Destination Highlight</span>
                <h3 id="lightboxTitle" class="text-xl font-extrabold text-slate-900 mt-1">Destination Title</h3>
                <p id="lightboxDesc" class="text-sm text-slate-600 mt-1.5 leading-relaxed whitespace-pre-line">Description</p>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="bg-slate-950 text-slate-400 py-8 border-t border-slate-800 text-center text-xs mt-12">
        &copy; {{ date('Y') }} {{ $setting->site_name ?? 'Bali Bali Go Trip' }}. All rights reserved.
    </footer>

    <script>
        function openPhotoModal(btn) {
            document.getElementById('lightboxImg').src = btn.getAttribute('data-img');
            document.getElementById('lightboxTitle').innerText = btn.getAttribute('data-title');
            document.getElementById('lightboxDesc').innerText = btn.getAttribute('data-desc');
            const modal = document.getElementById('photoLightbox');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function closePhotoModal() {
            const modal = document.getElementById('photoLightbox');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        document.getElementById('photoLightbox').addEventListener('click', function(e) {
            if (e.target === this) {
                closePhotoModal();
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closePhotoModal();
            }
        });
    </script>

</body>
</html>