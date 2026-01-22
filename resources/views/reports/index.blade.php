<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-black text-2xl text-gray-800">Audit <span class="text-indigo-600">Report</span></h2>
            <div class="text-[10px] font-bold {{ $soValidatedAt ? 'text-green-600' : 'text-amber-500 animate-pulse' }} uppercase">
                Status: {{ $soValidatedAt ? 'Validated' : 'Draft' }}
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 space-y-6">
            
            {{-- Summary Cards --}}
            <div class="grid grid-cols-4 gap-4">
                <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
                    <p class="text-[10px] font-black text-slate-400 uppercase">Total Asset</p>
                    <h3 class="text-3xl font-black mt-1">{{ $summary['total'] }}</h3>
                </div>
                <div class="bg-white p-6 rounded-3xl border border-green-200 shadow-sm">
                    <p class="text-[10px] font-black text-green-500 uppercase">Scanned</p>
                    <h3 class="text-3xl font-black mt-1 text-green-600">{{ $summary['scanned'] }}</h3>
                </div>
                <div class="bg-white p-6 rounded-3xl border border-amber-200 shadow-sm">
                    <p class="text-[10px] font-black text-amber-500 uppercase">Pending</p>
                    <h3 class="text-3xl font-black mt-1 text-amber-600">{{ $summary['not_scanned'] }}</h3>
                </div>
                <div class="bg-white p-6 rounded-3xl border border-red-200 shadow-sm">
                    <p class="text-[10px] font-black text-red-500 uppercase">Issues</p>
                    <h3 class="text-3xl font-black mt-1 text-red-600">{{ $summary['rusak'] }}</h3>
                </div>
            </div>

           {{-- Buttons --}}
<div class="flex justify-between items-center bg-white p-4 rounded-3xl border border-slate-200 shadow-sm">
    <div class="flex gap-2">
        <a href="{{ route('so-asset.index') }}" class="px-6 py-3 bg-indigo-600 text-white text-[10px] font-black uppercase rounded-2xl shadow-lg shadow-indigo-100">Open Scanner</a>
        
        @if(!$soValidatedAt)
            <form action="{{ route('reports.validate') }}" method="POST">
                @csrf
                <button class="px-6 py-3 bg-green-600 text-white text-[10px] font-black uppercase rounded-2xl">Validate Audit</button>
            </form>
        @endif
    </div>

    <div class="flex gap-2">
        {{-- Tombol muncul JIKA SUDAH VALIDATED --}}
        @if($soValidatedAt)
            {{-- TOMBOL CSV YANG HILANG ADA DI SINI --}}
            <a href="{{ route('reports.export') }}" class="px-6 py-3 bg-white text-slate-700 border border-slate-200 text-[10px] font-black uppercase rounded-2xl hover:bg-slate-50 transition-all">
                Export CSV
            </a>

            <a href="{{ route('reports.pdf') }}" class="px-6 py-3 bg-slate-900 text-white text-[10px] font-black uppercase rounded-2xl">
                Download PDF
            </a>
        @endif

        {{-- Tombol Archive --}}
        @if($summary['scanned'] > 0)
            <form action="{{ route('reports.finalize') }}" method="POST" onsubmit="return confirm('Archive & Reset?')">
                @csrf
                <button class="px-6 py-3 bg-red-600 text-white text-[10px] font-black uppercase rounded-2xl">Archive & Reset</button>
            </form>
        @endif
        </div>
        </div>

            {{-- Table atau Placeholder --}}
            @if($summary['scanned'] > 0)
                <div class="bg-white rounded-[2rem] border border-slate-200 overflow-hidden shadow-sm">
                    <table class="w-full text-left italic uppercase">
                        <thead class="bg-slate-50 border-b border-slate-100">
                            <tr>
                                <th class="px-8 py-4 text-[10px] font-black text-slate-400">Asset Description</th>
                                <th class="px-8 py-4 text-center text-[10px] font-black text-slate-400">Result</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($assets->whereNotNull('condition') as $asset)
                            <tr>
                                <td class="px-8 py-4">
                                    <span class="block text-sm font-black">{{ $asset->asset_code }}</span>
                                    <span class="block text-[10px] text-slate-400 font-bold">{{ $asset->asset_name }}</span>
                                </td>
                                <td class="px-8 py-4 text-center">
                                    <span class="px-3 py-1 text-[9px] font-black rounded-full {{ $asset->condition == 'baik' ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-600' }}">
                                        {{ $asset->condition }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-20 bg-white rounded-[2rem] border-2 border-dashed border-slate-200 text-center shadow-sm">
                    <p class="text-[11px] font-black text-slate-400 uppercase tracking-widest">No Active Audit Data</p>
                    <p class="text-slate-300 text-xs italic mt-1 italic">Start scanning assets to see the report here.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>