<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Bali Bali Go Trip</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-900 text-slate-800 antialiased min-h-screen flex items-center justify-center p-4 relative overflow-hidden">

    <!-- Background Dekoratif -->
    <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1920&q=80" 
         alt="Bali Background" 
         class="absolute inset-0 w-full h-full object-cover opacity-20">
    <div class="absolute inset-0 bg-gradient-to-br from-slate-950/90 via-slate-900/85 to-teal-950/80"></div>

    <!-- Card Login -->
    <div class="relative w-full max-w-md bg-white rounded-3xl shadow-2xl p-8 sm:p-10 border border-slate-200/20">
        <div class="text-center mb-8">
            <div class="w-12 h-12 rounded-2xl bg-teal-600 text-white flex items-center justify-center font-extrabold text-2xl mx-auto shadow-md shadow-teal-600/30 mb-4">
                B
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Login Admin</h1>
            <p class="text-xs text-slate-500 mt-1">Masuk untuk mengelola destinasi & paket tour BaliBaliGoTrip</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-600 text-xs font-medium text-center">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.authenticate') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@balibaligotrip.com"
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Password</label>
                <input type="password" name="password" required placeholder="••••••••"
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition">
            </div>

            <button type="submit" 
                    class="w-full py-3.5 px-6 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm tracking-wide shadow-md shadow-teal-600/20 transition">
                Masuk ke Dashboard
            </button>
        </form>

        <div class="mt-6 pt-6 border-t border-slate-100 text-center">
            <a href="{{ route('home') }}" class="text-xs font-semibold text-slate-500 hover:text-teal-600 transition">
                &larr; Kembali ke Halaman Utama
            </a>
        </div>
    </div>

</body>
</html>