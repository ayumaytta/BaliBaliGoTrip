<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $setting->site_name ?? 'Bali Bali Go Trip' }} — Jelajahi Keindahan Pulau Dewata</title>
    <!-- Tailwind CSS CDN (Siap pakai tanpa perlu build npm terlebih dahulu) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    <!-- NAVBAR -->
    <header class="fixed top-0 inset-x-0 z-50 bg-white/90 backdrop-blur-md border-b border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <span class="w-10 h-10 rounded-xl bg-teal-600 text-white flex items-center justify-center font-extrabold text-xl shadow-sm">
                        B
                    </span>
                    <div>
                        <span class="font-extrabold text-lg tracking-tight text-slate-900 block leading-none">
                            {{ $setting->site_name ?? 'Bali Bali Go Trip' }}
                        </span>
                        <span class="text-[11px] font-medium text-teal-600 tracking-wider uppercase">Tour & Travel</span>
                    </div>
                </a>

                <!-- Menu Desktop -->
                <nav class="hidden md:flex items-center gap-8 text-sm font-semibold text-slate-600">
                    <a href="{{ route('home') }}" class="text-teal-600">Beranda</a>
                    <a href="#destinations" class="hover:text-teal-600 transition">Destinasi</a>
                    <a href="#packages" class="hover:text-teal-600 transition">Paket Tour</a>
                    <a href="#galleries" class="hover:text-teal-600 transition">Galeri</a>
                    <a href="#testimonials" class="hover:text-teal-600 transition">Testimoni</a>
                </nav>

                <!-- Tombol Aksi -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('packages.index') }}" class="hidden sm:inline-flex items-center px-5 py-2.5 rounded-full text-sm font-semibold bg-teal-600 text-white hover:bg-teal-700 transition shadow-sm">
                        Lihat Semua Paket
                    </a>
                    <a href="{{ route('admin.login') }}" class="px-4 py-2 rounded-full text-xs font-semibold text-slate-600 border border-slate-300 hover:bg-slate-100 transition">
                        Admin
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section class="relative pt-20 overflow-hidden">
        <div class="relative bg-slate-900 text-white">
            <!-- Background Image dengan Overlay -->
            <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1920&q=80" 
                 alt="Pura Ulun Danu Beratan Bali" 
                 class="absolute inset-0 w-full h-full object-cover opacity-45">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/50 to-slate-900/40"></div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 sm:py-32 lg:py-40">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-teal-500/20 text-teal-300 border border-teal-400/30 mb-6">
                        🌴 Liburan Impian di Pulau Dewata
                    </span>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight mb-6">
                        Temukan Pesona Terbaik <span class="text-teal-400">Bali</span> Bersama Kami
                    </h1>
                    <p class="text-base sm:text-lg text-slate-200 leading-relaxed mb-8">
                        {{ $setting->description ?? 'Nikmati perjalanan tak terlupakan ke destinasi ikonik, pantai tersembunyi, hingga wisata budaya autentik dengan pelayanan profesional dan harga terbaik.' }}
                    </p>
                    <div class="flex flex-wrap items-center gap-4">
                        <a href="#packages" class="px-7 py-3.5 rounded-full bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold text-sm transition shadow-lg shadow-teal-500/25">
                            Jelajahi Paket Tour
                        </a>
                        <a href="#destinations" class="px-7 py-3.5 rounded-full bg-white/10 hover:bg-white/20 backdrop-blur-sm border border-white/25 text-white font-semibold text-sm transition">
                            Lihat Destinasi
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
                <span class="text-xs font-bold uppercase tracking-widest text-teal-600">Destinasi Populer</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-1">Jelajahi Tempat Menarik</h2>
            </div>
            <p class="text-slate-500 text-sm max-w-md">
                Pilihan destinasi terbaik di seluruh penjuru Bali yang siap masuk dalam daftar perjalanan Anda berikutnya.
            </p>
        </div>

        @if($destinations->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($destinations as $destination)
                    @php
                        $destImage = $destination->image 
                            ? (Str::startsWith($destination->image, ['http://', 'https://']) ? $destination->image : asset('storage/' . $destination->image))
                            : 'https://images.unsplash.com/photo-1555400038-63f5ba517a47?auto=format&fit=crop&w=800&q=80';
                    @endphp
                    <div class="group relative h-80 rounded-2xl overflow-hidden shadow-md bg-slate-200">
                        <img src="{{ $destImage }}" 
                             alt="{{ $destination->name }}" 
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-900/20 to-transparent"></div>
                        <div class="absolute bottom-0 inset-x-0 p-5 text-white">
                            @if(!empty($destination->location))
                                <span class="text-xs font-medium text-teal-300 block mb-1">📍 {{ $destination->location }}</span>
                            @endif
                            <h3 class="text-xl font-bold leading-snug">{{ $destination->name }}</h3>
                            @if(!empty($destination->description))
                                <p class="text-xs text-slate-300 line-clamp-2 mt-1.5">{{ $destination->description }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white border border-dashed border-slate-300 rounded-2xl p-10 text-center">
                <p class="text-slate-600 font-medium">Belum ada data destinasi yang ditambahkan.</p>
                <p class="text-xs text-slate-400 mt-1">Silakan tambahkan destinasi melalui dashboard Admin.</p>
            </div>
        @endif
    </section>

    <!-- TOUR PACKAGES SECTION -->
    <section id="packages" class="py-20 bg-white border-y border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-teal-600">Penawaran Terbaik</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-1">Paket Tour Pilihan</h2>
                </div>
                <a href="{{ route('packages.index') }}" class="text-sm font-bold text-teal-600 hover:text-teal-700 inline-flex items-center gap-1">
                    Lihat Semua Paket &rarr;
                </a>
            </div>

            @if($packages->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($packages as $package)
                        @php
                            $pkgRawImage = $package->image ?? $package->thumbnail ?? null;
                            $pkgImage = $pkgRawImage 
                                ? (Str::startsWith($pkgRawImage, ['http://', 'https://']) ? $pkgRawImage : asset('storage/' . $pkgRawImage))
                                : 'https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=800&q=80';
                        @endphp
                        <div class="bg-slate-50 rounded-2xl overflow-hidden border border-slate-200/80 hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col">
                            <!-- Gambar Paket -->
                            <div class="relative h-56 bg-slate-200 overflow-hidden">
                                <img src="{{ $pkgImage }}" 
                                     alt="{{ $package->title }}" 
                                     class="w-full h-full object-cover hover:scale-105 transition duration-500">
                                @if(!empty($package->duration))
                                    <span class="absolute top-4 left-4 px-3 py-1 rounded-full text-xs font-bold bg-slate-900/75 text-white backdrop-blur-sm">
                                        ⏱ {{ $package->duration }}
                                    </span>
                                @endif
                            </div>

                            <!-- Konten Kartu -->
                            <div class="p-6 flex-1 flex flex-col justify-between">
                                <div>
                                    <h3 class="text-xl font-bold text-slate-900 mb-2 line-clamp-2">
                                        {{ $package->title }}
                                    </h3>
                                    @if(!empty($package->description))
                                        <p class="text-sm text-slate-600 line-clamp-3 mb-5">
                                            {{ strip_tags($package->description) }}
                                        </p>
                                    @endif
                                </div>

                                <div class="pt-4 border-t border-slate-200 flex items-center justify-between gap-4">
                                    <div>
                                        <span class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold block">Mulai dari</span>
                                        <span class="text-lg font-extrabold text-teal-600">
                                            Rp {{ number_format($package->price, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        @if(!empty($package->slug))
                                            <a href="{{ route('packages.detail', $package->slug) }}" 
                                               class="px-4 py-2.5 rounded-xl text-xs font-bold bg-slate-900 text-white hover:bg-teal-600 transition">
                                                Detail & Booking
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-slate-50 border border-dashed border-slate-300 rounded-2xl p-10 text-center">
                    <p class="text-slate-600 font-medium">Belum ada paket tour yang tersedia saat ini.</p>
                    <p class="text-xs text-slate-400 mt-1">Data paket tour yang aktif akan otomatis muncul di bagian ini.</p>
                </div>
            @endif
        </div>
    </section>

    <!-- GALLERIES SECTION -->
    <section id="galleries" class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="text-xs font-bold uppercase tracking-widest text-teal-600">Momen Perjalanan</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-1">Galeri Wisatawan</h2>
            <p class="text-slate-500 text-sm mt-2">Dokumentasi keseruan pelanggan kami saat menjelajahi keindahan alam dan budaya Bali.</p>
        </div>

        @if($galleries->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6">
                @foreach($galleries as $gallery)
                    @php
                        $galImage = $gallery->image 
                            ? (Str::startsWith($gallery->image, ['http://', 'https://']) ? $gallery->image : asset('storage/' . $gallery->image))
                            : 'https://images.unsplash.com/photo-1544644181-1484b3fdfc62?auto=format&fit=crop&w=800&q=80';
                    @endphp
                    <div class="group relative aspect-[4/3] rounded-2xl overflow-hidden bg-slate-200 shadow-sm">
                        <img src="{{ $galImage }}" 
                             alt="{{ $gallery->title ?? 'Galeri Bali' }}" 
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        @if(!empty($gallery->title))
                            <div class="absolute inset-0 bg-slate-950/50 opacity-0 group-hover:opacity-100 transition flex items-end p-4">
                                <span class="text-white text-sm font-semibold">{{ $gallery->title }}</span>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white border border-dashed border-slate-300 rounded-2xl p-8 text-center">
                <p class="text-sm text-slate-500">Belum ada foto di galeri.</p>
            </div>
        @endif
    </section>

    <!-- TESTIMONIALS SECTION -->
    <section id="testimonials" class="py-20 bg-teal-950 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold uppercase tracking-widest text-teal-400">Ulasan Pelanggan</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold mt-1">Apa Kata Mereka?</h2>
            </div>

            @if($testimonials->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($testimonials as $testimonial)
                        <div class="bg-white/5 border border-white/10 rounded-2xl p-6 backdrop-blur-sm">
                            <div class="flex items-center gap-1 text-amber-400 text-sm mb-4">
                                @for($i = 0; $i < ($testimonial->rating ?? 5); $i++)
                                    ★
                                @endfor
                            </div>
                            <p class="text-slate-200 text-sm leading-relaxed mb-6">
                                "{{ $testimonial->message ?? $testimonial->content ?? $testimonial->comment ?? 'Pelayanan sangat ramah dan perjalanan di Bali sangat berkesan!' }}"
                            </p>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-teal-500/20 text-teal-300 font-bold flex items-center justify-center">
                                    {{ strtoupper(substr($testimonial->name ?? 'T', 0, 1)) }}
                                </div>
                                <div>
                                    <h4 class="font-bold text-sm text-white">{{ $testimonial->name ?? 'Wisatawan' }}</h4>
                                    <span class="text-xs text-slate-400">{{ $testimonial->origin ?? 'Pelanggan Terverifikasi' }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white/5 border border-white/10 rounded-2xl p-8 text-center max-w-xl mx-auto">
                    <p class="text-sm text-slate-300">Belum ada ulasan wisatawan yang ditampilkan.</p>
                </div>
            @endif
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-slate-950 text-slate-400 py-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-6">
            <div>
                <span class="text-white font-extrabold text-lg">{{ $setting->site_name ?? 'Bali Bali Go Trip' }}</span>
                <p class="text-xs text-slate-500 mt-1">
                    {{ $setting->address ?? 'Bali, Indonesia' }} 
                    @if(!empty($setting->phone)) • {{ $setting->phone }} @endif
                    @if(!empty($setting->email)) • {{ $setting->email }} @endif
                </p>
            </div>
            <p class="text-xs text-slate-500">
                &copy; {{ date('Y') }} {{ $setting->site_name ?? 'Bali Bali Go Trip' }}. All rights reserved.
            </p>
        </div>
    </footer>

</body>
</html>