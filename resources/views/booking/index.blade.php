@extends('admin.layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Data Bookings</h1>
    <p class="text-sm text-slate-500 mt-1">Pantau dan ubah status pemesanan tour dari pelanggan.</p>
</div>

@if(session('success'))
    <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium flex items-center gap-2">
        <i class="bi bi-check-circle-fill"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <th class="py-3.5 px-6">Pemesan</th>
                    <th class="py-3.5 px-6">Paket Tour</th>
                    <th class="py-3.5 px-6">Jadwal &amp; Peserta</th>
                    <th class="py-3.5 px-6">Total Harga</th>
                    <th class="py-3.5 px-6">Status</th>
                    <th class="py-3.5 px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($bookings as $booking)
                    @php
                        $pkg = $booking->tourPackage;
                        $minPax = max(1, (int) ($pkg->min_pax ?? 1));
                        $isUnderMinPax = $pkg && (bool) ($pkg->allow_under_min_pax ?? false) && ((int) $booking->participants < $minPax);
                        $surchargePct = (int) ($pkg->under_min_pax_surcharge_percent ?? 0);
                    @endphp
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-6">
                            <span class="font-bold text-slate-900 block">{{ $booking->name }}</span>
                            <span class="text-xs text-slate-500 block">{{ $booking->phone }} {{ $booking->country ? '• '.$booking->country : '' }}</span>
                        </td>
                        <td class="py-4 px-6 font-medium text-slate-700">
                            <span class="block">{{ $pkg->title ?? '-' }}</span>
                            @if($isUnderMinPax)
                                <span class="inline-flex items-center mt-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                    Under Min. Pax (+{{ $surchargePct }}%)
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-xs text-slate-600">
                            <span class="font-semibold block">{{ \Carbon\Carbon::parse($booking->tour_date)->format('d M Y') }}</span>
                            <span>{{ $booking->participants }} orang</span>
                        </td>
                        <td class="py-4 px-6 font-bold text-teal-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        <td class="py-4 px-6">
                            <form action="{{ route('admin.bookings.status', $booking->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()"
                                        class="text-xs font-bold rounded-lg px-2.5 py-1.5 border focus:outline-none cursor-pointer
                                        {{ $booking->status == 'Confirmed' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : '' }}
                                        {{ $booking->status == 'Pending' ? 'bg-amber-50 text-amber-700 border-amber-200' : '' }}
                                        {{ $booking->status == 'Completed' ? 'bg-sky-50 text-sky-700 border-sky-200' : '' }}
                                        {{ $booking->status == 'Cancelled' ? 'bg-red-50 text-red-700 border-red-200' : '' }}">
                                    @foreach(['Pending', 'Confirmed', 'Completed', 'Cancelled'] as $st)
                                        <option value="{{ $st }}" {{ $booking->status == $st ? 'selected' : '' }}>{{ $st }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <form action="{{ route('admin.bookings.destroy', $booking->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Hapus data booking ini?')" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-red-50 text-red-600 hover:bg-red-100 border border-red-200 transition">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-10 px-6 text-center text-slate-400">Belum ada booking masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection