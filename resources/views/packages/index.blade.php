<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour Packages Bali — Bali Bali Go Trip</title>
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

                <nav class="hidden md:flex items-center gap-8 text-sm font-semibold text-slate-600">
                    <a href="{{ route('home') }}" class="hover:text-teal-600 transition">Beranda</a>
                    <a href="{{ route('home') }}#destinations" class="hover:text-teal-600 transition">Destinasi</a>
                    <a href="{{ route('packages.index') }}" class="text-teal-600">Paket Tour</a>
                    <a href="{{ route('home') }}#galleries" class="hover:text-teal-600 transition">Galeri</a>
                </nav>

                <a href="{{ route('home') }}" class="px-4 py-2 rounded-full text-xs font-semibold text-slate-700 border border-slate-300 hover:bg-slate-100 transition">
                    &larr; Kembali ke Beranda
                </a>
            </div>
        </div>
    </header>

    <!-- HEADER BANNER -->
    <section class="bg-slate-900 text-white py-16 relative overflow-hidden">
        <img src="https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=1920&q=80" 
             alt="Paket Tour Bali" 
             class="absolute inset-0 w-full h-full object-cover opacity-30">
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-block px-3.5 py-1 rounded-full text-xs font-semibold bg-teal-500/20 text-teal-300 border border-teal-400/30 mb-3">
                Eksplorasi Pulau Dewata
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight">Tour Packages Bali</h1>
            <p class="text-slate-300 text-sm sm:text-base max-w-2xl mx-auto mt-3">
                Pilih paket perjalanan terbaik dengan fasilitas lengkap, pemandu berpengalaman, dan harga transparan.
            </p>
        </div>
    </section>

    <!-- DAFTAR PAKET -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-14">
        @if($packages->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($packages as$package)
                    @php
                        $pkgImage =$package->image 
                            ? (Str::startsWith($package->image, ['http://', 'https://']) ? $package->image : asset('storage/' .$package->image))
                            : 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=800&q=80';
                    @endphp
                    <div class="bg-white rounded-2xl overflow-hidden border border-slate-200/80 shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col">
                        <!-- Gambar & Badge -->
                        <div class="relative h-56 bg-slate-200 overflow-hidden">
                            <img src="{{ $pkgImage }}" alt="{{ $package->title }}" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                            
                            @if($package->destination)
                                <span class="absolute top-4 left-4 px-3 py-1 rounded-full text-xs font-bold bg-slate-900/80 text-white backdrop-blur-sm">
                                    📍 {{ $package->destination->name }}
                                </span>
                            @endif

                            @if($package->rating)
                                <span class="absolute top-4 right-4 px-2.5 py-1 rounded-full text-xs font-bold bg-white/95 text-slate-900 shadow-sm">
                                    ⭐ {{ $package->rating }}
                                </span>
                            @endif
                        </div>

                        <!-- Konten -->
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <h2 class="text-xl font-bold text-slate-900 mb-3 line-clamp-2">
                                    {{ $package->title }}
                                </h2>

                                @if($package->facilities &&$package->facilities->count() > 0)
                                    <div class="mb-5">
                                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-2">Fasilitas Termasuk:</span>
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach($package->facilities->take(4) as$facility)
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-teal-50 text-teal-700 border border-teal-100">
                                                    ✓ {{ $facility->facility }}
                                                </span>
                                            @endforeach
                                            @if($package->facilities->count() > 4)
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-slate-100 text-slate-600">
                                                    +{{ $package->facilities->count() - 4 }} lainnya
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- Harga & Aksi -->
                            <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                                <div>
                                    <span class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold block">Harga / Orang</span>
                                    <span class="text-lg font-extrabold text-teal-600">
                                        Rp {{ number_format($package->price, 0, ',', '.') }}
                                    </span>
                                </div>
                                @if(!empty($package->slug))
                                    <a href="{{ route('packages.detail', $package->slug) }}" 
                                       class="px-4 py-2.5 rounded-xl text-xs font-bold bg-slate-900 text-white hover:bg-teal-600 transition">
                                        Lihat Detail &rarr;
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white border border-dashed border-slate-300 rounded-2xl p-12 text-center">
                <p class="text-slate-600 font-semibold text-lg">Belum ada paket tour yang tersedia.</p>
                <a href="{{ route('home') }}" class="inline-block mt-4 px-5 py-2.5 rounded-full text-sm font-semibold bg-teal-600 text-white hover:bg-teal-700">
                    Kembali ke Beranda
                </a>
            </div>
        @endif
    </main>

    <!-- FOOTER -->
    <footer class="bg-slate-950 text-slate-400 py-8 border-t border-slate-800 text-center text-xs">
        &copy; {{ date('Y') }} Bali Bali Go Trip. All rights reserved.
    </footer>

</body>
</html>