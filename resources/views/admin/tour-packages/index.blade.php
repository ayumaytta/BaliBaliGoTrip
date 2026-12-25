@extends('admin.layouts.app')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div class="min-w-0">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Tour Packages</h1>
        <p class="text-sm text-slate-500 mt-1">Kelola paket wisata yang ditawarkan kepada pengunjung.</p>
    </div>

    <a href="{{ route('tour-packages.create') }}" 
       class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm shadow-sm transition whitespace-nowrap shrink-0 self-start sm:self-auto">
        <i class="bi bi-plus-lg"></i>
        <span>Tambah Paket Tour</span>
    </a>
</div>

@if(session('success'))
    <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium flex items-center gap-2">
        <i class="bi bi-check-circle-fill shrink-0"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200/70 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <th class="py-3.5 px-6">Paket Tour</th>
                    <th class="py-3.5 px-6">Destinasi</th>
                    <th class="py-3.5 px-6">Durasi &amp; Kategori</th>
                    <th class="py-3.5 px-6">Harga</th>
                    <th class="py-3.5 px-6">Status</th>
                    <th class="py-3.5 px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($packages as $package)
                    @php
                        $thumbSrc = $package->image
                            ? (\Illuminate\Support\Str::startsWith($package->image, ['http://', 'https://']) ? $package->image : asset('storage/' . $package->image))
                            : 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=300&q=80';

                        $stopsNames = is_array($package->destination_stops)
                            ? collect($package->destination_stops)->pluck('name')->filter()->implode(', ')
                            : '';
                        $destLabel = $package->custom_destinations
                            ?: ($stopsNames ?: ($package->destination->name ?? '-'));
                    @endphp
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3 min-w-0">
                                <img src="{{ $thumbSrc }}" alt="{{ $package->title }}" class="w-12 h-12 rounded-xl object-cover bg-slate-100 shrink-0">
                                <div class="min-w-0">
                                    <span class="font-bold text-slate-900 block truncate">{{ $package->title }}</span>
                                    @if($package->badge)
                                        <span class="inline-block mt-0.5 text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-teal-50 text-teal-700 whitespace-nowrap">{{ $package->badge }}</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-slate-600 font-medium max-w-xs">
                            <span class="line-clamp-2">{{ $destLabel }}</span>
                        </td>
                        <td class="py-4 px-6 text-slate-500 text-xs whitespace-nowrap">
                            <span class="block font-semibold text-slate-700">{{ $package->duration }}</span>
                            <span>{{ $package->category }}</span>
                        </td>
                        <td class="py-4 px-6 font-bold text-teal-600 whitespace-nowrap">
                            Rp {{ number_format((int) $package->price, 0, ',', '.') }}
                        </td>
                        <td class="py-4 px-6 whitespace-nowrap">
                            @if($package->is_active ?? true)
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                            @else
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">Nonaktif</span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2 shrink-0">
                                <a href="{{ route('tour-packages.edit', $package->id) }}"
                                   class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200 transition whitespace-nowrap">
                                    Edit
                                </a>
                                <form action="{{ route('tour-packages.destroy', $package->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('Hapus paket tour ini?')"
                                            class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-red-50 text-red-600 hover:bg-red-100 border border-red-200 transition whitespace-nowrap">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-10 px-6 text-center text-slate-400">Belum ada paket tour.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection