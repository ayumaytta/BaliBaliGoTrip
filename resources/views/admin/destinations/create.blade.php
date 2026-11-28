@extends('admin.layouts.app')

@section('content')

<div class="max-w-2xl">
    <div class="mb-6">
        <a href="{{ route('destinations.index') }}" class="text-xs font-semibold text-slate-500 hover:text-teal-600 transition">
            &larr; Kembali ke Daftar Destinations
        </a>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-2">Tambah Destination</h1>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
            <ul class="list-disc list-inside space-y-1 text-xs">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
        <form action="{{ route('destinations.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Nama Destination <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Nusa Penida"
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Deskripsi
                </label>
                <textarea name="description" rows="6" placeholder="Tuliskan deskripsi singkat mengenai daya tarik destinasi ini..."
                          class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">{{ old('description') }}</textarea>
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit" 
                        class="px-6 py-3 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm shadow-sm transition">
                    Simpan Destination
                </button>
                <a href="{{ route('destinations.index') }}" 
                   class="px-5 py-3 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 font-semibold text-sm transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection