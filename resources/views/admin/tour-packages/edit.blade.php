@extends('admin.layouts.app')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

@php
    $selectedType = old('type', $tourPackage->type ?? 'tour');
    $existingStops = $tourPackage->destination_stops;
    $legacyExtras  = is_array($tourPackage->extra_images) ? $tourPackage->extra_images : [];

    if (empty($existingStops) || !is_array($existingStops)) {
        $fallbackName = $tourPackage->custom_destinations ?? ($tourPackage->destination->name ?? '');
        $existingStops = [[
            'name' => $fallbackName,
            'lat' => -8.409518, 'lng' => 115.188919, 'image' => $legacyExtras[0] ?? null,
        ]];
    } else {
        foreach ($existingStops as $k => $st) {
            if (empty($st['image']) && isset($legacyExtras[$k])) {
                $existingStops[$k]['image'] = $legacyExtras[$k];
            }
        }
    }

    $rawItinerary = old('itinerary_items');
    if (! is_array($rawItinerary)) {
        $sourceItinerary = $tourPackage->itinerary_text;
        $decoded = is_string($sourceItinerary) ? json_decode($sourceItinerary, true) : (is_array($sourceItinerary) ? $sourceItinerary : null);
        if (is_array($decoded)) {
            $rawItinerary = $decoded;
        } elseif (is_string($sourceItinerary) && trim($sourceItinerary) !== '') {
            $rawItinerary = [['title' => 'Itinerary', 'description' => $sourceItinerary]];
        } else {
            $rawItinerary = [];
        }
    }
    $itineraryRows = collect($rawItinerary)
        ->map(fn ($r) => [
            'title' => (string) (is_array($r) ? ($r['title'] ?? '') : ''),
            'description' => (string) (is_array($r) ? ($r['description'] ?? '') : ''),
        ])
        ->filter(fn ($r) => $r['title'] !== '' || $r['description'] !== '')
        ->values()
        ->all();
    if (count($itineraryRows) === 0) {
        $itineraryRows = [['title' => '', 'description' => '']];
    }

    $rawSchedule = old('schedule_items');
    if (! is_array($rawSchedule)) {
        $sourceSchedule = $tourPackage->schedule_items;
        $decodedSchedule = is_string($sourceSchedule) ? json_decode($sourceSchedule, true) : (is_array($sourceSchedule) ? $sourceSchedule : null);
        $rawSchedule = is_array($decodedSchedule) ? $decodedSchedule : [];
    }
    $scheduleRows = collect($rawSchedule)
        ->map(fn ($r) => [
            'time' => (string) (is_array($r) ? ($r['time'] ?? '') : ''),
            'activity' => (string) (is_array($r) ? ($r['activity'] ?? '') : ''),
        ])
        ->filter(fn ($r) => $r['time'] !== '' || $r['activity'] !== '')
        ->values()
        ->all();
    if (count($scheduleRows) === 0) {
        $scheduleRows = [['time' => '', 'activity' => '']];
    }

    $mainImageSrc = $tourPackage->image
        ? (\Illuminate\Support\Str::startsWith($tourPackage->image, ['http://', 'https://'])
            ? $tourPackage->image
            : asset('storage/' . ltrim(preg_replace('#^storage/#', '', $tourPackage->image), '/')))
        : '';

    $allowUnderMinPax = (bool) old('allow_under_min_pax', $tourPackage->allow_under_min_pax ?? false);
    $surchargePercent = old('under_min_pax_surcharge_percent', $tourPackage->under_min_pax_surcharge_percent ?? 50);

    $pointRepeaters = [
        ['name' => 'included', 'label' => 'Included', 'label_class' => 'text-emerald-700', 'placeholder' => 'Contoh: Transportasi AC + Driver', 'items' => \App\Models\TourPackage::parsePointList(old('included', $tourPackage->included ?? null))],
        ['name' => 'excluded', 'label' => 'Excluded', 'label_class' => 'text-rose-700', 'placeholder' => 'Contoh: Tiket pesawat / pengeluaran pribadi', 'items' => \App\Models\TourPackage::parsePointList(old('excluded', $tourPackage->excluded ?? null))],
        ['name' => 'what_to_bring', 'label' => 'What to Bring', 'label_class' => 'text-slate-700', 'placeholder' => 'Contoh: Sunblock, topi, sepatu nyaman', 'items' => \App\Models\TourPackage::parsePointList(old('what_to_bring', $tourPackage->what_to_bring ?? null))],
        ['name' => 'good_to_know', 'label' => 'What to Know', 'label_class' => 'text-amber-700', 'placeholder' => 'Contoh: Durasi perjalanan sekitar 8-10 jam', 'items' => \App\Models\TourPackage::parsePointList(old('good_to_know', $tourPackage->good_to_know ?? null))],
    ];
@endphp

<div class="max-w-4xl">
    <div class="mb-6">
        <a href="{{ route('tour-packages.index', ['type' => $selectedType]) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-teal-600 transition whitespace-nowrap">
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            <span>Kembali ke Daftar</span>
        </a>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-2">
            {{ $selectedType === 'activity' ? 'Edit Bali Activity' : 'Edit Bali Tour Package' }}
        </h1>
    </div>

    @if($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
            <p class="font-bold text-xs mb-1">Terjadi kesalahan saat memperbarui:</p>
            <ul class="list-disc list-inside space-y-1 text-xs">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
        <form action="{{ route('tour-packages.update', $tourPackage->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Judul <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $tourPackage->title) }}" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Kelompok <span class="text-red-500">*</span></label>
                    <select name="type" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
                        <option value="tour" @selected($selectedType === 'tour')>Bali Tour Package</option>
                        <option value="activity" @selected($selectedType === 'activity')>Bali Activities</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Durasi <span class="text-red-500">*</span></label>
                    <input type="text" name="duration" value="{{ old('duration', $tourPackage->duration) }}" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 pt-2">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Harga Adult (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="price" value="{{ old('price', $tourPackage->price) }}" required min="0" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Harga Child (Rp)</label>
                    <input type="number" name="child_price" value="{{ old('child_price', $tourPackage->child_price) }}" min="0" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Minimal Booking (Pax) <span class="text-red-500">*</span></label>
                    <input type="number" name="min_pax" value="{{ old('min_pax', $tourPackage->min_pax ?? 1) }}" required min="1" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4 space-y-3">
                <label class="inline-flex items-center gap-2.5 cursor-pointer">
                    <input type="checkbox" id="allowUnderMinPax" name="allow_under_min_pax" value="1" @checked($allowUnderMinPax) class="w-4 h-4 text-teal-600 rounded border-slate-300">
                    <span class="text-sm font-bold text-slate-800">Izinkan booking di bawah Minimal Pax (dengan surcharge)</span>
                </label>
                <div id="surchargePercentWrap" class="max-w-xs {{ $allowUnderMinPax ? '' : 'hidden' }}">
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">Tambahan Biaya / Surcharge (%)</label>
                    <input type="number" name="under_min_pax_surcharge_percent" min="0" max="300" step="1" value="{{ $surchargePercent }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Foto Utama / Sampul (Opsional)</label>
                <input type="file" id="mainImageInput" name="image" accept="image/jpeg,image/png,image/webp" onchange="previewMainImage(this)" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-xs file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-teal-50 file:text-teal-700 file:font-semibold">
                <input type="hidden" name="remove_image" id="removeMainImageInput" value="0">
                <div id="mainPreviewBox" class="{{ $mainImageSrc !== '' ? '' : 'hidden' }} mt-3 space-y-2 max-w-sm">
                    <div class="rounded-xl overflow-hidden border border-slate-200 h-44 bg-slate-100"><img id="mainPreviewImg" src="{{ $mainImageSrc }}" alt="Preview Foto Utama" class="w-full h-full object-cover"></div>
                    <button type="button" onclick="replaceMainImage()" class="px-3 py-1.5 rounded-lg border border-teal-200 bg-teal-50 text-teal-700 hover:bg-teal-100 text-xs font-semibold transition">Ganti Foto Sampul</button>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Information <span class="text-red-500">*</span></label>
                <textarea name="description" rows="6" required class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">{{ old('description', $tourPackage->description) }}</textarea>
            </div>

            <div class="pt-4 border-t border-slate-100 space-y-3" data-itinerary-repeater>
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700">Itinerary</label>
                        <p class="text-[11px] text-slate-500 mt-0.5">Judul destinasi otomatis tersinkron ke Daftar Destinasi di bawah.</p>
                    </div>
                    <button type="button" data-itinerary-add class="px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-teal-700 border border-teal-200 text-xs font-bold transition whitespace-nowrap shrink-0">+ Tambah Itinerary</button>
                </div>
                <div class="space-y-3" data-itinerary-list>
                    @foreach ($itineraryRows as $i => $row)
                        <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/70 space-y-3" data-itinerary-row>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-extrabold text-sky-700 uppercase tracking-wider" data-itinerary-label>Itinerary {{ $i + 1 }}</span>
                                <button type="button" data-itinerary-remove class="text-xs font-semibold text-red-600 hover:underline whitespace-nowrap">Hapus</button>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Judul Destinasi</label>
                                <input type="text" name="itinerary_items[{{ $i }}][title]" value="{{ $row['title'] }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-teal-500">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Deskripsi Destinasi</label>
                                <textarea name="itinerary_items[{{ $i }}][description]" rows="4" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-teal-500">{{ $row['description'] }}</textarea>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 space-y-3" data-schedule-repeater>
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700">Full Day Tour Schedule <span class="text-slate-400 font-normal normal-case">(Opsional)</span></label>
                        <p class="text-[11px] text-slate-500 mt-0.5">Contoh: 06:00 — Pickup from your hotel, 08:30 – 11:30 — Visit Pura Lempuyang.</p>
                    </div>
                    <button type="button" data-schedule-add class="px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-teal-700 border border-teal-200 text-xs font-bold transition whitespace-nowrap shrink-0">+ Tambah Jadwal</button>
                </div>
                <div class="space-y-2.5" data-schedule-list>
                    @foreach ($scheduleRows as $i => $row)
                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 p-3 rounded-2xl border border-slate-200 bg-slate-50/70 items-start" data-schedule-row>
                            <div class="sm:col-span-4">
                                <input type="text" name="schedule_items[{{ $i }}][time]" value="{{ $row['time'] }}" placeholder="06:00 - 08:30" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-teal-500">
                            </div>
                            <div class="sm:col-span-7">
                                <input type="text" name="schedule_items[{{ $i }}][activity]" value="{{ $row['activity'] }}" placeholder="Aktivitas / keterangan jadwal" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-teal-500">
                            </div>
                            <div class="sm:col-span-1 flex sm:justify-end pt-1">
                                <button type="button" data-schedule-remove class="text-xs font-semibold text-red-600 hover:underline whitespace-nowrap">Hapus</button>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">Schedule Note <span class="text-slate-400 font-normal normal-case">(Opsional)</span></label>
                    <textarea name="schedule_note" rows="2" placeholder="Contoh: Pickup times may vary slightly depending on your location." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-teal-500">{{ old('schedule_note', $tourPackage->schedule_note) }}</textarea>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100">
                <div class="mb-3"><label class="block text-xs font-bold uppercase tracking-wider text-slate-700">Foto Destinasi &amp; Lokasi Peta per Itinerary <span class="text-red-500">*</span></label></div>
                <div id="stopsContainer" class="space-y-4"></div>
            </div>

            <div class="pt-4 border-t border-slate-100 grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach ($pointRepeaters as $field)
                    @php $rows = count($field['items']) > 0 ? $field['items'] : ['']; @endphp
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/50 p-4" data-point-repeater data-name="{{ $field['name'] }}" data-placeholder="{{ $field['placeholder'] }}">
                        <div class="flex items-center justify-between gap-2 mb-2.5">
                            <label class="text-xs font-bold uppercase tracking-wider {{ $field['label_class'] }}">{{ $field['label'] }}</label>
                            <button type="button" data-point-add class="px-2.5 py-1 rounded-lg bg-white hover:bg-teal-50 text-teal-700 border border-slate-300 text-xs font-bold transition whitespace-nowrap">+ Tambah Poin</button>
                        </div>
                        <div class="space-y-2" data-point-list>
                            @foreach ($rows as $idx => $item)
                                <div class="flex items-center gap-2" data-point-row>
                                    <span class="w-6 text-right text-xs font-bold text-slate-500 select-none" data-point-num>{{ $idx + 1 }}.</span>
                                    <input type="text" name="{{ $field['name'] }}[]" value="{{ $item }}" placeholder="{{ $field['placeholder'] }}" class="flex-1 px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
                                    <button type="button" data-point-remove class="px-2.5 py-2 rounded-xl border border-rose-200 bg-white text-rose-600 hover:bg-rose-50 text-xs font-bold transition">&times;</button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Terms of Payment</label>
                    <textarea name="terms_payment" rows="4" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">{{ old('terms_payment', $tourPackage->terms_payment) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Terms &amp; Conditions</label>
                    <textarea name="terms_conditions" rows="4" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">{{ old('terms_conditions', $tourPackage->terms_conditions) }}</textarea>
                </div>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <input type="checkbox" name="is_active" id="is_active" value="1" @checked(old('is_active', $tourPackage->is_active ?? true)) class="w-4 h-4 text-teal-600 rounded border-slate-300">
                <label for="is_active" class="text-sm font-medium text-slate-700">Tampilkan di halaman tourist</label>
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit" class="px-6 py-3 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm shadow-sm transition whitespace-nowrap shrink-0">Update</button>
                <a href="{{ route('tour-packages.index', ['type' => $selectedType]) }}" class="px-5 py-3 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 font-semibold text-sm transition whitespace-nowrap shrink-0">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
    const storageBaseUrl = "{{ asset('storage') }}/";
    function escapeHtml(str) { return String(str ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;'); }
    function replaceMainImage() { document.getElementById('mainImageInput')?.click(); }
    function previewMainImage(input) {
        const box = document.getElementById('mainPreviewBox'), img = document.getElementById('mainPreviewImg'), removeFlag = document.getElementById('removeMainImageInput');
        if (input.files && input.files[0]) { if (removeFlag) removeFlag.value = '0'; const r = new FileReader(); r.onload = e => { img.src = e.target.result; box.classList.remove('hidden'); }; r.readAsDataURL(input.files[0]); }
    }
    function replaceStopImage(idx) { document.querySelector(`#stop-card-${idx} input[type="file"][name="stops[${idx}][image]"]`)?.click(); }
    function previewStopImage(input, idx) {
        const box = document.getElementById(`stop-img-preview-box-${idx}`), img = document.getElementById(`stop-img-preview-${idx}`), removeFlag = document.getElementById(`stop-remove-img-${idx}`);
        if (input.files && input.files[0]) { if (removeFlag) removeFlag.value = '0'; const r = new FileReader(); r.onload = e => { img.src = e.target.result; box.classList.remove('hidden'); }; r.readAsDataURL(input.files[0]); }
    }
    function refreshStopLabels() { document.querySelectorAll('#stopsContainer [data-stop-card]').forEach((card, i) => { const l = card.querySelector('[data-stop-label]'); if (l) l.textContent = `Destinasi Wisata ${i + 1}`; }); }
    let stopCounter = 0; const stopMaps = {};
    function addStop(name = '', lat = -8.409518, lng = 115.188919, existingImage = null) {
        const idx = stopCounter++;
        const safeLat = Number.isFinite(parseFloat(lat)) ? parseFloat(lat) : -8.409518;
        const safeLng = Number.isFinite(parseFloat(lng)) ? parseFloat(lng) : 115.188919;
        const card = document.createElement('div');
        card.id = `stop-card-${idx}`; card.setAttribute('data-stop-card', '');
        card.className = 'p-4 rounded-2xl border border-slate-200 bg-slate-50/70 space-y-3';
        const imgSrc = existingImage ? (String(existingImage).startsWith('http') ? existingImage : storageBaseUrl + String(existingImage).replace(/^storage\//, '')) : '';
        card.innerHTML = `
            <div class="flex items-center gap-2 min-w-0"><span data-stop-label class="text-xs font-extrabold text-teal-700 uppercase tracking-wider shrink-0">Destinasi Wisata</span><span class="text-xs font-bold text-slate-800 truncate" data-stop-title-preview>${escapeHtml(name) || 'Belum diisi di Itinerary'}</span></div>
            <input type="hidden" name="stops[${idx}][name]" data-stop-name-input value="${escapeHtml(name)}" required>
            <div><label class="block text-[11px] font-bold text-slate-600 mb-1">Foto Destinasi</label><input type="file" name="stops[${idx}][image]" accept="image/jpeg,image/png,image/webp" onchange="previewStopImage(this, ${idx})" class="w-full px-2.5 py-1.5 rounded-xl border border-slate-300 bg-white text-xs"><input type="hidden" name="stops[${idx}][existing_image]" id="stop-existing-img-${idx}" value="${escapeHtml(existingImage ?? '')}"><input type="hidden" name="stops[${idx}][remove_image]" id="stop-remove-img-${idx}" value="0"></div>
            <div id="stop-img-preview-box-${idx}" class="${imgSrc ? '' : 'hidden'} space-y-2 max-w-xs"><div class="rounded-xl overflow-hidden border border-slate-200 h-36 bg-slate-100"><img id="stop-img-preview-${idx}" src="${escapeHtml(imgSrc)}" alt="Preview Spot" class="w-full h-full object-cover"></div><button type="button" onclick="replaceStopImage(${idx})" class="px-3 py-1.5 rounded-lg border border-teal-200 bg-teal-50 text-teal-700 hover:bg-teal-100 text-xs font-semibold transition">Ganti Foto</button></div>
            <div class="flex gap-2"><input type="text" id="search-${idx}" placeholder="Cari titik lokasi di peta..." onkeydown="if(event.key==='Enter'){event.preventDefault(); searchStopMap(${idx});}" class="flex-1 px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-xs focus:outline-none focus:ring-2 focus:ring-teal-500"><button type="button" onclick="searchStopMap(${idx})" class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold whitespace-nowrap shrink-0">Cari Peta</button></div>
            <div id="map-${idx}" class="w-full h-44 rounded-xl border border-slate-300 z-10"></div>
            <div class="flex items-center justify-between gap-2 text-[11px] text-slate-500"><span id="coord-text-${idx}">Koordinat: ${safeLat.toFixed(6)}, ${safeLng.toFixed(6)}</span><a id="gmap-link-${idx}" href="https://www.google.com/maps?q=${safeLat},${safeLng}" target="_blank" class="font-bold text-sky-600 hover:underline whitespace-nowrap shrink-0">Buka di Google Maps &nearr;</a></div>
            <input type="hidden" name="stops[${idx}][lat]" id="lat-${idx}" value="${safeLat}"><input type="hidden" name="stops[${idx}][lng]" id="lng-${idx}" value="${safeLng}">`;
        document.getElementById('stopsContainer').appendChild(card);
        refreshStopLabels();
        const map = L.map(`map-${idx}`).setView([safeLat, safeLng], 11);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(map);
        const marker = L.marker([safeLat, safeLng], { draggable: true }).addTo(map);
        function syncStopCoords(newLat, newLng) {
            document.getElementById(`lat-${idx}`).value = newLat.toFixed(6);
            document.getElementById(`lng-${idx}`).value = newLng.toFixed(6);
            document.getElementById(`coord-text-${idx}`).innerText = `Koordinat: ${newLat.toFixed(6)}, ${newLng.toFixed(6)}`;
            document.getElementById(`gmap-link-${idx}`).href = `https://www.google.com/maps?q=${newLat.toFixed(6)},${newLng.toFixed(6)}`;
        }
        marker.on('dragend', () => { const p = marker.getLatLng(); syncStopCoords(p.lat, p.lng); });
        map.on('click', e => { marker.setLatLng(e.latlng); syncStopCoords(e.latlng.lat, e.latlng.lng); });
        stopMaps[idx] = { map, marker, syncStopCoords };
    }
    function searchStopMap(idx) {
        const query = document.getElementById(`search-${idx}`).value; if (!query) return;
        fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query + ' Bali')}`).then(r => r.json()).then(data => {
            if (data?.length) { const lat = parseFloat(data[0].lat), lon = parseFloat(data[0].lon); stopMaps[idx]?.map.setView([lat, lon], 14); stopMaps[idx]?.marker.setLatLng([lat, lon]); stopMaps[idx]?.syncStopCoords(lat, lon); }
            else alert('Lokasi tidak ditemukan.');
        }).catch(() => alert('Gagal memuat pencarian peta.'));
    }
    function syncStopsFromItinerary() {
        const itRows = Array.from(document.querySelectorAll('[data-itinerary-list] [data-itinerary-row]'));
        const titles = itRows.map(row => row.querySelector('input[name*="[title]"]')?.value?.trim() || '');
        const desiredCount = Math.max(1, titles.length);
        let stopCards = Array.from(document.querySelectorAll('#stopsContainer [data-stop-card]'));
        while (stopCards.length < desiredCount) { addStop(''); stopCards = Array.from(document.querySelectorAll('#stopsContainer [data-stop-card]')); }
        while (stopCards.length > desiredCount && stopCards.length > 1) { const last = stopCards.pop(); const idx = last.id.replace('stop-card-', ''); stopMaps[idx]?.map.remove(); delete stopMaps[idx]; last.remove(); }
        stopCards.forEach((card, i) => {
            const title = titles[i] || '';
            const nameInput = card.querySelector('[data-stop-name-input]'), preview = card.querySelector('[data-stop-title-preview]');
            if (nameInput) nameInput.value = title; if (preview) preview.textContent = title || 'Belum diisi di Itinerary';
        });
        refreshStopLabels();
    }
    function initItineraryRepeater() {
        const box = document.querySelector('[data-itinerary-repeater]'); if (!box) return;
        const list = box.querySelector('[data-itinerary-list]'), addBtn = box.querySelector('[data-itinerary-add]');
        let counter = list.querySelectorAll('[data-itinerary-row]').length;
        const renumber = () => list.querySelectorAll('[data-itinerary-row]').forEach((row, i) => { const l = row.querySelector('[data-itinerary-label]'); if (l) l.textContent = `Itinerary ${i + 1}`; });
        addBtn?.addEventListener('click', () => {
            const idx = counter++, row = document.createElement('div');
            row.className = 'p-4 rounded-2xl border border-slate-200 bg-slate-50/70 space-y-3'; row.setAttribute('data-itinerary-row', '');
            row.innerHTML = `<div class="flex items-center justify-between gap-2"><span class="text-xs font-extrabold text-sky-700 uppercase tracking-wider" data-itinerary-label>Itinerary</span><button type="button" data-itinerary-remove class="text-xs font-semibold text-red-600 hover:underline whitespace-nowrap">Hapus</button></div><div><label class="block text-[11px] font-bold text-slate-600 mb-1">Judul Destinasi</label><input type="text" name="itinerary_items[${idx}][title]" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-teal-500"></div><div><label class="block text-[11px] font-bold text-slate-600 mb-1">Deskripsi Destinasi</label><textarea name="itinerary_items[${idx}][description]" rows="4" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-teal-500"></textarea></div>`;
            list.appendChild(row); renumber(); syncStopsFromItinerary(); row.querySelector('input')?.focus();
        });
        list?.addEventListener('input', e => { if (e.target.matches('input[name*="[title]"]')) syncStopsFromItinerary(); });
        list?.addEventListener('click', e => {
            const btn = e.target.closest('[data-itinerary-remove]'); if (!btn) return;
            const rows = list.querySelectorAll('[data-itinerary-row]'), row = btn.closest('[data-itinerary-row]');
            if (rows.length > 1) { row.remove(); renumber(); } else if (row) row.querySelectorAll('input, textarea').forEach(el => el.value = '');
            syncStopsFromItinerary();
        });
    }
    function initScheduleRepeater() {
        const box = document.querySelector('[data-schedule-repeater]'); if (!box) return;
        const list = box.querySelector('[data-schedule-list]'), addBtn = box.querySelector('[data-schedule-add]');
        let counter = list.querySelectorAll('[data-schedule-row]').length;
        addBtn?.addEventListener('click', () => {
            const idx = counter++, row = document.createElement('div');
            row.className = 'grid grid-cols-1 sm:grid-cols-12 gap-2.5 p-3 rounded-2xl border border-slate-200 bg-slate-50/70 items-start';
            row.setAttribute('data-schedule-row', '');
            row.innerHTML = `<div class="sm:col-span-4"><input type="text" name="schedule_items[${idx}][time]" placeholder="06:00 - 08:30" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-teal-500"></div><div class="sm:col-span-7"><input type="text" name="schedule_items[${idx}][activity]" placeholder="Aktivitas / keterangan jadwal" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-teal-500"></div><div class="sm:col-span-1 flex sm:justify-end pt-1"><button type="button" data-schedule-remove class="text-xs font-semibold text-red-600 hover:underline whitespace-nowrap">Hapus</button></div>`;
            list.appendChild(row); row.querySelector('input')?.focus();
        });
        list?.addEventListener('click', e => {
            const btn = e.target.closest('[data-schedule-remove]'); if (!btn) return;
            const rows = list.querySelectorAll('[data-schedule-row]'), row = btn.closest('[data-schedule-row]');
            if (rows.length > 1) row.remove();
            else if (row) row.querySelectorAll('input').forEach(el => el.value = '');
        });
    }
    function initPointRepeaters() {
        document.querySelectorAll('[data-point-repeater]').forEach(box => {
            const name = box.dataset.name, placeholder = box.dataset.placeholder || '', list = box.querySelector('[data-point-list]'), addBtn = box.querySelector('[data-point-add]');
            const renumber = () => list.querySelectorAll('[data-point-row]').forEach((row, idx) => { const n = row.querySelector('[data-point-num]'); if (n) n.textContent = `${idx + 1}.`; });
            addBtn?.addEventListener('click', () => {
                const row = document.createElement('div'); row.className = 'flex items-center gap-2'; row.setAttribute('data-point-row', '');
                row.innerHTML = `<span class="w-6 text-right text-xs font-bold text-slate-500 select-none" data-point-num></span><input type="text" name="${name}[]" placeholder="${escapeHtml(placeholder)}" class="flex-1 px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition"><button type="button" data-point-remove class="px-2.5 py-2 rounded-xl border border-rose-200 bg-white text-rose-600 hover:bg-rose-50 text-xs font-bold transition">&times;</button>`;
                list.appendChild(row); renumber(); row.querySelector('input')?.focus();
            });
            list?.addEventListener('click', e => {
                const btn = e.target.closest('[data-point-remove]'); if (!btn) return;
                const rows = list.querySelectorAll('[data-point-row]'), row = btn.closest('[data-point-row]');
                if (rows.length > 1) { row.remove(); renumber(); } else if (row) { const input = row.querySelector('input'); if (input) input.value = ''; }
            });
        });
    }
    document.addEventListener('DOMContentLoaded', () => {
        const allowCheckbox = document.getElementById('allowUnderMinPax'), surchargeWrap = document.getElementById('surchargePercentWrap');
        allowCheckbox?.addEventListener('change', () => surchargeWrap?.classList.toggle('hidden', !allowCheckbox.checked));
        const oldStops = @json(old('stops', []));
        const existingStops = @json($existingStops);
        const stopsToRender = (Array.isArray(oldStops) && oldStops.length) ? oldStops : existingStops;
        if (Array.isArray(stopsToRender) && stopsToRender.length) {
            stopsToRender.forEach(s => addStop(s.name ?? '', s.lat ?? -8.409518, s.lng ?? 115.188919, s.existing_image ?? s.image ?? null));
        } else addStop();
        initItineraryRepeater(); initScheduleRepeater(); initPointRepeaters(); syncStopsFromItinerary();
    });
</script>
@endsection