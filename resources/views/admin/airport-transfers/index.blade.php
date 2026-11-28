@extends('admin.layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Airport Transfers</h1>
    <p class="text-sm text-slate-500 mt-1">Atur rute area asal, area tujuan, kapasitas penumpang, dan tarif layanan transfer.</p>
</div>

@if(session('success'))
    <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium">
        ✓ {{ session('success') }}
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
        <h2 class="text-base font-bold text-slate-900 mb-4">Tambah Rute Transfer</h2>
        <form action="{{ route('airport-transfers.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Area Asal *</label>
                <input type="text" name="origin_area" value="Ngurah Rai Airport (DPS)" required placeholder="Ngurah Rai Airport / Kuta"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Area Tujuan *</label>
                <input type="text" name="area" required placeholder="Seminyak / Canggu / Ubud"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Kapasitas (Pax) *</label>
                    <input type="number" name="max_passengers" value="4" min="1" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Harga (Rp) *</label>
                    <input type="number" name="price" required placeholder="250000"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>
            <button type="submit" class="w-full py-3 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm">Simpan Rute</button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase text-slate-500">
                    <th class="py-3.5 px-6">Area Asal</th>
                    <th class="py-3.5 px-6">Area Tujuan</th>
                    <th class="py-3.5 px-6">Kapasitas</th>
                    <th class="py-3.5 px-6">Harga</th>
                    <th class="py-3.5 px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($transfers as $t)
                    <tr>
                        <td class="py-4 px-6 font-semibold text-slate-900">{{ $t->origin_area }}</td>
                        <td class="py-4 px-6 font-semibold text-slate-700">{{ $t->area }}</td>
                        <td class="py-4 px-6 text-slate-500">{{ $t->max_passengers }} Pax</td>
                        <td class="py-4 px-6 font-bold text-teal-600">Rp {{ number_format($t->price, 0, ',', '.') }}</td>
                        <td class="py-4 px-6 text-right">
                            <form action="{{ route('airport-transfers.destroy', $t->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('Hapus rute ini?')" class="px-3 py-1 rounded-lg text-xs font-semibold bg-red-50 text-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-slate-400">Belum ada rute Airport Transfer.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection