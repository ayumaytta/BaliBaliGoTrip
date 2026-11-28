<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $package->title }} — Bali Bali Go Trip</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    <!-- NAVBAR -->
    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <span class="w-10 h-10 rounded-xl bg-teal-600 text-white flex items-center justify-center font-extrabold text-xl shadow-sm">B</span>
                    <div>
                        <span class="font-extrabold text-lg tracking-tight text-slate-900 block leading-none">Bali Bali Go Trip</span>
                        <span class="text-[11px] font-medium text-teal-600 tracking-wider uppercase">Tour & Travel</span>
                    </div>
                </a>

                <div class="flex items-center gap-3">
                    <a href="{{ route('packages.index') }}" class="px-4 py-2 rounded-full text-xs font-semibold text-slate-700 border border-slate-300 hover:bg-slate-100 transition">
                        &larr; Semua Paket
                    </a>
                </div>
            </div>
        </div>
    </header>

    @php
        $mainImage = $package->image 
            ? (Str::startsWith($package->image, ['http://', 'https://']) ? $package->image : asset('storage/' . $package->image))
            : 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1200&q=80';
    @endphp

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <!-- BREADCRUMB & JUDUL -->
        <div class="mb-6">
            <div class="flex flex-wrap items-center gap-2 text-xs font-semibold text-slate-500 mb-3">
                <a href="{{ route('home') }}" class="hover:text-teal-600">Beranda</a>
                <span>/</span>
                <a href="{{ route('packages.index') }}" class="hover:text-teal-600">Paket Tour</a>
                <span>/</span>
                <span class="text-slate-800">{{ $package->title }}</span>
            </div>

            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-4">
                {{ $package->title }}
            </h1>

            <div class="flex flex-wrap items-center gap-4 text-sm text-slate-600">
                @if($package->destination)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-teal-50 text-teal-700 font-semibold text-xs border border-teal-200">
                        📍 {{ $package->destination->name }}
                    </span>
                @endif
                @if($package->duration)
                    <span class="inline-flex items-center gap-1.5 font-medium">
                        ⏱ {{ $package->duration }}
                    </span>
                @endif
                @if($package->rating)
                    <span class="inline-flex items-center gap-1 font-semibold text-slate-800">
                        ⭐ {{ $package->rating }}
                        <span class="text-slate-500 font-normal">({{ $package->total_reviews ?? 0 }} reviews)</span>
                    </span>
                @endif
            </div>
        </div>

        <!-- LAYOUT 2 KOLOM -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            
            <!-- KOLOM KIRI -->
            <div class="lg:col-span-2 space-y-8">
                <div class="rounded-2xl overflow-hidden bg-slate-200 shadow-sm aspect-[16/9]">
                    <img src="{{ $mainImage }}" alt="{{ $package->title }}" class="w-full h-full object-cover">
                </div>

                <!-- Deskripsi -->
                <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
                    <h2 class="text-xl font-bold text-slate-900 mb-4">Deskripsi Perjalanan</h2>
                    <div class="text-slate-600 text-sm sm:text-base leading-relaxed whitespace-pre-line">
                        {{ $package->description }}
                    </div>
                </div>

                <!-- Gallery Foto Paket -->
                @if($package->images && $package->images->count() > 0)
                    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
                        <h2 class="text-xl font-bold text-slate-900 mb-4">Galeri Destinasi</h2>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                            @foreach($package->images as $image)
                                <div class="aspect-[4/3] rounded-xl overflow-hidden bg-slate-100">
                                    <img src="{{ asset('storage/' . $image->image) }}" alt="Gallery {{ $package->title }}" class="w-full h-full object-cover hover:scale-105 transition duration-300">
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Fasilitas -->
                @if($package->facilities && $package->facilities->count() > 0)
                    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
                        <h2 class="text-xl font-bold text-slate-900 mb-4">Fasilitas Termasuk</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($package->facilities as $facility)
                                <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                                    <span class="w-6 h-6 rounded-full bg-teal-100 text-teal-700 flex items-center justify-center text-xs font-bold shrink-0">✓</span>
                                    <span class="text-sm font-medium text-slate-700">{{ $facility->facility }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Itinerary -->
                @if($package->itineraries && $package->itineraries->count() > 0)
                    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
                        <h2 class="text-xl font-bold text-slate-900 mb-6">Rencana Perjalanan (Itinerary)</h2>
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

            <!-- KOLOM KANAN: SIDEBAR BOOKING -->
            <div class="lg:sticky lg:top-28 bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-lg">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block">Harga Paket Mulai Dari</span>
                <div class="flex items-baseline gap-1.5 mt-1 mb-6 pb-6 border-b border-slate-100">
                    <span class="text-3xl font-extrabold text-teal-600">
                        Rp {{ number_format($package->price, 0, ',', '.') }}
                    </span>
                    <span class="text-xs text-slate-500 font-medium">/ orang</span>
                </div>

                <ul class="space-y-3 text-sm text-slate-600 mb-6">
                    <li class="flex items-center justify-between">
                        <span>Destinasi</span>
                        <span class="font-semibold text-slate-900">{{ $package->destination->name ?? 'Bali' }}</span>
                    </li>
                    <li class="flex items-center justify-between">
                        <span>Durasi</span>
                        <span class="font-semibold text-slate-900">{{ $package->duration ?? '-' }}</span>
                    </li>
                    <li class="flex items-center justify-between">
                        <span>Konfirmasi</span>
                        <span class="font-semibold text-teal-600">Instan & Mudah</span>
                    </li>
                </ul>

                <a href="{{ route('booking.create', $package->slug) }}" 
                   class="w-full block text-center py-4 px-6 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm tracking-wide uppercase shadow-md shadow-teal-600/20 transition">
                    Book Now
                </a>

                <p class="text-[11px] text-center text-slate-400 mt-4">
                    Bebas biaya pembatalan hingga 24 jam sebelum jadwal keberangkatan.
                </p>
            </div>

        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-slate-950 text-slate-400 py-8 border-t border-slate-800 text-center text-xs mt-12">
        &copy; {{ date('Y') }} Bali Bali Go Trip. All rights reserved.
    </footer>

</body>
</html>