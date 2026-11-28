<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Traveler Reviews — {{ $setting->site_name ?? 'Bali Bali Go Trip' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">
    <header class="bg-white/95 backdrop-blur-md border-b border-slate-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 h-20 flex items-center justify-between">
            <a href="{{ route('home') }}" class="font-extrabold text-lg text-slate-900">{{ $setting->site_name ?? 'Bali Bali Go Trip' }}</a>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-semibold border border-slate-300 hover:bg-slate-100">
                &larr; Back to Home
            </a>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 py-12">
        <div class="mb-10">
            <span class="text-xs font-bold uppercase tracking-widest text-teal-600">Guest Testimonials</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-1">All Traveler Reviews</h1>
        </div>

        @if($testimonials->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-14">
                @foreach($testimonials as $testimonial)
                    <div class="bg-white border border-slate-200/90 rounded-2xl p-6 shadow-sm">
                        <div class="flex items-center gap-1 text-amber-400 text-sm mb-3">
                            {{ str_repeat('★', $testimonial->rating ?? 5) }}
                        </div>
                        <p class="text-slate-700 text-sm leading-relaxed mb-5">"{{ $testimonial->review }}"</p>
                        <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                            <div class="w-9 h-9 rounded-full bg-teal-50 text-teal-700 font-bold flex items-center justify-center text-xs">
                                {{ strtoupper(substr($testimonial->name, 0, 1)) }}
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-slate-900">{{ $testimonial->name }}</h4>
                                <span class="text-xs text-slate-500">{{ $testimonial->country }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </main>

    <footer class="bg-slate-950 text-slate-400 py-8 border-t border-slate-800 text-center text-xs">
        &copy; {{ date('Y') }} {{ $setting->site_name ?? 'Bali Bali Go Trip' }}. All rights reserved.
    </footer>
</body>
</html>