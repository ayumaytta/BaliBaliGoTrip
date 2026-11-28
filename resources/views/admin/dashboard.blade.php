@extends('admin.layouts.app')

@section('content')

<div class="mb-8">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Dashboard</h1>
    <p class="text-sm text-slate-500 mt-1">Ringkasan statistik dan aktivitas pemesanan terbaru.</p>
</div>

<!-- KARTU STATISTIK -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Destinations -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex items-center justify-between">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block">Destinations</span>
            <span class="text-3xl font-extrabold text-slate-900 mt-1 block">{{ $totalDestinations }}</span>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center text-xl">
            <i class="bi bi-geo-alt-fill"></i>
        </div>
    </div>

    <!-- Tour Packages -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex items-center justify-between">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block">Tour Packages</span>
            <span class="text-3xl font-extrabold text-slate-900 mt-1 block">{{ $totalPackages }}</span>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center text-xl">
            <i class="bi bi-briefcase-fill"></i>
        </div>
    </div>

    <!-- Bookings -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex items-center justify-between">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block">Bookings</span>
            <span class="text-3xl font-extrabold text-slate-900 mt-1 block">{{ $totalBookings }}</span>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
            <i class="bi bi-calendar-check-fill"></i>
        </div>
    </div>

    <!-- Testimonials -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex items-center justify-between">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block">Testimonials</span>
            <span class="text-3xl font-extrabold text-slate-900 mt-1 block">{{ $totalTestimonials }}</span>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
            <i class="bi bi-star-fill"></i>
        </div>
    </div>
</div>

<!-- TABEL BOOKING TERBARU -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <h2 class="text-base font-bold text-slate-900">Booking Terbaru</h2>
        <span class="text-xs font-medium text-slate-400">5 transaksi terakhir</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <th class="py-3.5 px-6">Nama Pemesan</th>
                    <th class="py-3.5 px-6">Paket Tour</th>
                    <th class="py-3.5 px-6">Tanggal Booking</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($latestBookings as $booking)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-6 font-semibold text-slate-900">{{ $booking->name }}</td>
                        <td class="py-4 px-6 text-slate-600">{{ $booking->tourPackage->title ?? '-' }}</td>
                        <td class="py-4 px-6 text-slate-500">{{ $booking->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-10 px-6 text-center text-slate-400 text-sm">
                            Belum ada data booking masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection