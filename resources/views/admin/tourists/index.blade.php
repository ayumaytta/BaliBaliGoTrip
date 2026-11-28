@extends('admin.layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Registered Tourists</h1>
            <p class="text-sm text-slate-500 mt-1">Riwayat daftar akun tourist yang sudah melakukan Sign Up di website.</p>
        </div>
        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-teal-50 border border-teal-200 text-teal-700 text-xs font-bold self-start">
            <i class="bi bi-people-fill"></i> Total: {{ $tourists->count() }} Tourist
        </span>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium flex items-center gap-2">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-4 px-5">#</th>
                        <th class="py-4 px-5">Nama Tourist</th>
                        <th class="py-4 px-5">Email</th>
                        <th class="py-4 px-5">WhatsApp</th>
                        <th class="py-4 px-5">Negara</th>
                        <th class="py-4 px-5">Tanggal Sign Up</th>
                        <th class="py-4 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($tourists as $index => $tourist)
                        @php
                            $waClean = preg_replace('/[^0-9]/', '', $tourist->phone ?? '');
                            if (str_starts_with($waClean, '0')) {
                                $waClean = '62' . substr($waClean, 1);
                            }
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-5 text-xs font-bold text-slate-400">{{ $index + 1 }}</td>
                            <td class="py-4 px-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-teal-100 text-teal-700 font-extrabold text-xs flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($tourist->name, 0, 1)) }}
                                    </div>
                                    <span class="font-bold text-slate-900">{{ $tourist->name }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-5 text-slate-600">{{ $tourist->email }}</td>
                            <td class="py-4 px-5">
                                @if(!empty($tourist->phone))
                                    <a href="https://wa.me/{{ $waClean }}" target="_blank" class="inline-flex items-center gap-1.5 text-emerald-600 hover:underline font-semibold text-xs">
                                        <i class="bi bi-whatsapp"></i> {{ $tourist->phone }}
                                    </a>
                                @else
                                    <span class="text-slate-400 text-xs">-</span>
                                @endif
                            </td>
                            <td class="py-4 px-5 text-slate-700 font-medium">{{ $tourist->country ?: '-' }}</td>
                            <td class="py-4 px-5 text-xs text-slate-500">
                                {{ $tourist->created_at ? $tourist->created_at->format('d M Y, H:i') : '-' }}
                            </td>
                            <td class="py-4 px-5 text-right">
                                <form action="{{ route('admin.tourists.destroy', $tourist->id) }}" method="POST" onsubmit="return confirm('Hapus akun tourist ini?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-500 text-sm">
                                Belum ada tourist yang mendaftar (Sign Up).
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection