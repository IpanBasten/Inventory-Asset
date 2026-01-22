<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            {{-- Bagian Kiri: Judul & Identitas User --}}
            <div>
                <h2 class="font-black text-2xl text-gray-800 leading-tight tracking-tight uppercase">
                    System <span class="text-indigo-600">Dashboard</span>
                </h2>
                <div class="flex items-center mt-1 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">
                    <span class="flex h-2 w-2 rounded-full bg-green-500 mr-2 animate-pulse"></span>
                    Operator: <span class="ml-1 text-slate-900">{{ Auth::user()->name }}</span>
                </div>
            </div>

            {{-- Bagian Kanan: Tombol Logout Solid --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" 
                    class="flex items-center px-6 py-2.5 bg-white text-red-600 border border-red-100 font-black rounded-xl text-[11px] uppercase tracking-widest hover:bg-red-600 hover:text-white hover:border-red-600 transition-all active:scale-95 shadow-sm group">
                    <span>Log Out System</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </button>
            </form>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            {{-- STATS GRID - Warna Smooth Pastel --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                
                {{-- Total Asset (Slate Soft) --}}
                <div class="bg-slate-200/50 p-6 rounded-3xl border border-slate-200 shadow-sm transition-all duration-300 group hover:bg-slate-900">
                    <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] group-hover:text-slate-400 transition-colors">Total Asset</p>
                    <div class="mt-3 flex items-baseline">
                        <h3 class="text-4xl font-black text-slate-900 group-hover:text-white transition-all duration-300 group-hover:scale-105">{{ $totalAsset }}</h3>
                        <span class="ml-2 text-[10px] text-slate-400 font-bold uppercase tracking-tighter group-hover:text-slate-500">Items</span>
                    </div>
                </div>

                {{-- Audit Completed (Green Soft) --}}
                <div class="bg-green-100/50 p-6 rounded-3xl border border-green-200 shadow-sm transition-all duration-300 group hover:bg-green-600">
                    <p class="text-[10px] font-black text-green-600 uppercase tracking-[0.2em] group-hover:text-green-100 transition-colors">Audit Completed</p>
                    <div class="mt-3 flex items-baseline">
                        <h3 class="text-4xl font-black text-green-700 group-hover:text-white transition-all duration-300 group-hover:scale-105">{{ $sudahScanned }}</h3>
                        <span class="ml-2 text-[10px] text-green-400 font-bold uppercase tracking-tighter group-hover:text-green-100">Verified</span>
                    </div>
                </div>

                {{-- Awaiting Scan (Orange Soft) --}}
                <div class="bg-orange-100/50 p-6 rounded-3xl border border-orange-200 shadow-sm transition-all duration-300 group hover:bg-orange-500">
                    <p class="text-[10px] font-black text-orange-600 uppercase tracking-[0.2em] group-hover:text-orange-100 transition-colors">Awaiting Scan</p>
                    <div class="mt-3 flex items-baseline">
                        <h3 class="text-4xl font-black text-orange-700 group-hover:text-white transition-all duration-300 group-hover:scale-105">{{ $belumScanned }}</h3>
                        <span class="ml-2 text-[10px] text-orange-400 font-bold uppercase tracking-tighter group-hover:text-orange-100">Pending</span>
                    </div>
                </div>

                {{-- Asset Issue (Red Soft) --}}
                <div class="bg-red-100/50 p-6 rounded-3xl border border-red-200 shadow-sm transition-all duration-300 group hover:bg-red-600">
                    <p class="text-[10px] font-black text-red-600 uppercase tracking-[0.2em] group-hover:text-red-100 transition-colors">Asset Issue</p>
                    <div class="mt-3 flex items-baseline">
                        <h3 class="text-4xl font-black text-red-700 group-hover:text-white transition-all duration-300 group-hover:scale-105">{{ $kondisiRusak }}</h3>
                        <span class="ml-2 text-[10px] text-red-400 font-bold uppercase tracking-tighter group-hover:text-red-100">Damaged</span>
                    </div>
                </div>
            </div>

            {{-- PROGRESS AUDIT - Desain Glassmorphism Ringan --}}
            <div class="bg-white rounded-[2.5rem] shadow-[0_10px_40px_rgba(0,0,0,0.03)] border border-slate-200/60 overflow-hidden">
                <div class="p-8 md:p-12">
                    <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
                        <div>
                            <h3 class="text-xl font-black text-slate-800 uppercase tracking-tighter">Stock Opname Progress</h3>
                            <p class="text-[10px] text-slate-400 mt-1 uppercase font-bold tracking-[0.3em]">Cycle Period: {{ date('Y') }} Audit Phase</p>
                        </div>
                        <div class="text-right">
                            <span class="text-7xl font-black text-indigo-600 tracking-tighter leading-none">{{ $percentage }}%</span>
                        </div>
                    </div>
                    
                    <div class="w-full bg-slate-100 rounded-full h-5 shadow-inner p-1.5 border border-slate-200/50">
                        @php $width = $percentage . '%'; @endphp
                        <div class="bg-gradient-to-r from-indigo-600 to-indigo-400 h-2 rounded-full transition-all duration-1000" 
                        style="width: <?php echo $percentage; ?>%;">
                        </div>
                    </div>
                </div>
                <div class="bg-slate-50/80 px-10 py-5 border-t border-slate-100 flex justify-between items-center">
                    <div class="flex items-center gap-4 text-[10px] text-slate-400 font-bold uppercase tracking-widest">
                        <span>Status: Operational</span>
                        <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                        <span>Sync: Stable</span>
                    </div>
                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest italic leading-none">Last sync: {{ now()->format('d M Y | H:i') }}</span>
                </div>
            </div>

            {{-- NAVIGATION SECTION --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <a href="{{ route('so-asset.index') }}" 
                   class="relative overflow-hidden group p-10 bg-slate-900 rounded-[2.5rem] shadow-2xl text-white transition-all hover:bg-indigo-950 active:scale-[0.98]">
                    <div class="relative z-10">
                        <h4 class="font-black text-2xl tracking-tighter uppercase leading-none">Audit Operations</h4>
                        <p class="text-slate-400 mt-3 text-sm max-w-xs leading-relaxed">Access real-time QR scanner for physical asset verification.</p>
                        <div class="mt-12 flex items-center text-[11px] font-black tracking-[0.4em] text-indigo-400 group-hover:text-white transition-colors">
                            LAUNCH SCANNER <span class="ml-4 transform group-hover:translate-x-4 transition-transform duration-500 italic">→</span>
                        </div>
                    </div>
                    {{-- Dekorasi Abstrak --}}
                    <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl transition-all group-hover:bg-indigo-500/20"></div>
                </a>

                <a href="{{ route('reports.index') }}" 
                   class="group p-10 bg-white border-2 border-slate-200/60 rounded-[2.5rem] shadow-sm transition-all hover:border-indigo-600 hover:shadow-2xl hover:shadow-indigo-100/50 active:scale-[0.98]">
                    <h4 class="font-black text-2xl text-slate-900 tracking-tighter uppercase leading-none">Data Validation</h4>
                    <p class="text-slate-500 mt-3 text-sm max-w-xs leading-relaxed">Review localized audit logs and generate encrypted PDF documentation.</p>
                    <div class="mt-12 flex items-center text-[11px] font-black tracking-[0.4em] text-indigo-600">
                        GENERATE REPORTS <span class="ml-4 transform group-hover:translate-x-4 transition-transform duration-500 italic">→</span>
                    </div>
                </a>
            </div>

        </div>
    </div>
</x-app-layout>