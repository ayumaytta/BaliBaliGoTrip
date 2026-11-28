<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour Packages Bali — {{ $setting->site_name ?? 'Bali Bali Go Trip' }}</title>
    <link rel="icon" type="image/png" href="{{ !empty($setting->logo) ? asset('storage/' . $setting->logo) : 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=150&q=80' }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    @include('partials.navbar')

    <section class="bg-slate-900 text-white py-16 relative overflow-hidden">
        <img src="https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=1920&q=80" alt="Bali Tour Packages" class="absolute inset-0 w-full h-full object-cover opacity-35">
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-block px-3.5 py-1 rounded-full text-xs font-semibold bg-teal-500/20 text-teal-300 border border-teal-400/30 mb-3">
                Discover the Wonders of Bali
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight">Explore Our Bali Tour Packages</h1>
            <p class="text-slate-300 text-sm sm:text-base max-w-2xl mx-auto mt-3">
                Find the perfect journey for your Bali getaway. Explore our handpicked tour packages, featuring beautiful destinations, authentic cultural experiences, and unforgettable adventures.
            </p>
        </div>
    </section>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-14">
        @if($packages->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($packages as $package)
                    @php
                        $destLabel = $package->custom_destinations ?? ($package->destination->name ?? null);
                        $coverImg  = $package->image 
                            ? asset('storage/' . $package->image) 
                            : 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1200&q=80';
                    @endphp
                    <div class="bg-white rounded-2xl overflow-hidden border border-slate-200/80 shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col">
                        <div class="relative h-56 bg-slate-200 overflow-hidden group">
                            <button type="button"
                                    data-img="{{ $coverImg }}"
                                    data-title="{{ $package->title }}"
                                    data-subtitle="{{ $destLabel ?? ($package->duration ?? 'Bali Private Tour') }}"
                                    data-link="{{ route('packages.detail', $package->slug) }}"
                                    onclick="openPackageCardLightbox(this)"
                                    class="w-full h-full block text-left focus:outline-none cursor-zoom-in">
                                <img src="{{ $coverImg }}" alt="{{ $package->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition flex items-end justify-end p-3">
                                    <span class="text-[11px] font-bold text-white bg-slate-900/80 px-2.5 py-1 rounded-full backdrop-blur-xs">
                                        View Photo
                                    </span>
                                </div>
                            </button>
                            
                            @if($destLabel)
                                <span class="pointer-events-none absolute top-4 left-4 max-w-[72%] inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-900/80 text-white backdrop-blur-sm">
                                    <svg class="w-3.5 h-3.5 text-teal-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                    <span class="truncate">{{ $destLabel }}</span>
                                </span>
                            @endif

                            @if($package->badge)
                                <span class="pointer-events-none absolute top-4 right-4 px-2.5 py-1 rounded-full text-xs font-bold bg-teal-500 text-slate-950 shadow-sm">
                                    {{ $package->badge }}
                                </span>
                            @endif
                        </div>

                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center gap-3 text-xs text-slate-500 font-semibold mb-2">
                                    @if($package->duration)
                                        <span class="inline-flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            {{ $package->duration }}
                                        </span>
                                    @endif
                                    @if($package->category)
                                        <span>• {{ $package->category }}</span>
                                    @endif
                                </div>

                                <h2 class="text-xl font-bold text-slate-900 mb-3 line-clamp-2">{{ $package->title }}</h2>
                                <p class="text-sm text-slate-600 line-clamp-3 mb-5">{{ strip_tags($package->description) }}</p>
                            </div>

                            <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                                <div>
                                    <span class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold block">Price / Person</span>
                                    <span class="text-lg font-extrabold text-teal-600">IDR {{ number_format($package->price, 0, ',', '.') }}</span>
                                </div>
                                <a href="{{ route('packages.detail', $package->slug) }}" class="inline-flex items-center gap-1 px-4 py-2.5 rounded-xl text-xs font-bold bg-slate-900 text-white hover:bg-teal-600 transition">
                                    Details & Book &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white border border-dashed border-slate-300 rounded-2xl p-12 text-center">
                <p class="text-slate-600 font-semibold text-lg">No tour packages available yet.</p>
                <a href="{{ route('home') }}" class="inline-block mt-4 px-5 py-2.5 rounded-full text-sm font-semibold bg-teal-600 text-white hover:bg-teal-700">Back to Home</a>
            </div>
        @endif
    </main>

    <!-- LIGHTBOX MODAL FOR TOUR PACKAGE COVER PHOTO -->
    <div id="pkgCardLightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/85 backdrop-blur-sm p-4">
        <div class="bg-white rounded-3xl max-w-3xl w-full overflow-hidden shadow-2xl border border-slate-200 relative">
            <button type="button" onclick="closePackageCardLightbox()" aria-label="Close"
                    class="absolute top-4 right-4 z-10 w-9 h-9 rounded-full bg-slate-900/75 hover:bg-slate-900 text-white flex items-center justify-center transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <div class="bg-slate-900 max-h-[70vh] overflow-hidden flex items-center justify-center">
                <img id="pkgCardLightboxImg" src="" alt="Preview" class="w-full h-full object-contain max-h-[70vh]">
            </div>
            <div class="p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span id="pkgCardLightboxSub" class="text-[11px] font-bold uppercase tracking-wider text-teal-600">Tour Package</span>
                    <h3 id="pkgCardLightboxTitle" class="text-lg sm:text-xl font-extrabold text-slate-900 mt-0.5">Package Title</h3>
                </div>
                <a id="pkgCardLightboxLink" href="#" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-xs transition shrink-0">
                    View Full Details & Book &rarr;
                </a>
            </div>
        </div>
    </div>

    <footer class="bg-slate-950 text-slate-400 py-8 border-t border-slate-800 text-center text-xs">
        &copy; {{ date('Y') }} {{ $setting->site_name ?? 'Bali Bali Go Trip' }}. All rights reserved.
    </footer>

    <script>
        function openPackageCardLightbox(btn) {
            document.getElementById('pkgCardLightboxImg').src = btn.getAttribute('data-img');
            document.getElementById('pkgCardLightboxTitle').innerText = btn.getAttribute('data-title');
            document.getElementById('pkgCardLightboxSub').innerText = btn.getAttribute('data-subtitle');
            document.getElementById('pkgCardLightboxLink').href = btn.getAttribute('data-link');
            const modal = document.getElementById('pkgCardLightbox');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closePackageCardLightbox() {
            const modal = document.getElementById('pkgCardLightbox');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.getElementById('pkgCardLightbox').addEventListener('click', function(e) {
            if (e.target === this) {
                closePackageCardLightbox();
            }
        });
    </script>
</body>
</html>