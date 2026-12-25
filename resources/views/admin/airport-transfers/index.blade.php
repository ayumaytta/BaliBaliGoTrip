@extends('admin.layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Airport Transfers</h1>
    <p class="text-sm text-slate-500 mt-1">Atur rute area asal, area tujuan, kapasitas penumpang, dan tarif layanan transfer.</p>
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
        <h2 class="text-base font-bold text-slate-900 mb-4">Tambah Rute Transfer</h2>
        <form action="{{ route('airport-transfers.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Area Asal <span class="text-red-500">*</span></label>
                <input type="text" name="origin_area" value="{{ old('origin_area', 'Ngurah Rai Airport (DPS)') }}" required placeholder="Ngurah Rai Airport / Kuta"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Area Tujuan <span class="text-red-500">*</span></label>
                <input type="text" name="area" value="{{ old('area') }}" required placeholder="Seminyak / Canggu / Ubud"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Kapasitas (Pax) <span class="text-red-500">*</span></label>
                    <input type="number" name="max_passengers" value="{{ old('max_passengers', 4) }}" min="1" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Harga (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="price" value="{{ old('price') }}" min="0" required placeholder="250000"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
                </div>
            </div>
            <button type="submit" class="w-full py-3 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm shadow-sm transition whitespace-nowrap">
                Simpan Rute
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-6">Area Asal</th>
                        <th class="py-3.5 px-6">Area Tujuan</th>
                        <th class="py-3.5 px-6">Kapasitas</th>
                        <th class="py-3.5 px-6">Harga</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($transfers as $t)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-6 font-semibold text-slate-900">{{ $t->origin_area }}</td>
                            <td class="py-4 px-6 font-semibold text-slate-700">{{ $t->area }}</td>
                            <td class="py-4 px-6 text-slate-500 whitespace-nowrap">{{ $t->max_passengers }} Pax</td>
                            <td class="py-4 px-6 font-bold text-teal-600 whitespace-nowrap">Rp {{ number_format((int) $t->price, 0, ',', '.') }}</td>
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                <form action="{{ route('airport-transfers.destroy', $t->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('Hapus rute ini?')"
                                            class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-red-50 text-red-600 hover:bg-red-100 border border-red-200 transition whitespace-nowrap shrink-0">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 px-6 text-center text-slate-400">Belum ada rute Airport Transfer.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection