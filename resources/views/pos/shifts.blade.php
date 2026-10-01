@extends('layouts.app')

@section('title', 'Audit Shift Kasir POS')

@section('content')
<div class="space-y-6">

    <!-- Flash Alert -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-xs flex items-center justify-between shadow-xs">
            <div class="flex items-center space-x-2">
                <i class="fa-solid fa-circle-check text-emerald-600"></i>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
            <button @click="$el.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700"><i class="fa-solid fa-xmark"></i></button>
        </div>
    @endif

    <!-- Header Section -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('pos.index') }}" class="text-xs font-semibold text-emerald-600 hover:underline open-in-tab" data-tab-title="Kasir POS">&larr; Kembali ke Layar Kasir</a>
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 mt-1">Audit Sesi & Shift Kasir (Cash Drawer)</h1>
            <p class="text-xs text-slate-500 mt-0.5">Pemantauan modal awal kasir, rekonsiliasi kas fisik, dan audit selisih setoran kasir.</p>
        </div>
        <div>
            <a href="{{ route('pos.index') }}" class="bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md shadow-emerald-500/20 transition flex items-center space-x-1.5 open-in-tab" data-tab-title="Kasir POS">
                <i class="fa-solid fa-cash-register"></i>
                <span>Masuk ke Kasir</span>
            </a>
        </div>
    </div>

    <!-- Data Table Shift Kasir -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-50 border-b border-slate-200/80 text-slate-500 uppercase text-[10px] tracking-wider font-bold">
                    <tr>
                        <th class="px-6 py-4">ID Shift</th>
                        <th class="px-6 py-4">Nama Kasir</th>
                        <th class="px-6 py-4">Waktu Buka & Tutup</th>
                        <th class="px-6 py-4 text-right">Modal Awal</th>
                        <th class="px-6 py-4 text-right">Kas Seharusnya</th>
                        <th class="px-6 py-4 text-right">Kas Fisik</th>
                        <th class="px-6 py-4 text-right">Selisih</th>
                        <th class="px-6 py-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($shifts as $sh)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-6 py-4 font-mono font-bold text-slate-900">
                                #{{ $sh->id }}
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ $sh->user->name ?? '-' }}
                                <div class="text-[10px] text-slate-400 font-normal">{{ $sh->warehouse->name ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 text-slate-600">
                                <div><span class="text-slate-400">Buka:</span> {{ $sh->start_time->format('d M Y H:i') }}</div>
                                <div><span class="text-slate-400">Tutup:</span> {{ $sh->end_time ? $sh->end_time->format('d M Y H:i') : 'Masih Berjalan' }}</div>
                            </td>
                            <td class="px-6 py-4 text-right font-semibold">
                                Rp {{ number_format($sh->opening_cash, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right font-semibold text-slate-800">
                                Rp {{ number_format($sh->expected_cash, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-slate-900">
                                {{ $sh->actual_cash !== null ? 'Rp ' . number_format($sh->actual_cash, 0, ',', '.') : '-' }}
                            </td>
                            <td class="px-6 py-4 text-right font-black">
                                @if($sh->status === 'closed')
                                    @if($sh->cash_difference == 0)
                                        <span class="text-emerald-600">Klop (0)</span>
                                    @elseif($sh->cash_difference > 0)
                                        <span class="text-blue-600">+Rp {{ number_format($sh->cash_difference, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-rose-600">-Rp {{ number_format(abs($sh->cash_difference), 0, ',', '.') }}</span>
                                    @endif
                                @else
                                    <span class="text-slate-400">&mdash;</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($sh->status === 'open')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 animate-pulse">
                                        Aktif (Open)
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                        Selesai (Closed)
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-slate-400">
                                <i class="fa-solid fa-clipboard-check text-3xl mb-2 text-slate-300"></i>
                                <p class="text-xs">Belum ada riwayat shift kasir.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($shifts->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $shifts->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
