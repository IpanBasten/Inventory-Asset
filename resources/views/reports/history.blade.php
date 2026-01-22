<x-app-layout>
    <div class="min-h-screen bg-slate-100 p-6 lg:p-10"> 
        <div class="max-w-7xl mx-auto space-y-6">
            
            <x-slot name="header">
                <div class="flex justify-between items-center">
                    <h2 class="font-black text-2xl text-gray-800 uppercase tracking-tight">
                        Audit <span class="text-indigo-600">History Log</span>
                    </h2>
                </div>
            </x-slot>

            {{-- Filter Section --}}
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-slate-200">
                <form action="{{ route('reports.history') }}" method="GET" class="space-y-6">
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-6">
                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="CARI PERIODE, KODE, ATAU NAMA ASET..." 
                               class="w-full pl-14 pr-6 py-4 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold tracking-wide text-slate-700 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all placeholder:text-slate-400 uppercase">
                    </div>

                    <div class="flex flex-wrap items-center gap-4">
                        <div class="flex items-center gap-4 px-6 py-3 bg-slate-50 rounded-xl border border-slate-200">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Range:</span>
                            <input type="date" name="from_date" value="{{ request('from_date') }}" class="bg-transparent border-none text-xs font-bold text-slate-700 focus:ring-0 p-0">
                            <span class="text-[10px] font-black text-slate-300 uppercase leading-none px-2">To</span>
                            <input type="date" name="to_date" value="{{ request('to_date') }}" class="bg-transparent border-none text-xs font-bold text-slate-700 focus:ring-0 p-0">
                        </div>

                        <button type="submit" class="px-8 py-3 bg-indigo-600 text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-indigo-700 transition-all shadow-md active:scale-95">
                            Apply Filter
                        </button>

                        <a href="{{ route('reports.history') }}" class="px-8 py-3 bg-white text-slate-500 text-xs font-black uppercase tracking-widest rounded-xl border border-slate-200 hover:bg-slate-50 transition-all">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            @if($hasFilter)
                {{-- Table Section --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200">
                                    <th class="px-6 py-5 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Scan Date</th>
                                    <th class="px-6 py-5 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Asset Details</th>
                                    <th class="px-6 py-5 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Period</th>
                                    <th class="px-6 py-5 text-center text-[10px] font-black text-slate-400 uppercase tracking-widest">Cond.</th>
                                    <th class="px-6 py-5 text-center text-[10px] font-black text-slate-400 uppercase tracking-widest">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($history as $log)
                                <tr class="hover:bg-slate-50/50 transition-all">
                                    <td class="px-6 py-6 text-xs font-bold text-slate-400 italic">
                                        {{ $log->created_at->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="px-6 py-6">
                                        <span class="block text-sm font-black text-slate-800 uppercase tracking-tighter">{{ $log->asset_code }}</span>
                                        <span class="block text-[10px] text-slate-400 font-bold uppercase">{{ $log->asset_name }}</span>
                                    </td>
                                    <td class="px-6 py-6 text-[10px] font-black text-slate-500 uppercase italic">
                                        {{ $log->period_name }}
                                    </td>
                                    <td class="px-6 py-6 text-center">
                                        <span class="px-3 py-1 text-[9px] font-black uppercase rounded-full {{ $log->condition == 'baik' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                            {{ $log->condition }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-6">
                                        <div class="flex justify-center items-center gap-2">
                                            
                                            {{-- TOMBOL PDF (Warna Merah Rose) --}}
                                            <a href="{{ route('history.pdf', $log->period_name) }}" 
                                               class="px-4 py-2 bg-rose-600 text-white text-[9px] font-black uppercase tracking-widest rounded-lg hover:bg-rose-700 transition-all shadow-sm shadow-rose-100">
                                                PDF
                                            </a>

                                            {{-- TOMBOL CSV (Warna Hijau Emerald) --}}
                                            <a href="{{ route('history.csv', $log->period_name) }}" 
                                               class="px-4 py-2 bg-emerald-600 text-white text-[9px] font-black uppercase tracking-widest rounded-lg hover:bg-emerald-700 transition-all shadow-sm shadow-emerald-100">
                                                CSV
                                            </a>

                                            {{-- TOMBOL HAPUS (Warna Merah Solid) --}}
                                            <form action="{{ route('reports.history.destroy', $log->id) }}" method="POST" onsubmit="return confirm('Hapus record ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-2 text-white bg-red-500 rounded-lg hover:bg-red-700 transition-all shadow-sm shadow-red-100">
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="py-20 text-center text-slate-300 font-black uppercase text-[10px] tracking-widest italic">
                                        Data tidak ditemukan.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="py-32 flex flex-col items-center justify-center border-2 border-dashed border-slate-300 rounded-2xl bg-slate-50/50 shadow-inner">
                    <p class="text-[11px] font-black text-slate-400 uppercase tracking-[0.4em]">Cari Periode atau Detail Aset</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>