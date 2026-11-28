<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destinations — {{ $setting->site_name ?? 'Bali Bali Go Trip' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    @include('partials.navbar')

    <section class="bg-slate-900 text-white py-14 text-center">
        <div class="max-w-4xl mx-auto px-4">
            <span class="text-xs font-bold uppercase tracking-widest text-teal-400">Discover Bali</span>
            <h1 class="text-3xl sm:text-5xl font-extrabold mt-2">All Bali Destinations</h1>
            <p class="text-slate-300 text-sm sm:text-base mt-2">Click any destination to view photos, map location, and book a flexible custom trip.</p>
        </div>
    </section>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 py-14">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($destinations as $destination)
                <a href="{{ route('destinations.detail', $destination->id) }}" class="group bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm hover:shadow-xl transition flex flex-col">
                    <div class="h-60 bg-slate-200 overflow-hidden">
                        <img src="{{ asset('storage/' . $destination->image) }}" alt="{{ $destination->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <h2 class="text-xl font-extrabold text-slate-900 group-hover:text-teal-600 transition">{{ $destination->name }}</h2>
                            <p class="text-sm text-slate-600 line-clamp-3 mt-2">{{ $destination->description }}</p>
                        </div>
                        <span class="text-xs font-bold text-teal-600 mt-5 inline-block">Explore Spot & Custom Book &rarr;</span>
                    </div>
                </a>
            @endforeach
        </div>
    </main>

    <footer class="bg-slate-950 text-slate-400 py-8 border-t border-slate-800 text-center text-xs">
        &copy; {{ date('Y') }} {{ $setting->site_name ?? 'Bali Bali Go Trip' }}. All rights reserved.
    </footer>
</body>
</html>