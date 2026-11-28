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

    <main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-teal-600">Trip Reservation</span>
                <h1 class="text-3xl font-extrabold text-slate-900 mt-1">Tour Booking Form</h1>
            </div>
            <a href="{{ route('packages.detail', $package->slug) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-semibold text-slate-700 border border-slate-300 hover:bg-slate-100 transition self-start">
                &larr; Back to Package Details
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
                            <input type="text" name="name" value="{{ Auth::check() && Auth::user()->role !== 'admin' ? Auth::user()->name : '' }}" required placeholder="e.g. Sarah Jenkins"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
                        </div>

                        <!-- WhatsApp Number -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                                Phone / WhatsApp Number <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="phone" value="{{ Auth::check() && Auth::user()->role !== 'admin' ? Auth::user()->phone : '' }}" required placeholder="e.g. +61 412 345 678"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Email -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                                Email Address
                            </label>
                            <input type="email" name="email" value="{{ Auth::check() && Auth::user()->role !== 'admin' ? Auth::user()->email : '' }}" placeholder="name@email.com"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
                        </div>

                        <!-- Country -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                                Country of Origin
                            </label>
                            <input type="text" name="country" value="{{ Auth::check() && Auth::user()->role !== 'admin' ? Auth::user()->country : '' }}" placeholder="e.g. Australia"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Tour Date -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                                Preferred Tour Date <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="tour_date" min="{{ date('Y-m-d') }}" required
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
                        </div>

                        <!-- Participants -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                                Number of Participants <span class="text-red-500">*</span>
                            </label>
                            <input type="number" id="participants" name="participants" value="1" min="1" required
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
                        </div>
                    </div>

                    <!-- Special Request -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                            Special Requests (Optional)
                        </label>
                        <textarea name="special_request" rows="4" placeholder="e.g. Hotel pickup location in Kuta/Seminyak, baby seat request, dietary notes, etc."
                                  class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition"></textarea>
                    </div>

                    <button type="submit" 
                            class="w-full py-4 px-6 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm tracking-wide shadow-md shadow-teal-600/20 transition">
                        Confirm & Book via WhatsApp &rarr;
                    </button>
                </form>
            </div>

            <!-- PACKAGE SUMMARY & PRICE CALCULATOR (1/3) -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm lg:sticky lg:top-28">
                <span class="text-xs font-bold uppercase tracking-wider text-teal-600">Package Summary</span>
                <h2 class="text-lg font-extrabold text-slate-900 mt-1 mb-4">{{ $package->title }}</h2>

                <div class="space-y-3 text-sm border-y border-slate-100 py-4 mb-4">
                    <div class="flex justify-between text-slate-600">
                        <span>Price per person</span>
                        <span class="font-semibold text-slate-900">IDR {{ number_format($package->price, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Participants</span>
                        <span class="font-semibold text-slate-900"><span id="summary-qty">1</span> person(s)</span>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-sm font-bold text-slate-700">Estimated Total</span>
                    <span id="summary-total" class="text-xl font-extrabold text-teal-600">
                        IDR {{ number_format($package->price, 0, ',', '.') }}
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
        const pricePerPerson = {{ (int) $package->price }};
        const qtyInput = document.getElementById('participants');
        const summaryQty = document.getElementById('summary-qty');
        const summaryTotal = document.getElementById('summary-total');

        function updateSummary() {
            const qty = Math.max(1, parseInt(qtyInput.value) || 1);
            const total = pricePerPerson * qty;
            summaryQty.textContent = qty;
            summaryTotal.textContent = 'IDR ' + total.toLocaleString('id-ID');
        }

        qtyInput.addEventListener('input', updateSummary);

        // Otomatis reset ke nilai awal (profil user login) saat kembali dari WhatsApp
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