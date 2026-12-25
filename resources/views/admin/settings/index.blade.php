@extends('admin.layouts.app')

@section('content')
<div class="max-w-3xl">
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Website Settings</h1>
        <p class="text-sm text-slate-500 mt-1">Atur identitas website, foto background utama, nomor kontak, dan media sosial. Semua kolom bersifat opsional.</p>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium flex items-center gap-2">
            <i class="bi bi-check-circle-fill shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs">
            <p class="font-bold mb-1">Terjadi kesalahan saat menyimpan:</p>
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $logoSrc = !empty($setting->logo)
            ? (\Illuminate\Support\Str::startsWith($setting->logo, ['http://', 'https://']) ? $setting->logo : asset('storage/' . $setting->logo))
            : '';
        $heroSrc = !empty($setting->hero_image)
            ? (\Illuminate\Support\Str::startsWith($setting->hero_image, ['http://', 'https://']) ? $setting->hero_image : asset('storage/' . $setting->hero_image))
            : '';
    @endphp

    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- Nama Website -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Nama Website</label>
                <input type="text" name="site_name" value="{{ old('site_name', $setting->site_name ?? '') }}" placeholder="Bali Bali Go Trip"
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none transition">
            </div>

            <!-- Logo & Foto Background Hero dengan Live Preview -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Logo / Foto Profil Pojok Kiri</label>
                    <input type="file" name="logo" id="logoInput" accept="image/jpeg,image/png,image/webp"
                           onchange="previewSettingsImage(this, 'logoPreviewImg', 'logoPreviewContainer', 'logoPreviewLabel')"
                           class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-xs file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-teal-50 file:text-teal-700 file:font-semibold">
                    <p class="text-[11px] text-slate-400 mt-1">Format: JPG, PNG, WEBP (Maks. 5MB)</p>
                    
                    <div id="logoPreviewContainer" class="mt-3 {{ $logoSrc !== '' ? '' : 'hidden' }} flex items-center gap-3 p-2.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <img id="logoPreviewImg" 
                             src="{{ $logoSrc }}" 
                             alt="Preview Logo" 
                             class="h-14 w-14 rounded-full object-cover border-2 border-teal-600 bg-slate-100 shrink-0">
                        <div class="min-w-0">
                            <span id="logoPreviewLabel" class="text-xs font-bold text-slate-700 block truncate">Logo tersimpan</span>
                            <span class="text-[11px] text-slate-400 block">Pilih file baru untuk mengganti</span>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Foto Background Halaman Utama</label>
                    <input type="file" name="hero_image" id="heroInput" accept="image/jpeg,image/png,image/webp"
                           onchange="previewSettingsImage(this, 'heroPreviewImg', 'heroPreviewContainer', 'heroPreviewLabel')"
                           class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-xs file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-teal-50 file:text-teal-700 file:font-semibold">
                    <p class="text-[11px] text-slate-400 mt-1">Format: JPG, PNG, WEBP (Maks. 5MB)</p>
                    
                    <div id="heroPreviewContainer" class="mt-3 {{ $heroSrc !== '' ? '' : 'hidden' }} p-2.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <img id="heroPreviewImg" 
                             src="{{ $heroSrc }}" 
                             alt="Preview Hero" 
                             class="h-24 w-full rounded-lg object-cover border border-slate-200 bg-slate-100">
                        <span id="heroPreviewLabel" class="text-[11px] font-semibold text-slate-500 mt-1.5 block truncate">Foto background tersimpan</span>
                    </div>
                </div>
            </div>

            <!-- Kontak -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">No. Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone', $setting->phone ?? '') }}" placeholder="+62 812..."
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none transition">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">WhatsApp</label>
                    <input type="text" name="whatsapp" value="{{ old('whatsapp', $setting->whatsapp ?? '') }}" placeholder="62812..."
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none transition">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email', $setting->email ?? '') }}" placeholder="info@balibaligotrip.com"
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none transition">
                </div>
            </div>

            <!-- Media Sosial -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Instagram</label>
                    <input type="text" name="instagram" value="{{ old('instagram', $setting->instagram ?? '') }}" placeholder="https://instagram.com/..."
                           class="w-full px-3.5 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none transition">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">TikTok</label>
                    <input type="text" name="tiktok" value="{{ old('tiktok', $setting->tiktok ?? '') }}" placeholder="https://tiktok.com/@..."
                           class="w-full px-3.5 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none transition">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Facebook</label>
                    <input type="text" name="facebook" value="{{ old('facebook', $setting->facebook ?? '') }}" placeholder="https://facebook.com/..."
                           class="w-full px-3.5 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none transition">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">YouTube</label>
                    <input type="text" name="youtube" value="{{ old('youtube', $setting->youtube ?? '') }}" placeholder="https://youtube.com/..."
                           class="w-full px-3.5 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none transition">
                </div>
            </div>

            <!-- Alamat Kantor -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Alamat Kantor</label>
                <textarea name="address" rows="3" placeholder="Jl. Raya Kuta No. 123, Badung, Bali"
                          class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none transition">{{ old('address', $setting->address ?? '') }}</textarea>
            </div>

            <!-- Tentang Perusahaan -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Tentang Perusahaan</label>
                <textarea name="about" rows="4" placeholder="Deskripsi singkat mengenai Bali Bali Go Trip..."
                          class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none transition">{{ old('about', $setting->about ?? '') }}</textarea>
            </div>

            <div class="pt-2">
                <button type="submit" class="px-6 py-3 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm shadow-sm transition whitespace-nowrap shrink-0">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function previewSettingsImage(input, imgId, containerId, labelId) {
        const container = document.getElementById(containerId);
        const img = document.getElementById(imgId);
        const label = document.getElementById(labelId);

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
                container.classList.remove('hidden');
                if (label) {
                    label.textContent = 'Preview baru: ' + input.files[0].name;
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection