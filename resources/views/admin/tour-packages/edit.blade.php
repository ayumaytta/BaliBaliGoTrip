@extends('admin.layouts.app')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<div class="max-w-4xl">
    <div class="mb-6">
        <a href="{{ route('tour-packages.index') }}"
           class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-teal-600 transition whitespace-nowrap">
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
            </svg>
            <span>Kembali ke Daftar Paket</span>
        </a>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-2">Edit Paket Tour</h1>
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

    @php
        $existingStops = $tourPackage->destination_stops;
        $legacyExtras  = is_array($tourPackage->extra_images) ? $tourPackage->extra_images : [];

        if (empty($existingStops) || !is_array($existingStops)) {
            $fallbackName = $tourPackage->custom_destinations ?? ($tourPackage->destination->name ?? '');
            $existingStops = [
                [
                    'name'        => $fallbackName,
                    'description' => '',
                    'lat'         => -8.409518,
                    'lng'         => 115.188919,
                    'image'       => $legacyExtras[0] ?? null,
                ]
            ];
        } else {
            foreach ($existingStops as $k => $st) {
                if (empty($st['image']) && isset($legacyExtras[$k])) {
                    $existingStops[$k]['image'] = $legacyExtras[$k];
                }
            }
        }
    @endphp

    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
        <form action="{{ route('tour-packages.update', $tourPackage->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Judul Paket Tour <span class="text-red-500">*</span>
                </label>
                <input type="text" name="title" value="{{ old('title', $tourPackage->title) }}" required
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Durasi <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="duration" value="{{ old('duration', $tourPackage->duration) }}" required
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Kategori <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="category" value="{{ old('category', $tourPackage->category) }}" required
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
                </div>
            </div>

            <!-- HARGA ADULT, HARGA CHILD & MINIMAL BOOKING -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 pt-2">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Harga Adult (Rp) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="price" value="{{ old('price', $tourPackage->price) }}" required min="0"
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Harga Child (Rp) <span class="text-slate-400 font-normal normal-case">(Opsional)</span>
                    </label>
                    <input type="number" name="child_price" value="{{ old('child_price', $tourPackage->child_price) }}" min="0" placeholder="350000"
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
                    <p class="text-[11px] text-slate-400 mt-1">Kosongkan jika sama dengan harga Adult.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Minimal Booking (Pax) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="min_pax" value="{{ old('min_pax', $tourPackage->min_pax ?? 1) }}" required min="1"
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Badge Label (Opsional)
                </label>
                <input type="text" name="badge" value="{{ old('badge', $tourPackage->badge) }}"
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
            </div>

            <!-- DAFTAR DESTINASI, FOTO SPOT, DESKRIPSI SPOT & MAPS MASING-MASING TEMPAT -->
            <div class="pt-4 border-t border-slate-100">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                            Daftar Destinasi, Foto Spot, Deskripsi & Lokasi Peta <span class="text-red-500">*</span>
                        </label>
                        <p class="text-[11px] text-slate-500 mt-0.5">Ubah nama tempat, deskripsi singkat destinasi, foto masing-masing tempat, atau titik petanya.</p>
                    </div>
                    <button type="button" onclick="addStop()"
                            class="px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-teal-700 border border-teal-200 text-xs font-bold transition whitespace-nowrap shrink-0">
                        + Tambah Destinasi
                    </button>
                </div>

                <div id="stopsContainer" class="space-y-4"></div>
            </div>

            <!-- UPLOAD & PREVIEW FOTO UTAMA -->
            <div class="pt-4 border-t border-slate-100">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Ganti Foto Utama / Sampul Paket (Opsional)
                </label>
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                       onchange="previewMainImage(this)"
                       class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-xs file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-teal-50 file:text-teal-700 file:font-semibold">
                <p class="text-[11px] text-slate-400 mt-1">Format: JPG, PNG, WEBP (Maks. 5MB)</p>

                <div id="mainPreviewBox" class="{{ $tourPackage->image ? '' : 'hidden' }} mt-3 rounded-xl overflow-hidden border border-slate-200 h-44 max-w-sm bg-slate-100">
                    <img id="mainPreviewImg" src="{{ $tourPackage->image ? asset('storage/' . $tourPackage->image) : '' }}" alt="Preview Foto Utama" class="w-full h-full object-cover">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Information <span class="text-red-500">*</span>
                </label>
                <textarea name="description" rows="5" required
                          class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">{{ old('description', $tourPackage->description) }}</textarea>
            </div>

            <!-- DETAIL TAMBAHAN PAKET (1 BARIS = 1 POIN) -->
            <div class="pt-4 border-t border-slate-100 space-y-4">
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900 uppercase tracking-wider">Informasi Tambahan Paket</h2>
                    <p class="text-[11px] text-slate-500 mt-0.5">Tulis 1 poin per baris (tekan Enter untuk poin baru). Kosongkan jika tidak perlu ditampilkan.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                            Itinerary (1 baris = 1 jadwal/poin)
                        </label>
                        <textarea name="itinerary_text" rows="5" placeholder="08:00 - Pick up at hotel&#10;09:30 - Arrive at Melasti Beach&#10;11:30 - Visit GWK Cultural Park&#10;14:00 - Lunch&#10;16:30 - Uluwatu Temple & Kecak Dance"
                                  class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">{{ old('itinerary_text', $tourPackage->itinerary_text) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-emerald-700 mb-2">
                            Included (Termasuk)
                        </label>
                        <textarea name="included" rows="4" placeholder="Private air-conditioned car&#10;English speaking driver&#10;Fuel & parking fees"
                                  class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">{{ old('included', $tourPackage->included) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-rose-700 mb-2">
                            Excluded (Tidak Termasuk)
                        </label>
                        <textarea name="excluded" rows="4" placeholder="Personal expenses&#10;Lunch & drinks&#10;Tipping for driver"
                                  class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">{{ old('excluded', $tourPackage->excluded) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                            What to Bring (Yang Perlu Dibawa)
                        </label>
                        <textarea name="what_to_bring" rows="4" placeholder="Comfortable shoes&#10;Sunscreen & hat&#10;Cash in IDR for personal needs"
                                  class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">{{ old('what_to_bring', $tourPackage->what_to_bring) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-amber-700 mb-2">
                            What to Know (Perlu Diketahui)
                        </label>
                        <textarea name="good_to_know" rows="4" placeholder="Wear modest clothing when visiting temples&#10;Free cancellation up to 24 hours before"
                                  class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">{{ old('good_to_know', $tourPackage->good_to_know) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                            Terms of Payment (Ketentuan Pembayaran)
                        </label>
                        <textarea name="terms_payment" rows="4" placeholder="Cash on the day in IDR&#10;No deposit required for standard booking"
                                  class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">{{ old('terms_payment', $tourPackage->terms_payment) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                            Terms & Conditions (Syarat & Ketentuan)
                        </label>
                        <textarea name="terms_conditions" rows="4" placeholder="Prices are per person based on minimum booking&#10;Pickup time depends on your hotel location"
                                  class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">{{ old('terms_conditions', $tourPackage->terms_conditions) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <input type="checkbox" name="is_active" id="is_active" value="1" @checked(old('is_active', $tourPackage->is_active ?? true)) class="w-4 h-4 text-teal-600 rounded border-slate-300">
                <label for="is_active" class="text-sm font-medium text-slate-700">Tampilkan paket ini di website</label>
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit" class="px-6 py-3 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm shadow-sm transition whitespace-nowrap shrink-0">
                    Update Paket Tour
                </button>
                <a href="{{ route('tour-packages.index') }}" class="px-5 py-3 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 font-semibold text-sm transition whitespace-nowrap shrink-0">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    const storageBaseUrl = "{{ asset('storage') }}/";

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function previewMainImage(input) {
        const box = document.getElementById('mainPreviewBox');
        const img = document.getElementById('mainPreviewImg');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
                box.classList.remove('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function previewStopImage(input, idx) {
        const box = document.getElementById(`stop-img-preview-box-${idx}`);
        const img = document.getElementById(`stop-img-preview-${idx}`);
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
                box.classList.remove('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    let stopCounter = 0;
    const stopMaps = {};

    function addStop(name = '', description = '', lat = -8.409518, lng = 115.188919, existingImage = '') {
        const idx = stopCounter++;
        const container = document.getElementById('stopsContainer');

        const numLat = Number.isFinite(parseFloat(lat)) ? parseFloat(lat) : -8.409518;
        const numLng = Number.isFinite(parseFloat(lng)) ? parseFloat(lng) : 115.188919;
        const cleanExisting = String(existingImage || '');
        const hasImg = cleanExisting.length > 0;
        const imgSrc = hasImg ? (cleanExisting.startsWith('http') ? cleanExisting : storageBaseUrl + cleanExisting) : '';

        const card = document.createElement('div');
        card.id = `stop-card-${idx}`;
        card.className = 'p-4 rounded-2xl border border-slate-200 bg-slate-50/70 space-y-3';
        card.innerHTML = `
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-extrabold text-teal-700 uppercase tracking-wider">Destinasi Wisata</span>
                <button type="button" onclick="removeStop(${idx})" class="text-xs font-semibold text-red-600 hover:underline whitespace-nowrap">
                    Hapus
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Nama Tempat / Judul Foto *</label>
                    <input type="text" name="stops[${idx}][name]" value="${escapeHtml(name)}" required
                           placeholder="Misal: Taman Ujung"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Foto Destinasi Ini ${hasImg ? '(Ganti Opsional)' : ''}</label>
                    <input type="file" name="stops[${idx}][image]" accept="image/jpeg,image/png,image/webp"
                           onchange="previewStopImage(this, ${idx})"
                           class="w-full px-2.5 py-1.5 rounded-xl border border-slate-300 bg-white text-xs file:mr-2.5 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-teal-50 file:text-teal-700 file:font-semibold">
                </div>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Deskripsi Destinasi (Tampil saat foto diklik)</label>
                <textarea name="stops[${idx}][description]" rows="2"
                          placeholder="Tuliskan penjelasan singkat tentang keindahan atau aktivitas di tempat wisata ini..."
                          class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-xs focus:outline-none focus:ring-2 focus:ring-teal-500">${escapeHtml(description)}</textarea>
            </div>

            <input type="hidden" name="stops[${idx}][existing_image]" value="${escapeHtml(cleanExisting)}">

            <div id="stop-img-preview-box-${idx}" class="${hasImg ? '' : 'hidden'} rounded-xl overflow-hidden border border-slate-200 h-36 max-w-xs bg-slate-100">
                <img id="stop-img-preview-${idx}" src="${escapeHtml(imgSrc)}" alt="Preview Spot" class="w-full h-full object-cover">
            </div>

            <div class="flex gap-2">
                <input type="text" id="search-${idx}" placeholder="Cari titik lokasi di peta..."
                       onkeydown="if(event.key==='Enter'){event.preventDefault(); searchStopMap(${idx});}"
                       class="flex-1 px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-xs focus:outline-none focus:ring-2 focus:ring-teal-500">
                <button type="button" onclick="searchStopMap(${idx})"
                        class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold whitespace-nowrap shrink-0">
                    Cari Peta
                </button>
            </div>

            <div id="map-${idx}" class="w-full h-44 rounded-xl border border-slate-300 z-10"></div>

            <div class="flex items-center justify-between gap-2 text-[11px] text-slate-500">
                <span id="coord-text-${idx}">Koordinat: ${numLat.toFixed(6)}, ${numLng.toFixed(6)}</span>
                <a id="gmap-link-${idx}" href="https://www.google.com/maps?q=${numLat},${numLng}" target="_blank" class="font-bold text-sky-600 hover:underline whitespace-nowrap shrink-0">
                    Buka di Google Maps &nearr;
                </a>
            </div>

            <input type="hidden" name="stops[${idx}][lat]" id="lat-${idx}" value="${numLat}">
            <input type="hidden" name="stops[${idx}][lng]" id="lng-${idx}" value="${numLng}">
        `;

        container.appendChild(card);

        const map = L.map(`map-${idx}`).setView([numLat, numLng], 12);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        const marker = L.marker([numLat, numLng], { draggable: true }).addTo(map);

        function syncStopCoords(newLat, newLng) {
            document.getElementById(`lat-${idx}`).value = newLat.toFixed(6);
            document.getElementById(`lng-${idx}`).value = newLng.toFixed(6);
            document.getElementById(`coord-text-${idx}`).innerText = `Koordinat: ${newLat.toFixed(6)}, ${newLng.toFixed(6)}`;
            document.getElementById(`gmap-link-${idx}`).href = `https://www.google.com/maps?q=${newLat.toFixed(6)},${newLng.toFixed(6)}`;
        }

        marker.on('dragend', function() {
            const pos = marker.getLatLng();
            syncStopCoords(pos.lat, pos.lng);
        });

        map.on('click', function(e) {
            marker.setLatLng(e.latlng);
            syncStopCoords(e.latlng.lat, e.latlng.lng);
        });

        stopMaps[idx] = { map, marker, syncStopCoords };
    }

    function removeStop(idx) {
        const total = document.querySelectorAll('#stopsContainer > div').length;
        if (total <= 1) {
            alert('Minimal harus ada 1 destinasi dalam paket tour.');
            return;
        }
        if (stopMaps[idx]) {
            stopMaps[idx].map.remove();
            delete stopMaps[idx];
        }
        document.getElementById(`stop-card-${idx}`)?.remove();
    }

    function searchStopMap(idx) {
        const query = document.getElementById(`search-${idx}`).value;
        if (!query) return;

        fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query + ' Bali')}`)
            .then(res => res.json())
            .then(data => {
                if (data && data.length > 0) {
                    const lat = parseFloat(data[0].lat);
                    const lon = parseFloat(data[0].lon);
                    const obj = stopMaps[idx];
                    if (obj) {
                        obj.map.setView([lat, lon], 14);
                        obj.marker.setLatLng([lat, lon]);
                        obj.syncStopCoords(lat, lon);
                    }
                } else {
                    alert('Lokasi tidak ditemukan. Silakan klik langsung titiknya pada peta.');
                }
            })
            .catch(() => {
                alert('Gagal memuat pencarian peta. Silakan klik langsung titiknya pada peta.');
            });
    }

    const savedStops = @json(old('stops', $existingStops));
    document.addEventListener('DOMContentLoaded', function() {
        const list = Array.isArray(savedStops) && savedStops.length > 0 ? savedStops : [{}];
        list.forEach(stop => {
            addStop(
                stop.name || '',
                stop.description || '',
                stop.lat || -8.409518,
                stop.lng || 115.188919,
                stop.existing_image || stop.image || ''
            );
        });
    });
</script>
@endsection