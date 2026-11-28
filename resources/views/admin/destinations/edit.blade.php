@extends('admin.layouts.app')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<div class="max-w-3xl">
    <div class="mb-6">
        <a href="{{ route('destinations.index') }}" class="text-xs font-semibold text-slate-500 hover:text-teal-600 transition">
            &larr; Kembali ke Daftar Destinasi
        </a>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-2">Edit Destinasi Wisata</h1>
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
        $coords = explode(',', $destination->google_maps ?? '-8.409518,115.188919');
        $initLat = isset($coords[0]) && is_numeric(trim($coords[0])) ? trim($coords[0]) : '-8.409518';
        $initLng = isset($coords[1]) && is_numeric(trim($coords[1])) ? trim($coords[1]) : '115.188919';
    @endphp

    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
        <form action="{{ route('destinations.update', $destination->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Nama Destinasi <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" value="{{ old('name', $destination->name) }}" required
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Deskripsi Lengkap
                </label>
                <textarea name="description" rows="5"
                          class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">{{ old('description', $destination->description) }}</textarea>
            </div>

            <!-- UPLOAD & PREVIEW FOTO -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Ganti Foto Utama (Opsional)
                    </label>
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                           onchange="previewMainImage(this)"
                           class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-xs file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-teal-50 file:text-teal-700 file:font-semibold">
                    <p class="text-[11px] text-slate-400 mt-1">Format: JPG, PNG, WEBP (Maks. 5MB)</p>

                    <div id="mainPreviewBox" class="{{ $destination->image ? '' : 'hidden' }} mt-3 relative rounded-xl overflow-hidden border border-slate-200 h-40 bg-slate-100">
                        <img id="mainPreviewImg" src="{{ $destination->image ? asset('storage/' . $destination->image) : '' }}" alt="Preview Foto Utama" class="w-full h-full object-cover">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Tambah Foto Lain ({{ count($destination->extra_images ?? []) }} tersimpan)
                    </label>
                    <input type="file" name="extra_images[]" multiple accept="image/jpeg,image/png,image/webp"
                           onchange="previewExtraImages(this)"
                           class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-xs file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-teal-50 file:text-teal-700 file:font-semibold">
                    <p class="text-[11px] text-slate-400 mt-1">Bisa pilih beberapa foto sekaligus</p>

                    <div id="extraPreviewGrid" class="grid grid-cols-3 gap-2 mt-3">
                        @if(is_array($destination->extra_images))
                            @foreach($destination->extra_images as $extra)
                                <div class="h-20 rounded-lg overflow-hidden border border-slate-200 bg-slate-100">
                                    <img src="{{ asset('storage/' . $extra) }}" class="w-full h-full object-cover">
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>

            <!-- PETA LOKASI -->
            <div class="pt-2 border-t border-slate-100">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Lokasi Destinasi
                    </label>
                    <a id="openGoogleMapsBtn" href="https://www.google.com/maps?q={{ $initLat }},{{ $initLng }}" target="_blank"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-sky-50 text-sky-700 hover:bg-sky-100 border border-sky-200 text-xs font-bold transition">
                        🗺️ Lihat di Google Maps &nearr;
                    </a>
                </div>
                
                <div class="flex gap-2 mb-3">
                    <input type="text" id="mapSearch" placeholder="Cari nama tempat di Bali (misal: Uluwatu, Kintamani, Tanah Lot...)"
                           onkeydown="if(event.key==='Enter'){event.preventDefault(); searchLocation();}"
                           class="flex-1 px-4 py-2.5 rounded-xl border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-teal-500">
                    <button type="button" onclick="searchLocation()"
                            class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold transition">
                        Cari
                    </button>
                </div>

                <div id="adminMap" class="w-full h-72 rounded-2xl border border-slate-300 z-10"></div>
                <p class="text-[11px] text-slate-500 mt-1.5" id="coordDisplay">
                    Klik pada peta atau geser pin biru untuk menentukan titik lokasi ({{ $initLat }}, {{ $initLng }})
                </p>

                <input type="hidden" name="google_maps" id="googleMapsInput" value="{{ old('google_maps', $initLat . ',' . $initLng) }}">
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ ($destination->is_active ?? true) ? 'checked' : '' }} class="w-4 h-4 text-teal-600 rounded border-slate-300">
                <label for="is_active" class="text-sm font-medium text-slate-700">Tampilkan destinasi ini di website</label>
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit" class="px-6 py-3 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm shadow-sm transition">
                    Update Destinasi
                </button>
                <a href="{{ route('destinations.index') }}" class="px-5 py-3 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 font-semibold text-sm transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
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

    function previewExtraImages(input) {
        const grid = document.getElementById('extraPreviewGrid');
        if (input.files) {
            Array.from(input.files).forEach(file => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'h-20 rounded-lg overflow-hidden border border-teal-300 bg-slate-100';
                    div.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
                    grid.appendChild(div);
                };
                reader.readAsDataURL(file);
            });
        }
    }

    let defaultLat = parseFloat("{{ $initLat }}");
    let defaultLng = parseFloat("{{ $initLng }}");

    const map = L.map('adminMap').setView([defaultLat, defaultLng], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    let marker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(map);

    function updateCoords(lat, lng) {
        const formatted = lat.toFixed(6) + ',' + lng.toFixed(6);
        document.getElementById('googleMapsInput').value = formatted;
        document.getElementById('coordDisplay').innerText = 'Titik lokasi terpilih: ' + formatted;
        document.getElementById('openGoogleMapsBtn').href = 'https://www.google.com/maps?q=' + formatted;
    }

    marker.on('dragend', function() {
        const pos = marker.getLatLng();
        updateCoords(pos.lat, pos.lng);
    });

    map.on('click', function(e) {
        marker.setLatLng(e.latlng);
        updateCoords(e.latlng.lat, e.latlng.lng);
    });

    function searchLocation() {
        const query = document.getElementById('mapSearch').value;
        if (!query) return;

        fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query + ' Bali')}`)
            .then(res => res.json())
            .then(data => {
                if (data && data.length > 0) {
                    const lat = parseFloat(data[0].lat);
                    const lon = parseFloat(data[0].lon);
                    map.setView([lat, lon], 14);
                    marker.setLatLng([lat, lon]);
                    updateCoords(lat, lon);
                } else {
                    alert('Lokasi tidak ditemukan. Silakan klik langsung titiknya pada peta.');
                }
            });
    }
</script>
@endsection