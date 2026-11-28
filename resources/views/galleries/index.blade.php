<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Traveler Gallery — {{ $setting->site_name ?? 'Bali Bali Go Trip' }}</title>
    <link rel="icon" type="image/png" href="{{ !empty($setting->logo) ? asset('storage/' . $setting->logo) : 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=150&q=80' }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    @include('partials.navbar')

    <!-- HERO BANNER (BALI TROPICAL WATERFALL) -->
    <section class="relative bg-slate-900 text-white py-16 sm:py-20 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1544644181-1484b3fdfc62?auto=format&fit=crop&w=1920&q=80" 
             alt="Bali Traveler Gallery" 
             class="absolute inset-0 w-full h-full object-cover object-center opacity-50">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/50 to-slate-900/35"></div>

        <div class="relative max-w-4xl mx-auto px-4 text-center">
            <span class="inline-block px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-widest bg-teal-500/20 text-teal-300 border border-teal-400/30 mb-3">
                Memories Made in Bali
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight drop-shadow-sm">Our Travelers' Moments</h1>
            <p class="text-slate-100 text-sm sm:text-base max-w-xl mx-auto mt-3">
                Explore beautiful moments and unforgettable experiences shared by our travelers throughout their journeys across Bali.
            </p>
        </div>
    </section>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-14">
        @if($galleries->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @foreach($galleries as $gallery)
                    <div class="bg-white rounded-2xl overflow-hidden border border-slate-200/80 shadow-sm hover:shadow-lg transition duration-300">
                        <div class="aspect-[4/3] bg-slate-200 overflow-hidden">
                            <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover hover:scale-105 transition duration-500">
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
            <div class="bg-white border border-dashed border-slate-300 rounded-2xl p-10 text-center text-sm text-slate-500">
                No photos in gallery yet.
            </div>
        @endif
    </main>

    <footer class="bg-slate-950 text-slate-400 py-8 border-t border-slate-800 text-center text-xs">
        &copy; {{ date('Y') }} {{ $setting->site_name ?? 'Bali Bali Go Trip' }}. All rights reserved.
    </footer>
</body>
</html>