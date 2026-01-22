<x-guest-layout>
    {{-- Container utama: Full layar, tidak ada scroll, background slate tipis --}}
    <div class="h-screen w-full flex items-stretch overflow-hidden bg-white">
        
        {{-- SISI KIRI: FORM LOGIN (Lega & Professional - 50% atau 60% sesuai layar) --}}
        <div class="w-full lg:w-[55%] p-8 sm:p-20 flex flex-col items-center justify-center bg-white z-10">
            <div class="w-full max-w-[400px]">
                
                {{-- Logo & Heading --}}
                <div class="mb-12">
                    <div class="inline-block p-3 bg-indigo-600 rounded-2xl mb-6 shadow-lg shadow-indigo-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m-8-4V7l8 4m0 0v10" />
                        </svg>
                    </div>
                    <h1 class="text-4xl font-black text-slate-900 tracking-tighter uppercase leading-none">
                        Asset <span class="text-indigo-600">Pro</span>
                    </h1>
                    <p class="text-slate-400 font-bold mt-2 uppercase tracking-[0.3em] text-[10px]">
                        Enterprise Resource Control
                    </p>
                </div>

                <x-auth-session-status class="mb-6" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    {{-- Input Email --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-3">Identity Access</label>
                        <input id="email" type="email" name="email" :value="old('email')" required autofocus 
                            class="block w-full px-5 py-4 rounded-2xl border-slate-200 text-sm focus:ring-4 focus:ring-indigo-500/10 transition bg-slate-50 focus:bg-white placeholder-slate-300 shadow-sm" 
                            placeholder="your-email@company.com" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    {{-- Input Password --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-3">Security Key</label>
                        <input id="password" type="password" name="password" required 
                            class="block w-full px-5 py-4 rounded-2xl border-slate-200 text-sm focus:ring-4 focus:ring-indigo-500/10 transition bg-slate-50 focus:bg-white placeholder-slate-300 shadow-sm" 
                            placeholder="••••••••" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    {{-- Remember & Forgot --}}
                    <div class="flex items-center justify-between">
                        <label for="remember_me" class="flex items-center cursor-pointer">
                            <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 shadow-sm" name="remember">
                            <span class="ml-2 text-[10px] font-black text-slate-400 uppercase tracking-tighter italic">Keep me in</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a class="text-[10px] font-black text-indigo-600 hover:text-indigo-800 uppercase tracking-tighter" href="{{ route('password.request') }}">
                                Reset Access?
                            </a>
                        @endif
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit" class="w-full py-5 bg-slate-900 hover:bg-indigo-600 text-white font-black rounded-2xl shadow-xl shadow-slate-200 transition-all active:scale-[0.97] uppercase tracking-widest text-[11px] flex justify-center items-center group">
                        Authenticate Dashboard
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </button>
                </form>

                {{-- Footer --}}
                <div class="mt-20 border-t border-slate-100 pt-8 flex justify-between items-center">
                    <p class="text-[9px] text-slate-300 font-bold uppercase tracking-[0.3em]">
                        &copy; {{ date('Y') }} Audit Intel
                    </p>
                    <!-- @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="text-[9px] font-black text-slate-400 hover:text-indigo-600 uppercase tracking-tighter">New Personnel? Register</a>
                    @endif -->
                </div>
            </div>
        </div>

        {{-- SISI KANAN: GAMBAR (Visual Pemanis - 45%) --}}
        <div class="hidden lg:block lg:w-[45%] relative overflow-hidden bg-slate-900">
            <img src="{{ asset('img/IT_Asset.png') }}" 
                 class="absolute inset-0 h-full w-full object-cover opacity-80" 
                 alt="Inventory Illustration">
            
            {{-- Overlay Gradasi --}}
            <div class="absolute inset-0 bg-gradient-to-tr from-slate-900/90 via-slate-900/20 to-transparent"></div>
            
            {{-- Info Tambahan di Gambar --}}
            <div class="absolute bottom-16 left-16 right-16 text-white">
                <div class="w-12 h-1 bg-indigo-500 mb-6"></div>
                <h2 class="text-3xl font-black uppercase tracking-tighter leading-tight">Digital Asset <br> Ecosystem.</h2>
                <p class="text-slate-400 text-[10px] mt-4 uppercase tracking-[0.4em] font-bold">Precision Auditing Software</p>
            </div>
        </div>

    </div>
</x-guest-layout>