<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Traveler Reviews — {{ $setting->site_name ?? 'Bali Bali Go Trip' }}</title>
    <link rel="icon" type="image/png" href="{{ !empty($setting->logo) ? asset('storage/' . $setting->logo) : 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=150&q=80' }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    @include('partials.navbar')

    <!-- HERO BANNER (BALI COASTAL CLIFF SUNSET) -->
    <section class="relative bg-slate-900 text-white py-16 sm:py-20 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1573790387438-4da905039392?auto=format&fit=crop&w=1920&q=80" 
             alt="Bali Traveler Reviews" 
             class="absolute inset-0 w-full h-full object-cover object-center opacity-50">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/50 to-slate-900/35"></div>

        <div class="relative max-w-4xl mx-auto px-4 text-center">
            <span class="inline-block px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-widest bg-teal-500/20 text-teal-300 border border-teal-400/30 mb-3">
                Real Reviews, Real Experiences
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight drop-shadow-sm">What Our Guests Say About Us</h1>
            <p class="text-slate-100 text-sm sm:text-base max-w-xl mx-auto mt-3">
                Discover genuine experiences and memorable stories shared by our guests after exploring Bali with us.
            </p>
        </div>
    </section>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-14">
        @if(session('success'))
            <div class="mb-8 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if($testimonials->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-14">
                @foreach($testimonials as $testimonial)
                    <div class="bg-white border border-slate-200/90 rounded-2xl p-6 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-1 text-amber-400 text-sm mb-3">
                                {{ str_repeat('★', max(1, min(5, (int) ($testimonial->rating ?? 5)))) }}
                            </div>
                            <p class="text-slate-700 text-sm leading-relaxed mb-5">"{{ $testimonial->review }}"</p>
                        </div>
                        <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                            <div class="w-9 h-9 rounded-full bg-teal-50 text-teal-700 font-bold flex items-center justify-center text-xs shrink-0">
                                {{ strtoupper(substr($testimonial->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <h4 class="font-bold text-sm text-slate-900 truncate">{{ $testimonial->name }}</h4>
                                <span class="text-xs text-slate-500 truncate block">{{ $testimonial->country }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white border border-dashed border-slate-300 rounded-2xl p-10 text-center text-sm text-slate-500 mb-14">
                No traveler reviews yet. Be the first to share your experience!
            </div>
        @endif

        <!-- Review Submission Form -->
        <div class="max-w-xl mx-auto bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm">
            <h2 class="text-lg font-extrabold text-slate-900 mb-1">Share Your Experience</h2>
            <p class="text-xs text-slate-500 mb-5">Traveled with us? Leave a review below.</p>

            @if ($errors->any())
                <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @auth
                <form action="{{ route('client.review.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <input type="text" name="name" value="{{ old('name', Auth::user()->role !== 'admin' ? Auth::user()->name : '') }}" required placeholder="Your Name"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none">
                        
                        <input type="text" name="country" value="{{ old('country', Auth::user()->role !== 'admin' ? Auth::user()->country : '') }}" required placeholder="Your Country"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none">
                    </div>

                    <select name="rating" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none">
                        <option value="5" @selected(old('rating', 5) == 5)>★★★★★ (5/5 Excellent)</option>
                        <option value="4" @selected(old('rating') == 4)>★★★★☆ (4/5 Great)</option>
                        <option value="3" @selected(old('rating') == 3)>★★★☆☆ (3/5 Good)</option>
                        <option value="2" @selected(old('rating') == 2)>★★☆☆☆ (2/5 Fair)</option>
                        <option value="1" @selected(old('rating') == 1)>★☆☆☆☆ (1/5 Poor)</option>
                    </select>

                    <textarea name="review" rows="3" required placeholder="Write your review about our service..."
                              class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none">{{ old('review') }}</textarea>

                    <button type="submit" class="w-full py-3 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm transition whitespace-nowrap">
                        Submit Review
                    </button>
                </form>
            @else
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 text-center space-y-3">
                    <p class="text-sm font-bold text-slate-800">Please Login or Sign Up to Leave a Review</p>
                    <p class="text-xs text-slate-500">Create a free traveler account once so your details auto-fill on every review and trip.</p>
                    <div class="flex items-center justify-center gap-3 pt-1">
                        <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl text-xs font-bold border border-slate-300 text-slate-700 hover:bg-slate-100 transition whitespace-nowrap shrink-0">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl text-xs font-bold bg-teal-600 text-white hover:bg-teal-700 transition whitespace-nowrap shrink-0">
                            Sign Up
                        </a>
                    </div>
                </div>
            @endauth
        </div>
    </main>

    <footer class="bg-slate-950 text-slate-400 py-8 border-t border-slate-800 text-center text-xs">
        &copy; {{ date('Y') }} {{ $setting->site_name ?? 'Bali Bali Go Trip' }}. All rights reserved.
    </footer>
</body>
</html>