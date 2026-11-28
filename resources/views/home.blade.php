<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $setting->site_name ?? 'Bali Bali Go Trip' }} — Explore the Island of Gods</title>
    <link rel="icon" type="image/png" href="{{ !empty($setting->logo) ? asset('storage/' . $setting->logo) : 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=150&q=80' }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    @include('partials.navbar')

    @if(session('success'))
        <div class="fixed bottom-24 right-5 z-50 bg-slate-900 text-white px-5 py-3.5 rounded-2xl shadow-xl text-sm font-medium border border-teal-500/40">
            ✓ {{ session('success') }}
        </div>
    @endif

    <!-- HERO SECTION -->
    @php
        $heroBg = !empty($setting->hero_image) 
            ? asset('storage/' . $setting->hero_image) 
            : 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1920&q=80';
    @endphp
    <section class="relative overflow-hidden">
        <div class="relative bg-slate-900 text-white">
            <img src="{{ $heroBg }}" alt="Bali Hero" class="absolute inset-0 w-full h-full object-cover opacity-50">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/50 to-slate-900/40"></div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 sm:py-32 lg:py-40">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-teal-500/20 text-teal-300 border border-teal-400/30 mb-6">
                        Unforgettable Holiday in the Island of Gods
                    </span>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight mb-6">
                        Discover the Best of <span class="text-teal-400">Bali</span> With Us
                    </h1>
                    <p class="text-base sm:text-lg text-slate-200 leading-relaxed mb-8">
                        {{ $setting->about ?? 'Experience unforgettable journeys to iconic temples, hidden beaches, and authentic cultural heritage with our private local guides.' }}
                    </p>
                    <div class="flex flex-wrap items-center gap-4">
                        <a href="{{ route('packages.index') }}" class="px-7 py-3.5 rounded-full bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold text-sm transition shadow-lg shadow-teal-500/25">
                            Explore Tour Packages
                        </a>
                        <a href="{{ route('airport.transfer') }}" class="px-7 py-3.5 rounded-full bg-white/10 hover:bg-white/20 backdrop-blur-sm border border-white/25 text-white font-semibold text-sm transition">
                            Airport Transfer
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- DESTINATIONS SECTION -->
    <section id="destinations" class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-teal-600">Popular Destinations</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-1">Explore Amazing Places</h2>
            </div>
            <a href="{{ route('destinations.public') }}" class="text-sm font-bold text-teal-600 hover:text-teal-700 inline-flex items-center gap-1">
                View All Destinations &rarr;
            </a>
        </div>

        @if($destinations->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($destinations as $destination)
                    <a href="{{ route('destinations.detail', $destination->id) }}" class="group relative h-80 rounded-2xl overflow-hidden shadow-md bg-slate-800 block">
                        @if($destination->image)
                            <img src="{{ asset('storage/' . $destination->image) }}" alt="{{ $destination->name }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/30 to-transparent"></div>
                        <div class="absolute bottom-0 inset-x-0 p-5 text-white">
                            <h3 class="text-xl font-bold leading-snug">{{ $destination->name }}</h3>
                            @if(!empty($destination->description))
                                <p class="text-xs text-slate-300 line-clamp-2 mt-1.5">{{ $destination->description }}</p>
                            @endif
                            <span class="text-[11px] font-bold text-teal-300 mt-2 inline-block">Explore & Custom Book &rarr;</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="bg-white border border-dashed border-slate-300 rounded-2xl p-10 text-center text-slate-500 text-sm">
                No destinations available yet.
            </div>
        @endif
    </section>

    <!-- TOUR PACKAGES SECTION -->
    <section id="packages" class="py-20 bg-white border-y border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-teal-600">Best Offers</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-1">Featured Tour Packages</h2>
                </div>
                <a href="{{ route('packages.index') }}" class="text-sm font-bold text-teal-600 hover:text-teal-700 inline-flex items-center gap-1">
                    View All Packages &rarr;
                </a>
            </div>

            @if($packages->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($packages as $package)
                        @php
                            $destLabel = $package->custom_destinations ?? ($package->destination->name ?? null);
                        @endphp
                        <div class="bg-slate-50 rounded-2xl overflow-hidden border border-slate-200/80 hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col">
                            <div class="relative h-56 bg-slate-200 overflow-hidden">
                                @if($package->image)
                                    <img src="{{ asset('storage/' . $package->image) }}" alt="{{ $package->title }}" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                                @endif
                                @if($destLabel)
                                    <span class="absolute top-4 left-4 max-w-[75%] inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-900/80 text-white backdrop-blur-sm">
                                        <svg class="w-3.5 h-3.5 text-teal-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                        <span class="truncate">{{ $destLabel }}</span>
                                    </span>
                                @endif
                            </div>

                            <div class="p-6 flex-1 flex flex-col justify-between">
                                <div>
                                    @if(!empty($package->duration))
                                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-slate-500 mb-2">
                                            <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            {{ $package->duration }}
                                        </span>
                                    @endif
                                    <h3 class="text-xl font-bold text-slate-900 mb-2 line-clamp-2">{{ $package->title }}</h3>
                                    <p class="text-sm text-slate-600 line-clamp-3 mb-5">{{ strip_tags($package->description) }}</p>
                                </div>

                                <div class="pt-4 border-t border-slate-200 flex items-center justify-between gap-4">
                                    <div>
                                        <span class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold block">Starting from</span>
                                        <span class="text-lg font-extrabold text-teal-600">IDR {{ number_format($package->price, 0, ',', '.') }}</span>
                                    </div>
                                    <a href="{{ route('packages.detail', $package->slug) }}" class="px-4 py-2.5 rounded-xl text-xs font-bold bg-slate-900 text-white hover:bg-teal-600 transition">
                                        Details & Book
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-slate-50 border border-dashed border-slate-300 rounded-2xl p-10 text-center text-slate-500 text-sm">
                    No tour packages available right now.
                </div>
            @endif
        </div>
    </section>

    <!-- AIRPORT TRANSFER SECTION -->
    <section id="airport-transfer" class="py-20 bg-slate-50 border-b border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-teal-600">Private One-Way Transfer (Flat Rate per Car)</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-1">Bali Airport Transfer</h2>
                </div>
                <a href="{{ route('airport.transfer') }}" class="text-sm font-bold text-teal-600 hover:text-teal-700 inline-flex items-center gap-1">
                    View All Routes & Custom Request &rarr;
                </a>
            </div>

            @if(isset($transfers) && $transfers->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach($transfers as $transfer)
                        <div class="group bg-white rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-xl hover:border-teal-500/40 transition-all duration-300 overflow-hidden flex flex-col justify-between">
                            <div class="h-1.5 w-full bg-gradient-to-r from-teal-500 via-emerald-400 to-teal-600"></div>

                            <div class="p-6">
                                <div class="flex items-center justify-between gap-2 mb-5">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-teal-50 text-teal-700 border border-teal-200/70">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                                        Max {{ $transfer->max_passengers }} Pax
                                    </span>
                                    <span class="inline-flex items-center gap-1 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                        <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                                        1x Trip / Car
                                    </span>
                                </div>

                                <div class="relative pl-6 space-y-4">
                                    <div class="absolute left-[8px] top-2.5 bottom-2.5 w-0.5 border-l-2 border-dashed border-slate-300"></div>

                                    <div class="relative">
                                        <span class="absolute -left-6 top-1 w-4 h-4 rounded-full bg-teal-100 border-2 border-teal-600 flex items-center justify-center">
                                            <span class="w-1.5 h-1.5 rounded-full bg-teal-600"></span>
                                        </span>
                                        <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400 block">Pickup Point</span>
                                        <p class="text-sm font-bold text-slate-800 mt-0.5">{{ $transfer->origin_area }}</p>
                                    </div>

                                    <div class="relative">
                                        <span class="absolute -left-6 top-1 w-4 h-4 rounded-full bg-amber-100 border-2 border-amber-500 flex items-center justify-center">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        </span>
                                        <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400 block">Drop-Off Area</span>
                                        <h3 class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $transfer->area }}</h3>
                                    </div>
                                </div>
                            </div>

                            <div class="relative flex items-center justify-between px-4">
                                <div class="w-5 h-5 rounded-full bg-slate-50 border border-slate-200 -ml-6"></div>
                                <div class="flex-1 border-t border-dashed border-slate-200 mx-2"></div>
                                <div class="w-5 h-5 rounded-full bg-slate-50 border border-slate-200 -mr-6"></div>
                            </div>

                            <div class="px-6 py-4 bg-slate-50/80 flex items-center justify-between gap-3">
                                <div>
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Fixed Rate / Car</span>
                                    <span class="text-lg sm:text-xl font-extrabold text-teal-600">IDR {{ number_format($transfer->price, 0, ',', '.') }}</span>
                                </div>
                                <button type="button"
                                        data-action="{{ route('transfer.book', $transfer->id) }}"
                                        data-route="{{ $transfer->origin_area }} → {{ $transfer->area }}"
                                        data-price="IDR {{ number_format($transfer->price, 0, ',', '.') }}"
                                        data-pax="{{ $transfer->max_passengers }}"
                                        onclick="openHomeTransferModal(this)"
                                        class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-bold bg-slate-900 group-hover:bg-teal-600 text-white transition cursor-pointer">
                                    Select & Book
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white border border-dashed border-slate-300 rounded-2xl p-8 text-center text-slate-500 text-sm">
                    Private airport & hotel transfers available 24/7. <a href="{{ route('airport.transfer') }}" class="text-teal-600 font-bold underline">Check routes &rarr;</a>
                </div>
            @endif
        </div>
    </section>

    <!-- GALLERIES SECTION -->
    <section id="galleries" class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-teal-600">Happy Memories</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-1">Traveler Gallery</h2>
            </div>
            <a href="{{ route('galleries.public') }}" class="text-sm font-bold text-teal-600 hover:text-teal-700 inline-flex items-center gap-1">
                View All Gallery &rarr;
            </a>
        </div>

        @if($galleries->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @foreach($galleries as $gallery)
                    <div class="group bg-white rounded-2xl overflow-hidden border border-slate-200/80 shadow-sm flex flex-col">
                        <div class="aspect-[4/3] bg-slate-200 overflow-hidden">
                            @if($gallery->image)
                                <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="font-bold text-slate-900 text-sm">{{ $gallery->title }}</h3>
                            @if($gallery->description)
                                <p class="text-xs text-slate-500 mt-1">{{ $gallery->description }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white border border-dashed border-slate-300 rounded-2xl p-8 text-center text-sm text-slate-500">
                No photos in gallery yet.
            </div>
        @endif
    </section>

    <!-- TESTIMONIALS & PUBLIC REVIEW FORM SECTION -->
    <section id="testimonials" class="py-20 bg-teal-950 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-teal-400">Traveler Reviews</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold mt-1">What Our Guests Say</h2>
                </div>
                <a href="{{ route('reviews.public') }}" class="text-sm font-bold text-teal-300 hover:text-white inline-flex items-center gap-1">
                    View All Reviews &rarr;
                </a>
            </div>

            @if($testimonials->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-14">
                    @foreach($testimonials as $testimonial)
                        <div class="bg-white/5 border border-white/10 rounded-2xl p-6 backdrop-blur-sm">
                            <div class="flex items-center gap-1 text-amber-400 text-sm mb-4">
                                {{ str_repeat('★', $testimonial->rating ?? 5) }}
                            </div>
                            <p class="text-slate-200 text-sm leading-relaxed mb-6">"{{ $testimonial->review }}"</p>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-teal-500/20 text-teal-300 font-bold flex items-center justify-center">
                                    {{ strtoupper(substr($testimonial->name, 0, 1)) }}
                                </div>
                                <div>
                                    <h4 class="font-bold text-sm text-white">{{ $testimonial->name }}</h4>
                                    <span class="text-xs text-slate-400">{{ $testimonial->country }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="max-w-xl mx-auto bg-white/10 border border-white/15 rounded-3xl p-6 sm:p-8 backdrop-blur-md">
                <h3 class="text-lg font-bold text-white mb-1">Share Your Experience</h3>
                <p class="text-xs text-slate-300 mb-5">Traveled with us? Leave a quick review below.</p>

                @auth
                    <form action="{{ route('client.review.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <input type="text" name="name" value="{{ Auth::user()->role !== 'admin' ? Auth::user()->name : '' }}" required placeholder="Your Name (e.g. John Doe)"
                                   class="w-full px-4 py-2.5 rounded-xl bg-white/10 border border-white/20 text-white placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-teal-400">
                            
                            <input type="text" name="country" value="{{ Auth::user()->role !== 'admin' ? Auth::user()->country : '' }}" required placeholder="Your Country (e.g. Australia)"
                                   class="w-full px-4 py-2.5 rounded-xl bg-white/10 border border-white/20 text-white placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-teal-400">
                        </div>

                        <select name="rating" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-white/20 text-white text-sm focus:outline-none focus:ring-2 focus:ring-teal-400">
                            <option value="5">★★★★★ (5/5 Excellent)</option>
                            <option value="4">★★★★☆ (4/5 Great)</option>
                            <option value="3">★★★☆☆ (3/5 Good)</option>
                            <option value="2">★★☆☆☆ (2/5 Fair)</option>
                            <option value="1">★☆☆☆☆ (1/5 Poor)</option>
                        </select>

                        <textarea name="review" rows="3" required placeholder="Write your review about our service..."
                                  class="w-full px-4 py-2.5 rounded-xl bg-white/10 border border-white/20 text-white placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-teal-400"></textarea>

                        <button type="submit" class="w-full py-3 rounded-xl bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold text-sm transition">
                            Submit Review
                        </button>
                    </form>
                @else
                    <div class="p-6 rounded-2xl bg-white/5 border border-white/15 text-center space-y-3">
                        <p class="text-sm font-bold text-white">Please Login or Sign Up to Leave a Review</p>
                        <p class="text-xs text-slate-300">Create a free traveler account once so your details auto-fill on every review and trip.</p>
                        <div class="flex items-center justify-center gap-3 pt-1">
                            <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl text-xs font-bold border border-white/25 text-white hover:bg-white/10 transition">
                                Login
                            </a>
                            <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-teal-500 hover:bg-teal-400 text-slate-950 transition">
                                Sign Up
                            </a>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </section>

    <!-- DIRECT AIRPORT TRANSFER BOOKING MODAL ON HOME -->
    <div id="homeTransferModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 backdrop-blur-sm p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-slate-200 relative">
            <button type="button" onclick="closeHomeTransferModal()" class="absolute top-5 right-5 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <span class="text-[11px] font-bold uppercase tracking-wider text-teal-600">Book Private Transfer</span>
            <h3 id="homeModalRouteTitle" class="text-xl font-extrabold text-slate-900 mt-1">Route</h3>
            <p id="homeModalPrice" class="text-xs sm:text-sm font-bold text-teal-600 mt-0.5 mb-5">Fixed Rate</p>

            @auth
                <form id="homeTransferForm" method="POST" autocomplete="off" class="space-y-4">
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
                            <input type="number" id="homeModalParticipants" name="participants" value="2" min="1" max="10" required
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none">
                        </div>
                    </div>

                    <p class="text-[11px] text-slate-400">Price is flat per one-way vehicle trip (not charged per person).</p>

                    <button type="submit" class="w-full py-3.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm shadow-md transition mt-2">
                        Confirm & Continue to WhatsApp
                    </button>
                </form>
            @else
                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 text-center space-y-3">
                    <p class="text-sm font-bold text-slate-800">Please Login or Sign Up to Book</p>
                    <p class="text-xs text-slate-500">Save your contact details once so future bookings only take seconds.</p>
                    <div class="flex items-center justify-center gap-3 pt-1">
                        <a href="{{ route('login') }}" class="flex-1 py-2.5 rounded-xl text-xs font-bold border border-slate-300 text-slate-700 hover:bg-slate-100 transition">Login</a>
                        <a href="{{ route('register') }}" class="flex-1 py-2.5 rounded-xl text-xs font-bold bg-teal-600 text-white hover:bg-teal-700 transition">Sign Up</a>
                    </div>
                </div>
            @endauth
        </div>
    </div>

    <!-- FLOATING WHATSAPP DIRECT INQUIRY BUTTON -->
    @php
        $floatingWa = preg_replace('/[^0-9]/', '', $setting->whatsapp ?? '6281234567890');
        if (str_starts_with($floatingWa, '0')) {
            $floatingWa = '62' . substr($floatingWa, 1);
        }
        $floatingMsg = "Hello *" . ($setting->site_name ?? 'Bali Bali Go Trip') . "*! I visited your website and would like to ask a few questions about planning a trip to Bali.";
    @endphp
    <a href="https://wa.me/{{ $floatingWa }}?text={{ urlencode($floatingMsg) }}"
       target="_blank"
       aria-label="Chat on WhatsApp"
       class="fixed bottom-6 right-6 z-40 group flex items-center gap-2.5 bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-3.5 rounded-full shadow-xl shadow-emerald-600/30 transition-all duration-300">
        <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
            <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824z"/>
            <path d="M12 0C5.373 0 0 5.373 0 12c0 2.625.846 5.059 2.284 7.034L.789 23.48l4.596-1.464A11.946 11.946 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818c-2.163 0-4.172-.702-5.805-1.889l-2.735.871.888-2.646A9.776 9.776 0 012.182 12c0-5.414 4.404-9.818 9.818-9.818 5.414 0 9.818 4.404 9.818 9.818 0 5.414-4.404 9.818-9.818 9.818z"/>
        </svg>
        <span class="text-xs font-extrabold tracking-wide pr-1">Chat WhatsApp</span>
    </a>

    <!-- CONTACT FOOTER -->
    <footer class="bg-slate-950 text-slate-400 py-14 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-8">
            <div>
                <span class="text-white font-extrabold text-xl">{{ $setting->site_name ?? 'Bali Bali Go Trip' }}</span>
                <p class="text-sm text-slate-400 mt-2 leading-relaxed max-w-md">
                    {{ $setting->address ?? 'Bali, Indonesia' }}
                </p>
                <div class="mt-4 flex flex-wrap gap-4 text-xs text-slate-300">
                    @if(!empty($setting->phone)) <span>Tel: {{ $setting->phone }}</span> @endif
                    @if(!empty($setting->whatsapp)) <span>WhatsApp: {{ $setting->whatsapp }}</span> @endif
                    @if(!empty($setting->email)) <span>Email: {{ $setting->email }}</span> @endif
                </div>
            </div>

            <p class="text-xs text-slate-600">
                &copy; {{ date('Y') }} {{ $setting->site_name ?? 'Bali Bali Go Trip' }}. All rights reserved.
            </p>
        </div>
    </footer>

    <script>
        function openHomeTransferModal(btn) {
            const actionUrl = btn.getAttribute('data-action');
            const routeTitle = btn.getAttribute('data-route');
            const priceText = btn.getAttribute('data-price');
            const maxPax = parseInt(btn.getAttribute('data-pax'));

            const form = document.getElementById('homeTransferForm');
            if (form) {
                form.reset();
                form.action = actionUrl;
            }

            document.getElementById('homeModalRouteTitle').innerText = routeTitle;
            document.getElementById('homeModalPrice').innerText = 'One-Way Fixed Rate: ' + priceText + ' (Max ' + maxPax + ' Pax)';
            
            const paxInput = document.getElementById('homeModalParticipants');
            if (paxInput) {
                paxInput.max = maxPax;
                paxInput.value = Math.min(2, maxPax);
            }

            const modal = document.getElementById('homeTransferModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeHomeTransferModal() {
            const modal = document.getElementById('homeTransferModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.getElementById('homeTransferModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeHomeTransferModal();
            }
        });

        window.addEventListener('pageshow', function() {
            const form = document.getElementById('homeTransferForm');
            if (form) form.reset();
            closeHomeTransferModal();
        });
    </script>

</body>
</html>