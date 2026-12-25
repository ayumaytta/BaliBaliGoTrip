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

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-14">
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
                            class="group bg-white rounded-2xl overflow-hidden border border-slate-200/80 shadow-sm hover:shadow-lg transition duration-300 text-left focus:outline-none cursor-zoom-in flex flex-col">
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
            <div class="bg-white border border-dashed border-slate-300 rounded-2xl p-10 text-center text-sm text-slate-500">
                No photos in gallery yet.
            </div>
        @endif
    </main>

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

    <footer class="bg-slate-950 text-slate-400 py-8 border-t border-slate-800 text-center text-xs">
        &copy; {{ date('Y') }} {{ $setting->site_name ?? 'Bali Bali Go Trip' }}. All rights reserved.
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

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeGalleryLightbox();
            }
        });
    </script>
</body>
</html>