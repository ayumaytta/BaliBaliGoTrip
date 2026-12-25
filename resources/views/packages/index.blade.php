<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour Packages &amp; Activities — {{ $setting->site_name ?? 'Bali Bali Go Trip' }}</title>
    <link rel="icon" type="image/png" href="{{ !empty($setting->logo) ? asset('storage/' . $setting->logo) : 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=150&q=80' }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    @include('partials.navbar')

    @php
        $tourList = $baliTourPackages ?? collect();
        $activityList = $baliActivities ?? collect();
        $heroBannerUrl = !empty($setting->packages_banner)
            ? (\Illuminate\Support\Str::startsWith($setting->packages_banner, ['http://', 'https://']) ? $setting->packages_banner : asset('storage/' . $setting->packages_banner))
            : 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1920&q=80';
    @endphp

    <!-- HERO BANNER -->
    <section class="relative bg-slate-900 text-white py-16 sm:py-20 overflow-hidden">
        <img src="{{ $heroBannerUrl }}" alt="Bali Tour Packages &amp; Activities" class="absolute inset-0 w-full h-full object-cover object-center opacity-55">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/55 to-slate-900/35"></div>

        <div class="relative max-w-4xl mx-auto px-4 text-center">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest bg-teal-500/20 text-teal-300 border border-teal-400/30 mb-4">
                Curated Journeys &amp; Experiences
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight drop-shadow-sm">Bali Tour Packages &amp; Activities</h1>
            <p class="text-slate-100 text-sm sm:text-base max-w-xl mx-auto mt-3">
                Explore handpicked private Bali tour packages and unforgettable local activities with flexible pacing, friendly drivers, and transparent pricing.
            </p>

            <div class="flex flex-wrap items-center justify-center gap-2.5 mt-6">
                <a href="#bali-tour-packages"
                   class="inline-flex items-center justify-center px-5 py-2 rounded-full bg-teal-500 hover:bg-teal-400 text-slate-950 font-bold text-xs shadow-sm transition whitespace-nowrap">
                    Bali Tour Packages
                </a>
                <a href="#bali-activities"
                   class="inline-flex items-center justify-center px-5 py-2 rounded-full bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-xs shadow-sm transition whitespace-nowrap">
                    Bali Activities
                </a>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-2.5 mt-5 text-xs font-semibold text-slate-100">
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-slate-950/50 backdrop-blur-xs border border-white/20 whitespace-nowrap">
                    <svg class="w-3.5 h-3.5 text-teal-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    Private &amp; Flexible
                </span>
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-slate-950/50 backdrop-blur-xs border border-white/20 whitespace-nowrap">
                    <svg class="w-3.5 h-3.5 text-teal-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    Friendly Drivers
                </span>
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-slate-950/50 backdrop-blur-xs border border-white/20 whitespace-nowrap">
                    <svg class="w-3.5 h-3.5 text-teal-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    Transparent Pricing
                </span>
            </div>
        </div>
    </section>

    <!-- DAFTAR PAKET & AKTIVITAS -->
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-16">
        <!-- BALI TOUR PACKAGE -->
        <section id="bali-tour-packages" class="scroll-mt-24">
            <div class="flex flex-wrap items-end justify-between gap-4 mb-7">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-teal-600">Curated Journeys</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Bali Tour Package</h2>
                </div>
                <span class="text-xs font-bold text-slate-500">{{ $tourList->count() }} Packages</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @forelse($tourList as $package)
                    @php
                        $thumb = $package->image
                            ? (\Illuminate\Support\Str::startsWith($package->image, ['http://', 'https://']) ? $package->image : asset('storage/' . $package->image))
                            : $heroBannerUrl;
                    @endphp
                    <article class="group bg-white rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-xl hover:border-teal-500/40 transition-all duration-300 overflow-hidden flex flex-col justify-between">
                        <div>
                            <div class="h-1.5 w-full bg-gradient-to-r from-teal-500 via-emerald-400 to-teal-600"></div>
                            <img src="{{ $thumb }}" alt="{{ $package->title }}" class="h-52 w-full object-cover bg-slate-100">
                            <div class="p-6">
                                <span class="text-xs font-semibold text-slate-400">{{ $package->duration }}</span>
                                <h3 class="text-lg font-extrabold text-slate-900 mt-1">{{ $package->title }}</h3>
                                <p class="text-xs text-slate-500 mt-2 line-clamp-3 leading-relaxed">{{ $package->description }}</p>
                            </div>
                        </div>
                        <div class="px-6 py-4 bg-slate-50/80 border-t border-slate-100 flex items-center justify-between gap-3">
                            <span class="text-base font-extrabold text-teal-600 whitespace-nowrap">
                                IDR {{ number_format((int) $package->price, 0, ',', '.') }}
                            </span>
                            <a href="{{ route('packages.detail', $package->slug ?? $package->id) }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-slate-900 group-hover:bg-teal-600 text-white font-bold text-xs shadow-sm transition whitespace-nowrap shrink-0">
                                <span>View Detail</span>
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full bg-white border border-dashed border-slate-300 rounded-3xl p-10 text-center text-sm text-slate-400">
                        Belum ada Bali Tour Package tersedia.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- BALI ACTIVITIES -->
        <section id="bali-activities" class="scroll-mt-24">
            <div class="flex flex-wrap items-end justify-between gap-4 mb-7">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-teal-600">Things To Do</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Bali Activities</h2>
                </div>
                <span class="text-xs font-bold text-slate-500">{{ $activityList->count() }} Activities</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @forelse($activityList as $activity)
                    @php
                        $thumb = $activity->image
                            ? (\Illuminate\Support\Str::startsWith($activity->image, ['http://', 'https://']) ? $activity->image : asset('storage/' . $activity->image))
                            : $heroBannerUrl;
                    @endphp
                    <article class="group bg-white rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-xl hover:border-teal-500/40 transition-all duration-300 overflow-hidden flex flex-col justify-between">
                        <div>
                            <div class="h-1.5 w-full bg-gradient-to-r from-teal-500 via-emerald-400 to-teal-600"></div>
                            <img src="{{ $thumb }}" alt="{{ $activity->title }}" class="h-52 w-full object-cover bg-slate-100">
                            <div class="p-6">
                                <span class="text-xs font-semibold text-slate-400">{{ $activity->duration }}</span>
                                <h3 class="text-lg font-extrabold text-slate-900 mt-1">{{ $activity->title }}</h3>
                                <p class="text-xs text-slate-500 mt-2 line-clamp-3 leading-relaxed">{{ $activity->description }}</p>
                            </div>
                        </div>
                        <div class="px-6 py-4 bg-slate-50/80 border-t border-slate-100 flex items-center justify-between gap-3">
                            <span class="text-base font-extrabold text-teal-600 whitespace-nowrap">
                                IDR {{ number_format((int) $activity->price, 0, ',', '.') }}
                            </span>
                            <a href="{{ route('packages.detail', $activity->slug ?? $activity->id) }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-slate-900 group-hover:bg-teal-600 text-white font-bold text-xs shadow-sm transition whitespace-nowrap shrink-0">
                                <span>View Detail</span>
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full bg-white border border-dashed border-slate-300 rounded-3xl p-10 text-center text-sm text-slate-400">
                        Belum ada Bali Activities tersedia.
                    </div>
                @endforelse
            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer class="bg-slate-950 text-slate-400 py-8 border-t border-slate-800 text-center text-xs">
        &copy; {{ date('Y') }} {{ $setting->site_name ?? 'Bali Bali Go Trip' }}. All rights reserved.
    </footer>

</body>
</html>