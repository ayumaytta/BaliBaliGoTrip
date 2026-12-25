@extends('admin.layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Traveler Gallery</h1>
    <p class="text-sm text-slate-500 mt-1">Unggah dokumentasi foto bersama tamu beserta judul dan deskripsi singkat.</p>
</div>

@if(session('success'))
    <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium flex items-center gap-2">
        <i class="bi bi-check-circle-fill shrink-0"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if($errors->any())
    <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
        <p class="font-bold text-xs mb-1">Terjadi kesalahan saat menyimpan:</p>
        <ul class="list-disc list-inside space-y-1 text-xs">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
        <h2 class="text-base font-bold text-slate-900 mb-4">Tambah Foto Bersama Tamu</h2>
        <form action="{{ route('galleries.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Judul Foto <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Trip Keluarga Mr. Smith di Ubud"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Deskripsi Singkat</label>
                <textarea name="description" rows="3" placeholder="Catatan singkat mengenai momen foto ini..."
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Upload Foto <span class="text-red-500">*</span></label>
                <input type="file" name="image" required accept="image/jpeg,image/png,image/webp"
                       onchange="previewGalleryImage(this)"
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-teal-50 file:text-teal-700 file:font-semibold">
                <p class="text-[11px] text-slate-400 mt-1">Format: JPG, PNG, WEBP (Maks. 5MB)</p>

                <div id="galleryPreviewBox" class="hidden mt-3 rounded-xl overflow-hidden border border-slate-200 h-40 bg-slate-100">
                    <img id="galleryPreviewImg" src="" alt="Preview Foto Galeri" class="w-full h-full object-cover">
                </div>
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm shadow-sm transition whitespace-nowrap">
                Simpan Foto
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-5">
        @forelse($galleries as $gallery)
            @php
                $thumbSrc = $gallery->image
                    ? (\Illuminate\Support\Str::startsWith($gallery->image, ['http://', 'https://']) ? $gallery->image : asset('storage/' . $gallery->image))
                    : 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=600&q=80';
            @endphp
            <div class="bg-white rounded-2xl overflow-hidden border border-slate-200/80 shadow-sm flex flex-col">
                <img src="{{ $thumbSrc }}" alt="{{ $gallery->title }}" class="h-48 w-full object-cover bg-slate-100 shrink-0">
                <div class="p-4 flex-1 flex flex-col justify-between">
                    <div class="min-w-0">
                        <h3 class="font-bold text-slate-900 truncate">{{ $gallery->title }}</h3>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $gallery->description ?? '-' }}</p>
                    </div>
                    <div class="pt-3 mt-3 border-t border-slate-100 flex justify-end">
                        <form action="{{ route('galleries.destroy', $gallery->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    onclick="return confirm('Hapus foto ini?')"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-red-50 text-red-600 hover:bg-red-100 border border-red-200 transition whitespace-nowrap shrink-0">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white border border-dashed border-slate-300 rounded-2xl p-10 text-center text-slate-400 text-sm">
                Belum ada foto di galeri.
            </div>
        @endforelse
    </div>
</div>

<script>
    function previewGalleryImage(input) {
        const box = document.getElementById('galleryPreviewBox');
        const img = document.getElementById('galleryPreviewImg');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
                box.classList.remove('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection