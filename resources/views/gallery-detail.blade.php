<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $gallery->title }} — {{ $setting->site_name ?? 'Bali Bali Go Trip' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">
    <header class="bg-white border-b border-slate-200 sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 h-20 flex items-center justify-between">
            <a href="{{ route('home') }}" class="font-extrabold text-lg text-slate-900">{{ $setting->site_name ?? 'Bali Bali Go Trip' }}</a>
            <a href="{{ route('home') }}#galleries" class="px-4 py-2 rounded-full text-xs font-semibold border border-slate-300 hover:bg-slate-100">&larr; Back to Gallery</a>
        </div>
    </header>

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 py-10 space-y-8">
        <!-- Foto Utama & Grid Foto Tambahan -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="{{ !empty($gallery->extra_images) ? 'md:col-span-2' : 'md:col-span-3' }} h-80 sm:h-96 rounded-3xl overflow-hidden bg-slate-200 shadow-sm">
                <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover">
            </div>

            @if(!empty($gallery->extra_images) && count($gallery->extra_images) > 0)
                <div class="grid grid-cols-2 md:grid-cols-1 gap-4 max-h-96 overflow-y-auto">
                    @foreach($gallery->extra_images as $extra)
                        <div class="h-44 rounded-2xl overflow-hidden bg-slate-200 shadow-sm">
                            <img src="{{ asset('storage/' . $extra) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Deskripsi & Maps -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            <div class="lg:col-span-2 bg-white rounded-3xl p-8 border border-slate-200 shadow-sm">
                <span class="text-xs font-bold uppercase tracking-wider text-teal-600">Destination Guide & Custom Trip</span>
                <h1 class="text-3xl font-extrabold text-slate-900 mt-1 mb-4">{{ $gallery->title }}</h1>
                <div class="text-slate-600 text-sm sm:text-base leading-relaxed whitespace-pre-line">
                    {{ $gallery->description ?? 'Explore this beautiful spot in Bali with our private flexible custom trip.' }}
                </div>

                @php
                    $wa = preg_replace('/[^0-9]/', '', $setting->whatsapp ?? '6281234567890');
                    if (str_starts_with($wa, '0')) $wa = '62' . substr($wa, 1);
                    $customText = urlencode("Hello! I would like to request a Custom Trip to *{$gallery->title}*.");
                @endphp

                <div class="mt-8 pt-6 border-t border-slate-100">
                    <a href="https://wa.me/{{ $wa }}?text={{ $customText }}" target="_blank"
                       class="inline-flex items-center justify-center px-6 py-3.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm shadow-md transition">
                        Book Custom Trip to This Spot via WhatsApp &rarr;
                    </a>
                </div>
            </div>

            <!-- Google Maps Lokasi Spot Wisata -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm">
                <h2 class="text-base font-bold text-slate-900 mb-3">📍 Location Map</h2>
                <div class="rounded-2xl overflow-hidden h-64 bg-slate-100 border border-slate-200">
                    @if(!empty($gallery->google_maps))
                        {!! $gallery->google_maps !!}
                    @else
                        <div class="w-full h-full flex items-center justify-center text-xs text-slate-400 p-4 text-center">
                            Map location not set yet.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </main>
</body>
</html>