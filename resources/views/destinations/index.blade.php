<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destinations in Bali — {{ $setting->site_name ?? 'Bali Bali Go Trip' }}</title>
    <link rel="icon" type="image/png" href="{{ !empty($setting->logo) ? asset('storage/' . $setting->logo) : 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=150&q=80' }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    @include('partials.navbar')

    <!-- HERO BANNER (BALI NATURE: ULUN DANU BERATAN LAKE & MISTY MOUNTAINS) -->
    <section class="relative bg-slate-900 text-white py-16 sm:py-20 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1920&q=80" 
             alt="Bali Nature Destinations" 
             class="absolute inset-0 w-full h-full object-cover object-center opacity-50">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/50 to-slate-900/35"></div>

        <div class="relative max-w-4xl mx-auto px-4 text-center">
            <span class="inline-block px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-widest bg-teal-500/20 text-teal-300 border border-teal-400/30 mb-3">
                Discover the Beauty of the Island of Gods
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight drop-shadow-sm">Explore Bali's Most Beautiful Destinations</h1>
            <p class="text-slate-100 text-sm sm:text-base max-w-xl mx-auto mt-3">
                From breathtaking beaches and iconic temples to beautiful rice terraces and hidden waterfalls, discover the incredible places that make Bali a paradise worth exploring.
            </p>
        </div>
    </section>

    <!-- DESTINATIONS GRID -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-14">
        @if($destinations->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($destinations as $destination)
                    <a href="{{ route('destinations.detail', $destination->id) }}"
                       class="group bg-white rounded-3xl overflow-hidden border border-slate-200/90 shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col">
                        <div class="relative h-64 bg-slate-200 overflow-hidden">
                            <img src="{{ !empty($destination->image) ? asset('storage/' . $destination->image) : 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1000&q=80' }}"
                                 alt="{{ $destination->name }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-transparent to-transparent"></div>
                            <span class="absolute bottom-4 left-4 inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-900/75 text-white backdrop-blur-sm border border-white/15">
                                <svg class="w-3.5 h-3.5 text-teal-400" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                Bali, Indonesia
                            </span>
                        </div>

                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <h2 class="text-xl font-extrabold text-slate-900 group-hover:text-teal-600 transition mb-2">
                                    {{ $destination->name }}
                                </h2>
                                @if(!empty($destination->description))
                                    <p class="text-sm text-slate-600 line-clamp-3 leading-relaxed">
                                        {{ $destination->description }}
                                    </p>
                                @endif
                            </div>

                            <div class="pt-5 mt-5 border-t border-slate-100 flex items-center justify-between">
                                <span class="text-xs font-bold text-teal-600 group-hover:translate-x-1 transition inline-flex items-center gap-1">
                                    View Details &amp; Custom Trip &rarr;
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="bg-white border border-dashed border-slate-300 rounded-3xl p-12 text-center">
                <p class="text-slate-600 font-semibold text-base">No destinations available yet.</p>
                <a href="{{ route('home') }}" class="inline-block mt-4 px-5 py-2.5 rounded-full text-xs font-bold bg-teal-600 text-white hover:bg-teal-700">
                    Back to Home
                </a>
            </div>
        @endif
    </main>

    <footer class="bg-slate-950 text-slate-400 py-8 border-t border-slate-800 text-center text-xs">
        &copy; {{ date('Y') }} {{ $setting->site_name ?? 'Bali Bali Go Trip' }}. All rights reserved.
    </footer>

</body>
</html>