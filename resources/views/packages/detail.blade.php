<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    @php
        $rawLogo = $setting->logo ?? null;
        if ($rawLogo && \Illuminate\Support\Str::startsWith($rawLogo, ['http://', 'https://'])) {
            $faviconUrl = $rawLogo;
        } elseif ($rawLogo) {
            $cleanLogo = ltrim(preg_replace('#^storage/#', '', $rawLogo), '/');
            $faviconUrl = asset('storage/' . $cleanLogo);
        } else {
            $faviconUrl = 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=150&q=80';
        }

        $coverImg = $package->image
            ? (\Illuminate\Support\Str::startsWith($package->image, ['http://', 'https://'])
                ? $package->image
                : asset('storage/' . ltrim(preg_replace('#^storage/#', '', $package->image), '/')))
            : 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1600&q=80';

        $headerRaw = $setting->packages_banner ?? $setting->packages_hero_image ?? $setting->hero_image ?? null;
        if ($headerRaw) {
            $headerImg = \Illuminate\Support\Str::startsWith($headerRaw, ['http://', 'https://'])
                ? $headerRaw
                : asset('storage/' . ltrim(preg_replace('#^storage/#', '', $headerRaw), '/'));
        } else {
            $headerImg = 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1600&q=80';
        }

        $rawStops = $package->destination_stops ?? [];
        if (is_string($rawStops)) {
            $decodedStops = json_decode($rawStops, true);
            $rawStops = json_last_error() === JSON_ERROR_NONE && is_array($decodedStops) ? $decodedStops : [];
        }

        $destList = collect($rawStops)
            ->map(function ($item, $idx) {
                $arr = is_array($item) ? $item : (array) $item;

                return (object) [
                    'id' => $arr['id'] ?? ($idx + 1),
                    'name' => $arr['name'] ?? '',
                    'lat' => $arr['lat'] ?? null,
                    'lng' => $arr['lng'] ?? null,
                    'image' => $arr['image'] ?? null,
                    'sort_order' => $arr['sort_order'] ?? $idx,
                ];
            })
            ->filter(fn ($d) => trim((string) $d->name) !== '' || !empty($d->image))
            ->sortBy([
                ['sort_order', 'asc'],
                ['id', 'asc'],
            ])
            ->values();

        $mapStops = $destList
            ->filter(fn ($d) => is_numeric($d->lat) && is_numeric($d->lng))
            ->map(fn ($d, $idx) => [
                'order' => $idx + 1,
                'name' => (string) $d->name,
                'lat' => (float) $d->lat,
                'lng' => (float) $d->lng,
            ])
            ->values();

        $rawItinerary = $package->itinerary_text ?? null;
        $itineraryItems = [];
        if (is_array($rawItinerary)) {
            $itineraryItems = $rawItinerary;
        } elseif (is_string($rawItinerary) && trim($rawItinerary) !== '') {
            $decodedItinerary = json_decode($rawItinerary, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decodedItinerary)) {
                $itineraryItems = $decodedItinerary;
            }
        }
        $itineraryItems = collect($itineraryItems)
            ->map(fn ($row) => [
                'title' => trim((string) (is_array($row) ? ($row['title'] ?? '') : '')),
                'description' => trim((string) (is_array($row) ? ($row['description'] ?? '') : '')),
            ])
            ->filter(fn ($row) => $row['title'] !== '' || $row['description'] !== '')
            ->values();

        $rawSchedule = $package->schedule_items ?? [];
        if (is_string($rawSchedule)) {
            $decodedSchedule = json_decode($rawSchedule, true);
            $rawSchedule = json_last_error() === JSON_ERROR_NONE && is_array($decodedSchedule) ? $decodedSchedule : [];
        }
        $scheduleItems = collect($rawSchedule)
            ->map(fn ($row) => [
                'time' => trim((string) (is_array($row) ? ($row['time'] ?? '') : '')),
                'activity' => trim((string) (is_array($row) ? ($row['activity'] ?? '') : '')),
            ])
            ->filter(fn ($row) => $row['time'] !== '' || $row['activity'] !== '')
            ->values();

        $normalizePoints = function ($raw) {
            if (is_array($raw)) {
                return collect($raw)
                    ->map(fn ($v) => trim((string) $v))
                    ->filter()
                    ->values()
                    ->all();
            }

            $parsed = \App\Models\TourPackage::parsePointList($raw);
            if (!empty($parsed)) {
                return collect($parsed)
                    ->map(fn ($v) => trim((string) $v))
                    ->filter()
                    ->values()
                    ->all();
            }

            if (is_string($raw) && trim($raw) !== '') {
                $decoded = json_decode($raw, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    return collect($decoded)
                        ->map(fn ($v) => trim((string) $v))
                        ->filter()
                        ->values()
                        ->all();
                }

                return collect(preg_split("/\r\n|\r|\n/", $raw))
                    ->map(fn ($v) => trim((string) $v))
                    ->filter()
                    ->values()
                    ->all();
            }

            return [];
        };

        $listSections = [
            ['title' => 'Included', 'items' => $normalizePoints($package->included ?? null), 'accent' => 'text-teal-700', 'icon' => 'bi-check-circle-fill text-teal-600'],
            ['title' => 'Excluded', 'items' => $normalizePoints($package->excluded ?? null), 'accent' => 'text-rose-700', 'icon' => 'bi-x-circle-fill text-rose-500'],
            ['title' => 'What to Bring', 'items' => $normalizePoints($package->what_to_bring ?? null), 'accent' => 'text-slate-900', 'icon' => 'bi-backpack2-fill text-slate-600'],
            ['title' => 'What to Know', 'items' => $normalizePoints($package->good_to_know ?? $package->what_to_know ?? null), 'accent' => 'text-slate-900', 'icon' => 'bi-info-circle-fill text-slate-600'],
        ];

        $textSections = [
            ['title' => 'Terms of Payment', 'value' => $package->terms_payment ?? $package->terms_of_payment, 'accent' => 'text-slate-900'],
            ['title' => 'Terms & Conditions', 'value' => $package->terms_conditions ?? $package->terms_and_conditions, 'accent' => 'text-slate-900'],
        ];
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $package->title }} — {{ $setting->site_name ?? 'Bali Bali Go Trip' }}</title>
    <link rel="icon" type="image/png" href="{{ $faviconUrl }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @if ($mapStops->count() > 0)
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @endif
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .itinerary-track { position: relative; padding-left: 2.25rem; }
        .itinerary-track-rail { position: absolute; left: 8px; top: 11px; bottom: 11px; width: 2px; background: #e2e8f0; border-radius: 9999px; }
        .itinerary-track-fill { position: absolute; left: 8px; top: 11px; width: 2px; height: 0px; max-height: calc(100% - 22px); background: linear-gradient(180deg, #0ea5e9 0%, #0d9488 100%); border-radius: 9999px; transition: height 0.14s ease-out; }
        .itinerary-node { position: absolute; left: -2.25rem; top: 4px; width: 18px; height: 18px; border-radius: 9999px; border: 2px solid #94a3b8; background: #ffffff; display: flex; align-items: center; justify-content: center; transition: border-color 0.2s ease, box-shadow 0.2s ease; }
        .itinerary-node-dot { width: 6px; height: 6px; border-radius: 9999px; background: #64748b; transition: background-color 0.2s ease; }
        .itinerary-item.is-reached .itinerary-node { border-color: #0ea5e9; box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.14); }
        .itinerary-item.is-reached .itinerary-node-dot { background: #0284c7; }
        .tour-pin { width: 32px; height: 32px; border-radius: 9999px; background: linear-gradient(135deg, #0f766e 0%, #0284c7 100%); color: #ffffff; border: 2.5px solid #ffffff; box-shadow: 0 6px 16px rgba(15, 23, 42, 0.28); display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800; }
        .stop-pill.is-active { background: #f0fdfa; border-color: #14b8a6; color: #0f766e; box-shadow: 0 0 0 2px rgba(20, 184, 166, 0.15); }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-800 antialiased flex flex-col min-h-screen">

    @include('partials.navbar')

    <section class="relative">
        <div class="relative bg-slate-900 h-56 sm:h-72 lg:h-80 overflow-hidden">
            <img src="{{ $headerImg }}" alt="{{ $package->title }}" class="w-full h-full object-cover object-center opacity-85">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/65 via-slate-950/20 to-transparent"></div>
        </div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-14 sm:-mt-16 relative z-10">
            <div class="bg-white/95 backdrop-blur-md rounded-2xl sm:rounded-3xl border border-slate-200/80 shadow-lg p-5 sm:p-7 flex flex-col md:flex-row md:items-end md:justify-between gap-4">
                <div class="space-y-2.5 min-w-0">
                    <a href="{{ route('packages.index') }}" class="inline-flex items-center gap-1.5 text-[11px] sm:text-xs font-bold uppercase tracking-wider text-teal-700 hover:text-teal-600 transition">
                        <i class="bi bi-arrow-left"></i>
                        <span>Back to Packages &amp; Activities</span>
                    </a>

                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-teal-50 text-teal-700 border border-teal-200/80">
                            {{ ($package->type ?? 'tour') === 'activity' ? 'Bali Activity' : 'Bali Tour Package' }}
                        </span>
                        @if (!empty($package->duration))
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700 border border-slate-200/80">
                                <i class="bi bi-clock text-slate-500"></i>
                                {{ $package->duration }}
                            </span>
                        @endif
                    </div>

                    <h1 class="text-xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-slate-900 leading-tight">
                        {{ $package->title }}
                    </h1>
                </div>

                <nav aria-label="Section shortcuts" class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1 md:pb-0 shrink-0">
                    @if (!empty($package->image) || $destList->count() > 0)
                        <a href="#destinations" class="px-3.5 py-2 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-teal-50 hover:text-teal-700 transition whitespace-nowrap shrink-0">Gallery</a>
                    @endif
                    <a href="#information" class="px-3.5 py-2 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-teal-50 hover:text-teal-700 transition whitespace-nowrap shrink-0">Information</a>
                    <a href="#itinerary" class="px-3.5 py-2 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-teal-50 hover:text-teal-700 transition whitespace-nowrap shrink-0">Itinerary</a>
                    @if ($scheduleItems->count() > 0 || !empty($package->schedule_note))
                        <a href="#schedule" class="px-3.5 py-2 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-teal-50 hover:text-teal-700 transition whitespace-nowrap shrink-0">Schedule</a>
                    @endif
                    @if ($mapStops->count() > 0)
                        <a href="#maps" class="px-3.5 py-2 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-teal-50 hover:text-teal-700 transition whitespace-nowrap shrink-0">Maps</a>
                    @endif
                </nav>
            </div>
        </div>
    </section>

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8 items-start">
        <div class="lg:col-span-2 space-y-6 sm:space-y-8">
            @if (!empty($package->image) || $destList->count() > 0)
                <section id="destinations" class="scroll-mt-24 bg-white rounded-2xl sm:rounded-3xl border border-slate-200/80 p-5 sm:p-8 shadow-sm space-y-5">
                    <div class="flex items-end justify-between gap-4">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-widest text-teal-600">Photo Gallery</span>
                            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1">Destinations</h2>
                        </div>
                        @if ($destList->count() > 0)
                            <span class="text-xs font-semibold text-slate-400">{{ $destList->count() }} spots</span>
                        @endif
                    </div>

                    @if (!empty($package->image))
                        <figure class="group relative rounded-2xl overflow-hidden border border-slate-200/80 bg-slate-100 aspect-[16/9]">
                            <img src="{{ $coverImg }}" alt="{{ $package->title }}" class="w-full h-full object-cover transition duration-500 group-hover:scale-[1.02]">
                        </figure>
                    @endif

                    @if ($destList->count() > 0)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                            @foreach ($destList as $dest)
                                @php
                                    $destImg = $dest->image
                                        ? (\Illuminate\Support\Str::startsWith($dest->image, ['http://', 'https://'])
                                            ? $dest->image
                                            : asset('storage/' . ltrim(preg_replace('#^storage/#', '', $dest->image), '/')))
                                        : 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=800&q=80';
                                @endphp
                                <figure class="group rounded-2xl overflow-hidden border border-slate-200/80 bg-white flex flex-col shadow-2xs">
                                    <div class="overflow-hidden bg-slate-100 aspect-[4/3]">
                                        <img src="{{ $destImg }}" alt="{{ $dest->name ?: 'Destination photo' }}" class="w-full h-full object-cover transition duration-500 group-hover:scale-105">
                                    </div>
                                    @if (trim((string) $dest->name) !== '')
                                        <figcaption class="px-4 py-3 text-sm font-bold text-slate-900 truncate border-t border-slate-100">{{ $dest->name }}</figcaption>
                                    @endif
                                </figure>
                            @endforeach
                        </div>
                    @endif
                </section>
            @endif

            <section id="information" class="scroll-mt-24 bg-white rounded-2xl sm:rounded-3xl border border-slate-200/80 p-5 sm:p-8 shadow-sm space-y-4">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-teal-600">Overview</span>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1">Information</h2>
                </div>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed whitespace-pre-line">{{ $package->description }}</p>
            </section>

            <section id="itinerary" class="scroll-mt-24 bg-white rounded-2xl sm:rounded-3xl border border-slate-200/80 p-5 sm:p-8 shadow-sm space-y-6">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-sky-600">Journey Flow</span>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1">Itinerary</h2>
                </div>

                @if ($itineraryItems->count() > 0)
                    <div class="itinerary-track" data-itinerary-track>
                        <div class="itinerary-track-rail" aria-hidden="true"></div>
                        <div class="itinerary-track-fill" data-itinerary-fill aria-hidden="true"></div>
                        <div class="space-y-6 sm:space-y-7">
                            @foreach ($itineraryItems as $index => $item)
                                <div class="relative itinerary-item {{ $index === 0 ? 'is-reached' : '' }}" data-itinerary-item>
                                    <span class="itinerary-node" aria-hidden="true"><span class="itinerary-node-dot"></span></span>
                                    <div class="space-y-1.5 rounded-2xl bg-slate-50/70 border border-slate-100 p-4 sm:p-5">
                                        @if ($item['title'] !== '')
                                            <h3 class="text-base sm:text-lg font-extrabold text-slate-900 leading-snug">{{ $item['title'] }}</h3>
                                        @endif
                                        @if ($item['description'] !== '')
                                            <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ $item['description'] }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @elseif (is_string($rawItinerary) && trim($rawItinerary) !== '')
                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed whitespace-pre-line">{{ $rawItinerary }}</p>
                @elseif ($destList->count() > 0)
                    <div class="itinerary-track" data-itinerary-track>
                        <div class="itinerary-track-rail" aria-hidden="true"></div>
                        <div class="itinerary-track-fill" data-itinerary-fill aria-hidden="true"></div>
                        <div class="space-y-5">
                            @foreach ($destList as $index => $dest)
                                <div class="relative itinerary-item {{ $index === 0 ? 'is-reached' : '' }}" data-itinerary-item>
                                    <span class="itinerary-node" aria-hidden="true"><span class="itinerary-node-dot"></span></span>
                                    <div class="rounded-2xl bg-slate-50/70 border border-slate-100 px-4 py-3">
                                        <h3 class="text-base font-extrabold text-slate-900">{{ $dest->name }}</h3>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <p class="text-sm text-slate-400">Itinerary details will be updated soon.</p>
                @endif
            </section>

            @if ($scheduleItems->count() > 0 || !empty($package->schedule_note))
                <section id="schedule" class="scroll-mt-24 bg-white rounded-2xl sm:rounded-3xl border border-slate-200/80 p-5 sm:p-8 shadow-sm space-y-5">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-widest text-teal-600">Time Table</span>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1">Full Day Tour Schedule</h2>
                    </div>

                    @if ($scheduleItems->count() > 0)
                        <div class="overflow-x-auto rounded-2xl border border-slate-200/80">
                            <table class="w-full text-left border-collapse text-sm">
                                <thead>
                                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-extrabold uppercase tracking-wider text-slate-600">
                                        <th class="py-3 px-4 w-44 whitespace-nowrap">Time</th>
                                        <th class="py-3 px-4">Activity</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($scheduleItems as $row)
                                        <tr class="hover:bg-slate-50/70">
                                            <td class="py-3 px-4 font-bold text-slate-900 whitespace-nowrap align-top">{{ $row['time'] }}</td>
                                            <td class="py-3 px-4 text-slate-600 leading-relaxed">{{ $row['activity'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    @if (!empty($package->schedule_note))
                        <p class="text-xs sm:text-sm text-slate-600 bg-amber-50/70 border border-amber-200/70 rounded-xl px-4 py-3">
                            <strong class="text-slate-900">Note:</strong> {{ $package->schedule_note }}
                        </p>
                    @endif
                </section>
            @endif

            @if ($mapStops->count() > 0)
                <section id="maps" class="scroll-mt-24 bg-white rounded-2xl sm:rounded-3xl border border-slate-200/80 p-5 sm:p-8 shadow-sm space-y-5">
                    <div class="flex flex-wrap items-end justify-between gap-3">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-widest text-teal-600">Route &amp; Coordinates</span>
                            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1">Maps</h2>
                        </div>
                        <button type="button" id="fitAllStopsBtn" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition whitespace-nowrap">
                            <i class="bi bi-arrows-angle-expand"></i>
                            <span>Lihat Semua Titik</span>
                        </button>
                    </div>
                    <div id="tourRouteMap" class="w-full h-72 sm:h-96 rounded-2xl border border-slate-200/90 overflow-hidden z-0 shadow-2xs"></div>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($mapStops as $idx => $stop)
                            <button type="button" data-stop-pill="{{ $idx }}" onclick="focusStopMarker({{ $idx }})" class="stop-pill inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-50 hover:bg-teal-50 border border-slate-200 hover:border-teal-300 text-xs font-semibold text-slate-700 hover:text-teal-800 transition">
                                <span class="w-5 h-5 rounded-full bg-teal-700 text-white text-[11px] font-extrabold inline-flex items-center justify-center shrink-0">{{ $stop['order'] }}</span>
                                <span class="truncate max-w-[160px] sm:max-w-[180px]">{{ $stop['name'] }}</span>
                            </button>
                        @endforeach
                    </div>
                </section>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 sm:gap-6">
                @foreach ($listSections as $sec)
                    @if (!empty($sec['items']))
                        <section class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-3">
                            <h3 class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider {{ $sec['accent'] }}">
                                <i class="bi {{ $sec['icon'] }}"></i>
                                <span>{{ $sec['title'] }}</span>
                            </h3>
                            <ul class="space-y-2 text-sm text-slate-600 leading-relaxed">
                                @foreach ($sec['items'] as $item)
                                    <li class="flex items-start gap-2.5">
                                        <span class="mt-2 w-1.5 h-1.5 rounded-full bg-teal-500 shrink-0"></span>
                                        <span>{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif
                @endforeach

                @foreach ($textSections as $sec)
                    @if (!empty($sec['value']))
                        <section class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-3">
                            <h3 class="text-xs font-extrabold uppercase tracking-wider {{ $sec['accent'] }}">{{ $sec['title'] }}</h3>
                            <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ $sec['value'] }}</p>
                        </section>
                    @endif
                @endforeach
            </div>
        </div>

        <aside class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/80 shadow-sm lg:sticky lg:top-24 overflow-hidden">
            <div class="h-1.5 w-full bg-gradient-to-r from-teal-500 via-emerald-400 to-sky-500"></div>
            <div class="p-5 sm:p-7 space-y-5">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Starting From</span>
                    <div class="text-2xl sm:text-3xl font-extrabold text-teal-600 mt-1">
                        IDR {{ number_format((int) $package->price, 0, ',', '.') }}
                    </div>
                    @if (!empty($package->child_price))
                        <p class="text-xs text-slate-500 mt-1">Child: IDR {{ number_format((int) $package->child_price, 0, ',', '.') }}</p>
                    @endif
                </div>

                <div class="text-xs text-slate-600 space-y-2.5 border-t border-slate-100 pt-4">
                    @if (!empty($package->duration))
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400 font-semibold">Duration</span>
                            <span class="font-bold text-slate-800">{{ $package->duration }}</span>
                        </div>
                    @endif
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400 font-semibold">Min. Booking</span>
                        <span class="font-bold text-slate-800">{{ $package->min_pax ?? 1 }} Pax</span>
                    </div>
                    @if (!empty($package->allow_under_min_pax))
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400 font-semibold">Under Min. Surcharge</span>
                            <span class="font-bold text-amber-700">+{{ (int) ($package->under_min_pax_surcharge_percent ?? 50) }}%</span>
                        </div>
                    @endif
                </div>

                <a href="{{ route('booking.create', ['slug' => $package->slug ?? $package->id]) }}"
                   class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-slate-900 hover:bg-teal-600 text-white font-bold text-sm shadow-sm transition">
                    <span>Book Now</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </aside>
    </main>

    <footer class="bg-slate-950 text-slate-400 py-8 border-t border-slate-800 text-center text-xs">
        &copy; {{ date('Y') }} {{ $setting->site_name ?? 'Bali Bali Go Trip' }}. All rights reserved.
    </footer>

    <script>
        (function () {
            const track = document.querySelector('[data-itinerary-track]');
            const fill = document.querySelector('[data-itinerary-fill]');
            if (!track || !fill) return;
            const items = Array.from(track.querySelectorAll('[data-itinerary-item]'));
            function updateItineraryProgress() {
                const rect = track.getBoundingClientRect();
                const viewportAnchor = window.innerHeight * 0.45;
                const railHeight = Math.max(0, rect.height - 22);
                const rawProgress = viewportAnchor - (rect.top + 11);
                fill.style.height = `${Math.max(0, Math.min(railHeight, rawProgress))}px`;
                items.forEach((item, idx) => {
                    const node = item.querySelector('.itinerary-node');
                    if (!node) return;
                    item.classList.toggle('is-reached', idx === 0 || node.getBoundingClientRect().top <= viewportAnchor);
                });
            }
            window.addEventListener('scroll', updateItineraryProgress, { passive: true });
            window.addEventListener('resize', updateItineraryProgress);
            document.addEventListener('DOMContentLoaded', updateItineraryProgress);
            updateItineraryProgress();
        })();
    </script>

    @if ($mapStops->count() > 0)
        <script>
            (function () {
                const mapStops = @json($mapStops);
                const mapEl = document.getElementById('tourRouteMap');
                if (!mapEl || !mapStops.length || typeof L === 'undefined') return;
                function esc(str) {
                    return String(str ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
                }
                const map = L.map('tourRouteMap', { scrollWheelZoom: false });
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(map);
                const latLngs = [], markers = [];
                const pills = Array.from(document.querySelectorAll('[data-stop-pill]'));
                function setActivePill(activeIdx) { pills.forEach((pill, i) => pill.classList.toggle('is-active', i === activeIdx)); }
                mapStops.forEach((stop, idx) => {
                    const coords = [stop.lat, stop.lng];
                    latLngs.push(coords);
                    const icon = L.divIcon({ className: '', html: `<div class="tour-pin">${stop.order}</div>`, iconSize: [32, 32], iconAnchor: [16, 16], popupAnchor: [0, -18] });
                    const popupHtml = `<div style="min-width:168px;font-family:'Plus Jakarta Sans',sans-serif;"><div style="font-size:10px;font-weight:700;text-transform:uppercase;color:#0f766e;">Stop ${stop.order}</div><div style="font-size:13px;font-weight:800;color:#0f172a;margin:2px 0 4px;">${esc(stop.name)}</div><div style="font-size:11px;color:#64748b;margin-bottom:6px;">${stop.lat.toFixed(6)}, ${stop.lng.toFixed(6)}</div><a href="https://www.google.com/maps?q=${stop.lat},${stop.lng}" target="_blank" rel="noopener noreferrer" style="font-size:11px;font-weight:700;color:#0284c7;text-decoration:none;">Buka di Google Maps &nearr;</a></div>`;
                    markers.push(L.marker(coords, { icon }).addTo(map).bindPopup(popupHtml).on('click', () => setActivePill(idx)));
                });
                if (latLngs.length > 1) L.polyline(latLngs, { color: '#0ea5e9', weight: 3.5, opacity: 0.85, dashArray: '8, 8' }).addTo(map);
                const bounds = L.latLngBounds(latLngs);
                function fitAll() { setActivePill(-1); latLngs.length === 1 ? map.setView(latLngs[0], 14) : map.fitBounds(bounds, { padding: [42, 42] }); }
                fitAll();
                document.getElementById('fitAllStopsBtn')?.addEventListener('click', fitAll);
                window.focusStopMarker = function (idx) {
                    const marker = markers[idx], stop = mapStops[idx];
                    if (!marker || !stop) return;
                    setActivePill(idx);
                    map.setView([stop.lat, stop.lng], 14, { animate: true });
                    marker.openPopup();
                };
            })();
        </script>
    @endif
</body>
</html>