<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Traveler Gallery — {{ $setting->site_name ?? 'Bali Bali Go Trip' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">
    <header class="bg-white/95 backdrop-blur-md border-b border-slate-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 h-20 flex items-center justify-between">
            <a href="{{ route('home') }}" class="font-extrabold text-lg text-slate-900">{{ $setting->site_name ?? 'Bali Bali Go Trip' }}</a>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-semibold border border-slate-300 hover:bg-slate-100">
                &larr; Back to Home
            </a>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 py-12">
        <div class="mb-10">
            <span class="text-xs font-bold uppercase tracking-widest text-teal-600">Happy Memories</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-1">All Traveler Gallery</h1>
        </div>

        @if($galleries->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @foreach($galleries as $gallery)
                    <div class="bg-white rounded-2xl overflow-hidden border border-slate-200/80 shadow-sm">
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