<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account — {{ $setting->site_name ?? 'Bali Bali Go Trip' }}</title>
    <link rel="icon" type="image/png" href="{{ !empty($setting->logo) ? asset('storage/' . $setting->logo) : 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=150&q=80' }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    @include('partials.navbar')

    <main class="flex-1 max-w-2xl w-full mx-auto px-4 sm:px-6 py-12">
        <div class="mb-7 flex items-center justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-teal-600">Traveler Account</span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">My Account Details</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">Keep your contact details up to date so future bookings auto-fill automatically.</p>
            </div>
            <a href="{{ route('home') }}" class="px-4 py-2 rounded-full text-xs font-semibold border border-slate-300 bg-white hover:bg-slate-100 transition">
                &larr; Home
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm">
            <form action="{{ route('tourist.profile.update') }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Full Name *</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Phone / WhatsApp Number *</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required placeholder="+61 412 345 678"
                               class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Country of Origin</label>
                        <input type="text" name="country" value="{{ old('country', $user->country) }}" placeholder="e.g. Australia"
                               class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Email Address *</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none">
                </div>

                <div class="pt-4 border-t border-slate-100">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Change Password (Optional)</p>
                    <p class="text-[11px] text-slate-400 mb-3">Leave blank if you do not want to change your password.</p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">New Password</label>
                            <input type="password" name="password" placeholder="Min. 6 characters"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Confirm New Password</label>
                            <input type="password" name="password_confirmation" placeholder="Repeat new password"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-teal-500 focus:outline-none">
                        </div>
                    </div>
                </div>

                <div class="pt-2 flex items-center justify-between gap-4">
                    <button type="submit" class="px-7 py-3.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm shadow-md transition">
                        Save Changes
                    </button>

                    <span class="text-[11px] text-slate-400">
                        Member since {{ $user->created_at ? $user->created_at->format('M Y') : '2026' }}
                    </span>
                </div>
            </form>
        </div>
    </main>

    <footer class="bg-slate-950 text-slate-400 py-8 border-t border-slate-800 text-center text-xs">
        &copy; {{ date('Y') }} {{ $setting->site_name ?? 'Bali Bali Go Trip' }}. All rights reserved.
    </footer>

</body>
</html>