<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking - {{ $package->title }} — Bali Bali Go Trip</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    <!-- NAVBAR -->
    <header class="bg-white border-b border-slate-200/70">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <span class="w-10 h-10 rounded-xl bg-teal-600 text-white flex items-center justify-center font-extrabold text-xl shadow-sm">B</span>
                    <div>
                        <span class="font-extrabold text-lg tracking-tight text-slate-900 block leading-none">Bali Bali Go Trip</span>
                        <span class="text-[11px] font-medium text-teal-600 tracking-wider uppercase">Tour & Travel</span>
                    </div>
                </a>

                <a href="{{ route('packages.detail', $package->slug) }}" class="px-4 py-2 rounded-full text-xs font-semibold text-slate-700 border border-slate-300 hover:bg-slate-100 transition">
                    &larr; Kembali ke Detail Paket
                </a>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="mb-8">
            <span class="text-xs font-bold uppercase tracking-widest text-teal-600">Reservasi Perjalanan</span>
            <h1 class="text-3xl font-extrabold text-slate-900 mt-1">Form Booking Tour</h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            
            <!-- FORM INPUT (2/3) -->
            <div class="lg:col-span-2 bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm">
                
                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                        <p class="font-bold mb-1">Mohon periksa kembali isian berikut:</p>
                        <ul class="list-disc list-inside space-y-1 text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('booking.store', $package->slug) }}" method="POST" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Nama -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Budi Santoso"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
                        </div>

                        <!-- No HP -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                                No. HP / WhatsApp <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="Contoh: 081234567890"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Email -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                                Alamat Email
                            </label>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
                        </div>

                        <!-- Negara -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                                Asal Negara
                            </label>
                            <input type="text" name="country" value="{{ old('country', 'Indonesia') }}" placeholder="Indonesia"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Tanggal Tour -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                                Tanggal Tour <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="tour_date" value="{{ old('tour_date') }}" required
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
                        </div>

                        <!-- Jumlah Peserta -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                                Jumlah Peserta (Orang) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" id="participants" name="participants" value="{{ old('participants', 1) }}" min="1" required
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
                        </div>
                    </div>

                    <!-- Permintaan Khusus -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                            Permintaan Khusus (Opsional)
                        </label>
                        <textarea name="special_request" rows="4" placeholder="Contoh: Lokasi penjemputan hotel di Kuta, kebutuhan kursi anak, alergi makanan, dll."
                                  class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">{{ old('special_request') }}</textarea>
                    </div>

                    <button type="submit" 
                            class="w-full py-4 px-6 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm tracking-wide shadow-md shadow-teal-600/20 transition">
                        Konfirmasi & Booking Sekarang
                    </button>
                </form>
            </div>

            <!-- RINGKASAN PAKET & KALKULATOR HARGA (1/3) -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm lg:sticky lg:top-8">
                <span class="text-xs font-bold uppercase tracking-wider text-teal-600">Ringkasan Paket</span>
                <h2 class="text-lg font-extrabold text-slate-900 mt-1 mb-4">{{ $package->title }}</h2>

                <div class="space-y-3 text-sm border-y border-slate-100 py-4 mb-4">
                    <div class="flex justify-between text-slate-600">
                        <span>Harga per orang</span>
                        <span class="font-semibold text-slate-900">Rp {{ number_format($package->price, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Jumlah peserta</span>
                        <span class="font-semibold text-slate-900"><span id="summary-qty">1</span> orang</span>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-sm font-bold text-slate-700">Estimasi Total</span>
                    <span id="summary-total" class="text-xl font-extrabold text-teal-600">
                        Rp {{ number_format($package->price, 0, ',', '.') }}
                    </span>
                </div>
            </div>

        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-slate-950 text-slate-400 py-8 border-t border-slate-800 text-center text-xs mt-12">
        &copy; {{ date('Y') }} Bali Bali Go Trip. All rights reserved.
    </footer>

    <!-- Script Hitung Otomatis Total Harga -->
    <script>
        const pricePerPerson = {{ (int) $package->price }};
        const qtyInput = document.getElementById('participants');
        const summaryQty = document.getElementById('summary-qty');
        const summaryTotal = document.getElementById('summary-total');

        qtyInput.addEventListener('input', function() {
            const qty = Math.max(1, parseInt(this.value) || 1);
            const total = pricePerPerson * qty;
            summaryQty.textContent = qty;
            summaryTotal.textContent = 'Rp ' + total.toLocaleString('id-ID');
        });
    </script>

</body>
</html>