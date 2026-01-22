<aside class="w-68 bg-slate-900 text-slate-300 min-h-screen shadow-2xl flex flex-col border-r border-slate-800">
    {{-- Brand Logo Section --}}
    <div class="p-8 mb-4">
        <div class="flex items-center gap-3">
            <div class="p-2 bg-indigo-600 rounded-xl shadow-lg shadow-indigo-500/20">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m-8-4V7l8 4m0 0v10" />
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-black text-white tracking-tighter uppercase leading-none">Asset <span class="text-indigo-500">Pro</span></h1>
                <p class="text-[9px] font-bold text-slate-500 uppercase tracking-[0.3em] mt-1">Enterprise</p>
            </div>
        </div>
    </div>

    {{-- Menu Section --}}
    <nav class="flex-1 px-4 space-y-2">
        <p class="px-4 text-[10px] font-black text-slate-600 uppercase tracking-[0.3em] mb-4">Main Menu</p>

        {{-- Dashboard --}}
        <a href="{{ route('dashboard') }}" 
           class="group flex items-center px-4 py-3.5 rounded-2xl transition-all duration-300 {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/20' : 'hover:bg-slate-800 hover:text-white' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-500 group-hover:text-indigo-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            <span class="text-xs font-black uppercase tracking-widest">Dashboard</span>
        </a>

        {{-- Asset Master --}}
        <a href="{{ route('assets.index') }}" 
           class="group flex items-center px-4 py-3.5 rounded-2xl transition-all duration-300 {{ request()->routeIs('assets.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/20' : 'hover:bg-slate-800 hover:text-white' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 {{ request()->routeIs('assets.*') ? 'text-white' : 'text-slate-500 group-hover:text-indigo-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
            </svg>
            <span class="text-xs font-black uppercase tracking-widest">Asset Master</span>
        </a>

        {{-- SO Asset (Scan) --}}
        <a href="{{ route('so-asset.index') }}" 
           class="group flex items-center px-4 py-3.5 rounded-2xl transition-all duration-300 {{ request()->routeIs('so-asset.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/20' : 'hover:bg-slate-800 hover:text-white' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 {{ request()->routeIs('so-asset.*') ? 'text-white' : 'text-slate-500 group-hover:text-indigo-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
            </svg>
            <span class="text-xs font-black uppercase tracking-widest">SO Operations</span>
        </a>

        <p class="px-4 text-[10px] font-black text-slate-600 uppercase tracking-[0.3em] mb-4 mt-8">Analytic & Admin</p>

        {{-- Report --}}
        <a href="{{ route('reports.index') }}" 
           class="group flex items-center px-4 py-3.5 rounded-2xl transition-all duration-300 {{ request()->routeIs('reports.index') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/20' : 'hover:bg-slate-800 hover:text-white' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 {{ request()->routeIs('reports.index') ? 'text-white' : 'text-slate-500 group-hover:text-indigo-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 2v-6m10 10V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2h10l5 5V7" />
            </svg>
            <span class="text-xs font-black uppercase tracking-widest">Audit Report</span>
        </a>

        {{-- Audit History --}}
        <a href="{{ route('reports.history') }}" 
           class="group flex items-center px-4 py-3.5 rounded-2xl transition-all duration-300 {{ request()->routeIs('reports.history') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/20' : 'hover:bg-slate-800 hover:text-white' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 {{ request()->routeIs('reports.history') ? 'text-white' : 'text-slate-500 group-hover:text-indigo-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="text-xs font-black uppercase tracking-widest">History Log</span>
        </a>

        {{-- Users --}}
        <a href="{{ route('users.index') }}" 
           class="group flex items-center px-4 py-3.5 rounded-2xl transition-all duration-300 {{ request()->routeIs('users.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/20' : 'hover:bg-slate-800 hover:text-white' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 {{ request()->routeIs('users.*') ? 'text-white' : 'text-slate-500 group-hover:text-indigo-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <span class="text-xs font-black uppercase tracking-widest">Personnel</span>
        </a>
    </nav>

    {{-- User Footer Section --}}
    <div class="p-4 border-t border-slate-800">
        <div class="bg-slate-800/50 p-4 rounded-2xl flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-indigo-500 flex items-center justify-center text-[10px] font-black text-white">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div class="overflow-hidden">
                <p class="text-[10px] font-black text-white leading-none truncate uppercase">{{ Auth::user()->name }}</p>
                <p class="text-[8px] font-bold text-slate-500 mt-1 uppercase tracking-tighter">System Auditor</p>
            </div>
        </div>
    </div>
</aside>