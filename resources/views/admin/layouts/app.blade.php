<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel — Bali Bali Go Trip</title>
    @php $appSetting = \App\Models\Setting::first(); @endphp
    <link rel="icon" type="image/png" href="{{ !empty($appSetting->logo) ? asset('storage/' . $appSetting->logo) : 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=150&q=80' }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased">

    <div class="min-h-screen flex">
        <!-- Sidebar -->
        @include('admin.partials.sidebar')

        <!-- Konten Utama -->
        <div class="flex-1 flex flex-col min-w-0">
            @include('admin.partials.navbar')

            <main class="flex-1 p-6 sm:p-8 max-w-7xl w-full mx-auto">
                @yield('content')
            </main>

            @include('admin.partials.footer')
        </div>
    </div>

</body>
</html>