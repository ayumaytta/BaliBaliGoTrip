@extends('admin.layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Traveler Gallery</h1>
    <p class="text-sm text-slate-500 mt-1">Unggah dokumentasi foto bersama tamu beserta judul dan deskripsi singkat.</p>
</div>

@if(session('success'))
    <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium">
        ✓ {{ session('success') }}
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
        <h2 class="text-base font-bold text-slate-900 mb-4">Tambah Foto Bersama Tamu</h2>
        <form action="{{ route('galleries.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Judul Foto *</label>
                <input type="text" name="title" required placeholder="Contoh: Trip Keluarga Mr. Smith di Ubud"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Deskripsi Singkat</label>
                <textarea name="description" rows="3" placeholder="Catatan singkat mengenai momen foto ini..."
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Upload Foto *</label>
                <input type="file" name="image" required accept="image/*" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm">
                Simpan Foto
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-5">
        @forelse($galleries as $gallery)
            <div class="bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm flex flex-col">
                <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="h-48 w-full object-cover">
                <div class="p-4 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-slate-900">{{ $gallery->title }}</h3>
                        <p class="text-xs text-slate-500 mt-1">{{ $gallery->description ?? '-' }}</p>
                    </div>
                    <div class="pt-3 mt-3 border-t border-slate-100 flex justify-end">
                        <form action="{{ route('galleries.destroy', $gallery->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus foto ini?')" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-red-50 text-red-600 hover:bg-red-100">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-2 bg-white border border-dashed border-slate-300 rounded-2xl p-10 text-center text-slate-400 text-sm">
                Belum ada foto di galeri.
            </div>
        @endforelse
    </div>
</div>
@endsection