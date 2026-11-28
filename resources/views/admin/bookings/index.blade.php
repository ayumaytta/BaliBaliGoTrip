@extends('admin.layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Data Bookings</h1>
    <p class="text-sm text-slate-500 mt-1">Pantau dan ubah status pemesanan tour, airport transfer, maupun destinasi custom dari pelanggan.</p>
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
                    <th class="py-3.5 px-6">Nomor WhatsApp</th>
                    <th class="py-3.5 px-6">Layanan / Paket</th>
                    <th class="py-3.5 px-6">Jadwal & Peserta</th>
                    <th class="py-3.5 px-6">Total Harga</th>
                    <th class="py-3.5 px-6">Status</th>
                    <th class="py-3.5 px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($bookings as $booking)
                    @php
                        $cleanPhone = preg_replace('/[^0-9]/', '', $booking->phone ?? '');
                        if (str_starts_with($cleanPhone, '0')) {
                            $cleanPhone = '62' . substr($cleanPhone, 1);
                        }

                        $formattedDate  = \Carbon\Carbon::parse($booking->tour_date)->format('d M Y');
                        $formattedPrice = 'IDR ' . number_format($booking->total_price, 0, ',', '.');

                        // Template pesan WhatsApp otomatis sesuai jenis booking
                        if ($booking->tourPackage) {
                            $waText = "Hello *{$booking->name}*! Thank you for booking a tour package with *Bali Bali Go Trip*.\n\n"
                                    . "• *Booking ID:* #{$booking->id}\n"
                                    . "• *Tour Package:* {$booking->tourPackage->title}\n"
                                    . "• *Tour Date:* {$formattedDate}\n"
                                    . "• *Participants:* {$booking->participants} person(s)\n"
                                    . "• *Total Price:* {$formattedPrice}\n\n"
                                    . "Please let us know your hotel/pickup address in Bali so we can arrange your schedule. Thank you!";
                        } elseif ($booking->airportTransfer) {
                            $waText = "Hello *{$booking->name}*! Thank you for booking an Airport Transfer with *Bali Bali Go Trip*.\n\n"
                                    . "• *Booking ID:* #{$booking->id}\n"
                                    . "• *Route:* {$booking->airportTransfer->origin_area} → {$booking->airportTransfer->area}\n"
                                    . "• *Pickup Date:* {$formattedDate}\n"
                                    . "• *Passengers:* {$booking->participants} person(s)\n"
                                    . "• *Fixed Rate (1x Trip):* {$formattedPrice}\n\n"
                                    . "Please share your flight number and arrival/pickup time so our driver can be ready on time. Thank you!";
                        } elseif ($booking->destination) {
                            $waText = "Hello *{$booking->name}*! Thank you for your custom trip inquiry with *Bali Bali Go Trip*.\n\n"
                                    . "• *Booking ID:* #{$booking->id}\n"
                                    . "• *Destination:* {$booking->destination->name}\n"
                                    . "• *Preferred Date:* {$formattedDate}\n\n"
                                    . "How many guests will be joining and which hotel/area will we pick you up from? We would be happy to share the best price for your trip!";
                        } else {
                            $waText = "Hello *{$booking->name}*, we received your booking #{$booking->id} on *Bali Bali Go Trip* for {$formattedDate}. How can we assist you further?";
                        }
                    @endphp
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-6">
                            <span class="font-bold text-slate-900 block">{{ $booking->name }}</span>
                            @if($booking->country)
                                <span class="text-xs text-slate-400 block">{{ $booking->country }}</span>
                            @endif
                        </td>
                        <td class="py-4 px-6">
                            <span class="text-xs font-bold text-slate-800 block">{{ $booking->phone }}</span>
                            @if(!empty($cleanPhone))
                                <a href="https://wa.me/{{ $cleanPhone }}?text={{ urlencode($waText) }}"
                                   target="_blank"
                                   class="inline-flex items-center gap-1 mt-1 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 transition">
                                    <i class="bi bi-whatsapp"></i> Chat WA
                                </a>
                            @endif
                        </td>
                        <td class="py-4 px-6 font-medium text-slate-700">
                            @if($booking->tourPackage)
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-teal-50 text-teal-700 mr-1">TOUR</span>
                                {{ $booking->tourPackage->title }}
                            @elseif($booking->airportTransfer)
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-50 text-indigo-700 mr-1">TRANSFER</span>
                                {{ $booking->airportTransfer->origin_area }} &rarr; {{ $booking->airportTransfer->area }}
                            @elseif($booking->destination)
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-700 mr-1">DESTINATION</span>
                                {{ $booking->destination->name }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="py-4 px-6 text-xs text-slate-600">
                            <span class="font-semibold block">{{ $formattedDate }}</span>
                            <span>
                                @if($booking->destination)
                                    Discuss via WA
                                @elseif($booking->airportTransfer)
                                    {{ $booking->participants }} pax (1x Trip)
                                @else
                                    {{ $booking->participants }} orang
                                @endif
                            </span>
                        </td>
                        <td class="py-4 px-6 font-bold text-teal-600">
                            {{ $booking->total_price > 0 ? 'Rp ' . number_format($booking->total_price, 0, ',', '.') : 'Discuss on WA' }}
                        </td>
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
                        <td colspan="7" class="py-10 px-6 text-center text-slate-400">Belum ada booking masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection