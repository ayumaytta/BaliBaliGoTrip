<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Tour - {{ $package->title }} — {{ $setting->site_name ?? 'Bali Bali Go Trip' }}</title>
    <link rel="icon" type="image/png" href="{{ !empty($setting->logo) ? asset('storage/' . $setting->logo) : 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=150&q=80' }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    @include('partials.navbar')

    @php
        $adultPrice = (int) $package->price;
        $childPrice = !is_null($package->child_price) ? (int) $package->child_price : $adultPrice;
        $minPax     = max(1, (int) ($package->min_pax ?? 1));
    @endphp

    <main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div class="min-w-0">
                <span class="text-xs font-bold uppercase tracking-widest text-teal-600">Trip Reservation</span>
                <h1 class="text-3xl font-extrabold text-slate-900 mt-1">Tour Booking Form</h1>
            </div>
            <a href="{{ route('packages.detail', $package->slug) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold text-slate-700 bg-white border border-slate-300 shadow-xs hover:bg-slate-50 hover:text-teal-600 hover:border-teal-300 transition whitespace-nowrap shrink-0 self-start sm:self-auto">
                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                </svg>
                <span>Back to Package Details</span>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            
            <!-- FORM INPUT (2/3) -->
            <div class="lg:col-span-2 bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm">
                
                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                        <p class="font-bold mb-1">Please review the following fields:</p>
                        <ul class="list-disc list-inside space-y-1 text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="tourBookingForm" action="{{ route('booking.store', $package->slug) }}" method="POST" autocomplete="off" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Full Name -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                                Full Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name', Auth::check() && Auth::user()->role !== 'admin' ? Auth::user()->name : '') }}" required placeholder="e.g. Sarah Jenkins"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
                        </div>

                        <!-- WhatsApp Number -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                                Phone / WhatsApp Number <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="phone" value="{{ old('phone', Auth::check() && Auth::user()->role !== 'admin' ? Auth::user()->phone : '') }}" required placeholder="e.g. +61 412 345 678"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Email -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                                Email Address
                            </label>
                            <input type="email" name="email" value="{{ old('email', Auth::check() && Auth::user()->role !== 'admin' ? Auth::user()->email : '') }}" placeholder="name@email.com"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
                        </div>

                        <!-- Country -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                                Country of Origin
                            </label>
                            <input type="text" name="country" value="{{ old('country', Auth::check() && Auth::user()->role !== 'admin' ? Auth::user()->country : '') }}" placeholder="e.g. Australia"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
                        </div>
                    </div>

                    <!-- Tour Date -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                            Preferred Tour Date <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="tour_date" value="{{ old('tour_date') }}" min="{{ date('Y-m-d') }}" required
                               class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
                    </div>

                    <!-- Note Minimal Booking -->
                    <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-semibold flex items-center gap-2">
                        <span class="w-5 h-5 rounded-full bg-amber-500 text-white text-[11px] font-bold flex items-center justify-center shrink-0">!</span>
                        <span>Minimum booking for this package is <strong>{{ $minPax }} pax</strong> (total Adults + Children).</span>
                    </div>

                    <!-- Adult & Child Inputs -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                                Adults <span class="text-red-500">*</span>
                                <span class="text-[11px] font-normal normal-case text-slate-500">(IDR {{ number_format($adultPrice, 0, ',', '.') }}/person)</span>
                            </label>
                            <input type="number" id="adults" name="adults" value="{{ old('adults', $minPax) }}" min="1" required
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                                Children
                                <span class="text-[11px] font-normal normal-case text-slate-500">(IDR {{ number_format($childPrice, 0, ',', '.') }}/child)</span>
                            </label>
                            <input type="number" id="children" name="children" value="{{ old('children', 0) }}" min="0"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
                        </div>
                    </div>

                    <p id="minPaxWarning" class="hidden text-xs font-bold text-red-600">
                        Total participants (Adults + Children) must be at least {{ $minPax }} pax to book this tour.
                    </p>

                    <!-- Special Request -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                            Special Requests (Optional)
                        </label>
                        <textarea name="special_request" rows="4" placeholder="e.g. Hotel pickup location in Kuta/Seminyak, baby seat request, dietary notes, etc."
                                  class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">{{ old('special_request') }}</textarea>
                    </div>

                    <button type="submit" id="btnSubmitBooking"
                            class="w-full inline-flex items-center justify-center gap-2 py-4 px-6 rounded-xl bg-teal-600 hover:bg-teal-700 disabled:bg-slate-300 disabled:cursor-not-allowed text-white font-bold text-sm tracking-wide shadow-md shadow-teal-600/20 transition whitespace-nowrap">
                        <span>Confirm &amp; Book via WhatsApp</span>
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                        </svg>
                    </button>
                </form>
            </div>

            <!-- PACKAGE SUMMARY & PRICE CALCULATOR (1/3) -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm lg:sticky lg:top-28">
                <span class="text-xs font-bold uppercase tracking-wider text-teal-600">Package Summary</span>
                <h2 class="text-lg font-extrabold text-slate-900 mt-1 mb-4">{{ $package->title }}</h2>

                <div class="space-y-3 text-sm border-y border-slate-100 py-4 mb-4">
                    <div class="flex justify-between text-slate-600">
                        <span>Adult ({{ number_format($adultPrice, 0, ',', '.') }} &times; <span id="summary-adults">{{ $minPax }}</span>)</span>
                        <span class="font-semibold text-slate-900" id="summary-adult-subtotal">IDR {{ number_format($adultPrice * $minPax, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Child ({{ number_format($childPrice, 0, ',', '.') }} &times; <span id="summary-children">0</span>)</span>
                        <span class="font-semibold text-slate-900" id="summary-child-subtotal">IDR 0</span>
                    </div>
                    <div class="flex justify-between text-xs text-slate-500 pt-2 border-t border-slate-100">
                        <span>Total Participants</span>
                        <span class="font-bold text-slate-800"><span id="summary-total-pax">{{ $minPax }}</span> pax</span>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-sm font-bold text-slate-700">Estimated Total</span>
                    <span id="summary-total" class="text-xl font-extrabold text-teal-600">
                        IDR {{ number_format($adultPrice * $minPax, 0, ',', '.') }}
                    </span>
                </div>
            </div>

        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-slate-950 text-slate-400 py-8 border-t border-slate-800 text-center text-xs mt-12">
        &copy; {{ date('Y') }} {{ $setting->site_name ?? 'Bali Bali Go Trip' }}. All rights reserved.
    </footer>

    <script>
        const adultPrice = {{ $adultPrice }};
        const childPrice = {{ $childPrice }};
        const minPax     = {{ $minPax }};

        const adultsInput   = document.getElementById('adults');
        const childrenInput = document.getElementById('children');
        const submitBtn     = document.getElementById('btnSubmitBooking');
        const warningEl     = document.getElementById('minPaxWarning');

        function updateSummary() {
            const adults   = Math.max(0, parseInt(adultsInput.value) || 0);
            const children = Math.max(0, parseInt(childrenInput.value) || 0);
            const totalPax = adults + children;

            const adultSubtotal = adults * adultPrice;
            const childSubtotal = children * childPrice;
            const grandTotal    = adultSubtotal + childSubtotal;

            document.getElementById('summary-adults').textContent = adults;
            document.getElementById('summary-children').textContent = children;
            document.getElementById('summary-total-pax').textContent = totalPax;
            document.getElementById('summary-adult-subtotal').textContent = 'IDR ' + adultSubtotal.toLocaleString('id-ID');
            document.getElementById('summary-child-subtotal').textContent = 'IDR ' + childSubtotal.toLocaleString('id-ID');
            document.getElementById('summary-total').textContent = 'IDR ' + grandTotal.toLocaleString('id-ID');

            if (totalPax < minPax || adults < 1) {
                warningEl.classList.remove('hidden');
                submitBtn.disabled = true;
            } else {
                warningEl.classList.add('hidden');
                submitBtn.disabled = false;
            }
        }

        adultsInput.addEventListener('input', updateSummary);
        childrenInput.addEventListener('input', updateSummary);

        document.addEventListener('DOMContentLoaded', updateSummary);

        // Otomatis reset ke nilai awal saat kembali dari WhatsApp
        window.addEventListener('pageshow', function() {
            const form = document.getElementById('tourBookingForm');
            if (form) {
                form.reset();
                updateSummary();
            }
        });
    </script>

</body>
</html>