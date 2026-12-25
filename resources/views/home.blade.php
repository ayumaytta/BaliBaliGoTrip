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
                        {{ $setting->about ?? 'Your Bali adventure starts here! Discover beautiful landscapes, unique traditions, and unforgettable moments across the Island of the Gods.' }}
                    </p>
                    <div class="flex flex-wrap items-center gap-3.5 mt-8">
                        <a href="{{ route('packages.index') }}"
                        class="px-6 py-3.5 rounded-full text-xs sm:text-sm font-bold bg-teal-600 hover:bg-teal-500 text-white shadow-lg shadow-teal-950/30 transition whitespace-nowrap shrink-0">
                            Explore Tour Packages
                        </a>

                        <a href="{{ route('airport.transfer') }}"
                        class="px-6 py-3.5 rounded-full text-xs sm:text-sm font-bold bg-white/15 hover:bg-white/25 text-white border border-white/25 backdrop-blur-md transition whitespace-nowrap shrink-0">
                            Airport Transfer
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TOUR PACKAGES SECTION -->
    <section id="packages" class="py-20 bg-white border-y border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-teal-600">Best Offers</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-1">Featured Tour Packages</h2>
                </div>
                <a href="{{ route('packages.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold text-teal-700 bg-teal-50 border border-teal-200 hover:bg-teal-600 hover:text-white hover:border-teal-600 transition whitespace-nowrap shrink-0 self-start md:self-auto">
                    <span>View All Packages</span>
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                </a>
            </div>

            @if($packages->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($packages as $package)
                        @php
                            $destLabel = $package->custom_destinations ?? null;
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
                                    <a href="{{ route('packages.detail', $package->slug) }}" class="px-4 py-2.5 rounded-xl text-xs font-bold bg-slate-900 text-white hover:bg-teal-600 transition whitespace-nowrap shrink-0">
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
                <a href="{{ route('airport.transfer') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold text-teal-700 bg-teal-50 border border-teal-200 hover:bg-teal-600 hover:text-white hover:border-teal-600 transition whitespace-nowrap shrink-0 self-start md:self-auto">
                    <span>View All Routes</span>
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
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
                                        class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-bold bg-slate-900 group-hover:bg-teal-600 text-white transition cursor-pointer whitespace-nowrap shrink-0">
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
    <section id="galleries" class="py-16 sm:py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 sm:mb-12 gap-3 sm:gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-teal-600">Happy Memories</span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mt-1">Traveler Gallery</h2>
            </div>
            <a href="{{ route('galleries.public') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold text-teal-700 bg-teal-50 border border-teal-200 hover:bg-teal-600 hover:text-white hover:border-teal-600 transition whitespace-nowrap shrink-0 self-start md:self-auto">
                <span>View All Gallery</span>
                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                </svg>
            </a>
        </div>

        @if($galleries->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-3 gap-3 sm:gap-6">
                @foreach($galleries as $gallery)
                    @php
                        $galleryImg = $gallery->image ? asset('storage/' . $gallery->image) : '';
                        $galleryTitle = $gallery->title ?? 'Bali Bali Go Trip Guest';
                        $galleryDesc = $gallery->description ?? '';
                    @endphp
                    <button type="button"
                            data-img="{{ $galleryImg }}"
                            data-title="{{ $galleryTitle }}"
                            data-desc="{{ $galleryDesc }}"
                            onclick="openGalleryLightbox(this)"
                            class="group bg-white rounded-2xl overflow-hidden border border-slate-200/80 shadow-sm hover:shadow-md transition text-left focus:outline-none cursor-zoom-in flex flex-col">
                        <div class="relative w-full aspect-[4/3] bg-slate-200 overflow-hidden">
                            @if($gallery->image)
                                <img src="{{ $galleryImg }}" alt="{{ $galleryTitle }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @endif
                            <div class="absolute inset-0 bg-slate-950/0 group-hover:bg-slate-950/20 transition flex items-center justify-center">
                                <span class="opacity-0 group-hover:opacity-100 transition bg-slate-900/75 text-white text-[11px] font-bold px-3 py-1.5 rounded-full backdrop-blur-xs">
                                    View Photo
                                </span>
                            </div>
                        </div>
                        <div class="p-3 sm:p-4">
                            <h3 class="font-bold text-slate-900 text-xs sm:text-sm line-clamp-1">{{ $galleryTitle }}</h3>
                            @if($galleryDesc)
                                <p class="text-[11px] sm:text-xs text-slate-500 mt-1 line-clamp-2">{{ $galleryDesc }}</p>
                            @endif
                        </div>
                    </button>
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
                <a href="{{ route('reviews.public') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold text-teal-200 bg-white/10 border border-white/20 hover:bg-teal-500 hover:text-slate-950 hover:border-teal-500 transition whitespace-nowrap shrink-0 self-start md:self-auto">
                    <span>View All Reviews</span>
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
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

    <!-- LIGHTBOX MODAL TRAVELER GALLERY -->
    <div id="galleryLightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/85 backdrop-blur-sm p-4">
        <div class="bg-white rounded-3xl max-w-3xl w-full overflow-hidden shadow-2xl border border-slate-200 relative">
            <button type="button"
                    onclick="closeGalleryLightbox()"
                    class="absolute top-3 right-3 z-10 w-9 h-9 rounded-full bg-slate-900/75 hover:bg-slate-900 text-white flex items-center justify-center transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
            <div class="bg-slate-900 flex items-center justify-center max-h-[70vh] overflow-hidden">
                <img id="galleryLightboxImg" src="" alt="Preview" class="w-full h-full object-contain max-h-[70vh]">
            </div>
            <div class="p-5 bg-white">
                <h3 id="galleryLightboxTitle" class="text-base sm:text-lg font-extrabold text-slate-900"></h3>
                <p id="galleryLightboxDesc" class="text-xs sm:text-sm text-slate-600 mt-1 hidden"></p>
            </div>
        </div>
    </div>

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

    <!-- COMPANY PROFILE & CONNECT FOOTER (AESTHETIC SECTION) -->
    @php
        $footerWa = preg_replace('/[^0-9]/', '', $setting->whatsapp ?? '6281234567890');
        if (str_starts_with($footerWa, '0')) {
            $footerWa = '62' . substr($footerWa, 1);
        }
        $igUrl = !empty($setting->instagram)
            ? (Str::startsWith($setting->instagram, ['http://', 'https://']) ? $setting->instagram : 'https://instagram.com/' . ltrim($setting->instagram, '@/'))
            : null;
        $ttUrl = !empty($setting->tiktok)
            ? (Str::startsWith($setting->tiktok, ['http://', 'https://']) ? $setting->tiktok : 'https://tiktok.com/@' . ltrim($setting->tiktok, '@/'))
            : null;
        $fbUrl = !empty($setting->facebook)
            ? (Str::startsWith($setting->facebook, ['http://', 'https://']) ? $setting->facebook : 'https://facebook.com/' . ltrim($setting->facebook, '/'))
            : null;
    @endphp
    <footer id="about-us" class="relative bg-slate-950 text-slate-300 overflow-hidden border-t border-slate-800/80">
        <!-- Subtle Ambient Glow Background -->
        <div class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full bg-teal-500/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -right-24 w-96 h-96 rounded-full bg-emerald-500/10 blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-12">
            <!-- Aesthetic Profile Card -->
            <div class="rounded-3xl bg-white/[0.03] border border-white/10 backdrop-blur-md p-7 sm:p-10 lg:p-12 shadow-2xl">
                <div class="flex flex-col lg:flex-row items-center lg:items-start justify-between gap-10">
                    
                    <!-- Left: Large Aesthetic Logo + Company Profile Description -->
                    <div class="flex flex-col sm:flex-row items-center sm:items-start text-center sm:text-left gap-6 sm:gap-8 max-w-2xl">
                        <div class="relative shrink-0 group">
                            <div class="absolute -inset-1.5 rounded-full bg-gradient-to-tr from-teal-400 via-emerald-400 to-amber-300 opacity-75 blur-sm group-hover:opacity-100 transition duration-500"></div>
                            <img src="{{ !empty($setting->logo) ? asset('storage/' . $setting->logo) : 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=300&q=80' }}"
                                 alt="{{ $setting->site_name ?? 'Bali Bali Go Trip' }}"
                                 class="relative w-24 h-24 sm:w-28 sm:h-28 rounded-full object-cover border-4 border-slate-950 shadow-xl">
                        </div>

                        <div class="space-y-3">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-widest bg-teal-500/15 text-teal-300 border border-teal-400/25">
                                Official Local Bali Travel Partner
                            </span>
                            <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                                {{ $setting->site_name ?? 'Bali Bali Go Trip' }}
                            </h2>
                            <p class="text-sm text-slate-300/90 leading-relaxed">
                                {{ $setting->about ?? 'Your trusted local tour & private transfer partner in Bali. Experience personalized itineraries, friendly English-speaking drivers, and unforgettable island memories.' }}
                            </p>

                            <!-- Contact Pills -->
                            <div class="pt-2 flex flex-wrap items-center justify-center sm:justify-start gap-3 text-xs">
                                @if(!empty($setting->whatsapp))
                                    <a href="https://wa.me/{{ $footerWa }}" target="_blank"
                                       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-emerald-500/15 hover:bg-emerald-500/25 text-emerald-300 border border-emerald-400/30 font-semibold transition">
                                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                        <span>WA: {{ $setting->whatsapp }}</span>
                                    </a>
                                @endif

                                @if(!empty($setting->email))
                                    <a href="mailto:{{ $setting->email }}"
                                       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-white/5 hover:bg-white/10 text-slate-200 border border-white/10 font-medium transition">
                                        <svg class="w-3.5 h-3.5 text-teal-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                                        <span>{{ $setting->email }}</span>
                                    </a>
                                @endif

                                @if(!empty($setting->address))
                                    <span class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-white/5 text-slate-300 border border-white/10">
                                        <svg class="w-3.5 h-3.5 text-teal-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                        <span>{{ $setting->address }}</span>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Right: Social Media & Quick Navigation -->
                    <div class="flex flex-col items-center lg:items-end justify-between gap-6 w-full lg:w-auto pt-6 lg:pt-0 border-t lg:border-t-0 border-white/10">
                        <div class="text-center lg:text-right">
                            <span class="text-xs font-bold uppercase tracking-widest text-teal-400 block">Follow & Connect</span>
                            <p class="text-xs text-slate-400 mt-1">See our latest Bali trips & traveler stories</p>
                        </div>

                        <!-- Social Media Icon Buttons -->
                        <div class="flex items-center gap-3.5">
                            <!-- WhatsApp -->
                            <a href="https://wa.me/{{ $footerWa }}" target="_blank" aria-label="WhatsApp" title="Chat on WhatsApp"
                               class="w-12 h-12 rounded-2xl bg-white/5 hover:bg-emerald-500 border border-white/10 hover:border-emerald-400 text-white flex items-center justify-center shadow-lg hover:-translate-y-1 transition duration-300">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                    <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824z"/>
                                    <path d="M12 0C5.373 0 0 5.373 0 12c0 2.625.846 5.059 2.284 7.034L.789 23.48l4.596-1.464A11.946 11.946 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818c-2.163 0-4.172-.702-5.805-1.889l-2.735.871.888-2.646A9.776 9.776 0 012.182 12c0-5.414 4.404-9.818 9.818-9.818 5.414 0 9.818 4.404 9.818 9.818 0 5.414-4.404 9.818-9.818 9.818z"/>
                                </svg>
                            </a>

                            <!-- Instagram -->
                            <a href="{{ $igUrl ?? 'https://instagram.com' }}" target="_blank" aria-label="Instagram" title="Follow us on Instagram"
                               class="w-12 h-12 rounded-2xl bg-white/5 hover:bg-gradient-to-tr hover:from-amber-500 hover:via-pink-600 hover:to-purple-600 border border-white/10 hover:border-pink-400 text-white flex items-center justify-center shadow-lg hover:-translate-y-1 transition duration-300">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                </svg>
                            </a>

                            <!-- TikTok -->
                            <a href="{{ $ttUrl ?? 'https://tiktok.com' }}" target="_blank" aria-label="TikTok" title="Follow us on TikTok"
                               class="w-12 h-12 rounded-2xl bg-white/5 hover:bg-teal-500 hover:text-slate-950 border border-white/10 hover:border-teal-400 text-white flex items-center justify-center shadow-lg hover:-translate-y-1 transition duration-300">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                    <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                                </svg>
                            </a>

                            <!-- Facebook -->
                            <a href="{{ $fbUrl ?? 'https://facebook.com' }}" target="_blank" aria-label="Facebook" title="Follow us on Facebook"
                               class="w-12 h-12 rounded-2xl bg-white/5 hover:bg-blue-600 border border-white/10 hover:border-blue-500 text-white flex items-center justify-center shadow-lg hover:-translate-y-1 transition duration-300">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                    <path d="M22.675 0h-21.35c-.732 0-1.325.593-1.325 1.325v21.351c0 .731.593 1.324 1.325 1.324h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12v9.293h6.116c.73 0 1.323-.593 1.323-1.325v-21.35c0-.732-.593-1.325-1.325-1.325z"/>
                                </svg>
                            </a>
                        </div>

                        <!-- Quick Links -->
                        <div class="flex flex-wrap items-center justify-center lg:justify-end gap-4 text-xs text-slate-400">
                            <a href="{{ route('packages.index') }}" class="hover:text-teal-400 transition">Tour Packages</a>
                            <span>•</span>
                            <a href="{{ route('airport.transfer') }}" class="hover:text-teal-400 transition">Airport Transfer</a>
                            <span>•</span>
                            <a href="{{ route('galleries.public') }}" class="hover:text-teal-400 transition">Gallery</a>
                            <span>•</span>
                            <a href="{{ route('reviews.public') }}" class="hover:text-teal-400 transition">Reviews</a>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Bottom Copyright Bar -->
            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} {{ $setting->site_name ?? 'Bali Bali Go Trip' }}. All rights reserved.</p>
                <p>Curated Private Bali Tours &amp; Airport Transfers</p>
            </div>
        </div>
    </footer>

    <script>
        function openGalleryLightbox(btn) {
            const img = btn.getAttribute('data-img');
            const title = btn.getAttribute('data-title');
            const desc = btn.getAttribute('data-desc');

            if (!img) return;

            document.getElementById('galleryLightboxImg').src = img;
            document.getElementById('galleryLightboxTitle').textContent = title;

            const descEl = document.getElementById('galleryLightboxDesc');
            if (desc && desc.trim() !== '') {
                descEl.textContent = desc;
                descEl.classList.remove('hidden');
            } else {
                descEl.textContent = '';
                descEl.classList.add('hidden');
            }

            const modal = document.getElementById('galleryLightbox');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function closeGalleryLightbox() {
            const modal = document.getElementById('galleryLightbox');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        document.getElementById('galleryLightbox').addEventListener('click', function(e) {
            if (e.target === this) {
                closeGalleryLightbox();
            }
        });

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

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeGalleryLightbox();
                closeHomeTransferModal();
            }
        });

        window.addEventListener('pageshow', function() {
            const form = document.getElementById('homeTransferForm');
            if (form) form.reset();
            closeHomeTransferModal();
            closeGalleryLightbox();
        });
    </script>

</body>
</html>