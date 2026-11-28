@extends('admin.layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Gallery</h1>
    <p class="text-sm text-slate-500 mt-1">Unggah dan kelola dokumentasi foto perjalanan wisatawan.</p>
</div>

@if(session('success'))
    <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium flex items-center gap-2">
        <i class="bi bi-check-circle-fill"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
    <!-- Form Tambah Foto -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
        <h2 class="text-base font-bold text-slate-900 mb-4">Tambah Foto Baru</h2>
        <form action="{{ route('galleries.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Judul Foto *</label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Sunset di Tanah Lot"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Pilih Gambar *</label>
                <input type="file" name="image" required accept="image/*"
                       class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-teal-50 file:text-teal-700 file:font-semibold">
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm shadow-sm transition">
                Upload Foto
            </button>
        </form>
    </div>

    <!-- Daftar Foto Galeri -->
    <div class="lg:col-span-2">
        @if($galleries->count() > 0)
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                @foreach($galleries as $gallery)
                    <div class="group relative bg-white rounded-2xl overflow-hidden border border-slate-200/80 shadow-sm">
                        <div class="aspect-[4/3] bg-slate-100 overflow-hidden">
                            <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        </div>
                        <div class="p-3 flex items-center justify-between gap-2">
                            <span class="text-xs font-bold text-slate-800 truncate">{{ $gallery->title }}</span>
                            <form action="{{ route('galleries.destroy', $gallery->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Hapus foto ini?')" class="p-1.5 rounded-lg text-xs bg-red-50 text-red-600 hover:bg-red-100 transition">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white border border-dashed border-slate-300 rounded-2xl p-10 text-center text-slate-400 text-sm">
                Belum ada foto di galeri. Silakan unggah melalui form di samping.
            </div>
        @endif
    </div>
</div>
@endsection