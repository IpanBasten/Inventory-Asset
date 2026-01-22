<x-app-layout>
    {{-- TAMPILAN LAYAR (Modern & Sesuai Keinginan Anda) --}}
    <div class="min-h-screen bg-slate-100 p-6 lg:p-10 print:hidden">
        <div class="max-w-4xl mx-auto space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-black text-slate-800 uppercase italic tracking-tighter leading-none">
                        Asset <span class="text-indigo-600">Details</span>
                    </h2>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('assets.index') }}" 
                       class="px-6 py-3 bg-white border border-slate-200 text-slate-500 text-[10px] font-black uppercase tracking-widest rounded-2xl hover:bg-slate-50 transition-all shadow-sm">
                        Back
                    </a>
                    <button onclick="window.print()" 
                            class="px-6 py-3 bg-slate-900 text-white text-[10px] font-black uppercase tracking-widest rounded-2xl hover:bg-indigo-600 transition-all shadow-lg">
                        Print Label
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="md:col-span-2 bg-white rounded-[2.5rem] shadow-sm border border-slate-200 p-10">
                    <h3 class="text-[10px] font-black text-indigo-600 uppercase tracking-[0.3em] mb-10 flex items-center gap-3">
                        <span class="w-2.5 h-2.5 bg-indigo-600 rounded-full"></span>
                        Asset Information
                    </h3>
                    <div class="grid grid-cols-2 gap-y-12">
                        <div class="space-y-1 text-sm font-medium text-gray-800">
                            <p><span class="text-slate-400 uppercase text-[9px] font-black tracking-widest block">Asset Code</span> {{ $asset->asset_code }}</p>
                            <p><span class="text-slate-400 uppercase text-[9px] font-black tracking-widest block mt-4">Nama</span> {{ $asset->asset_name }}</p>
                            <p><span class="text-slate-400 uppercase text-[9px] font-black tracking-widest block mt-4">Kategori</span> {{ $asset->category }}</p>
                            <p><span class="text-slate-400 uppercase text-[9px] font-black tracking-widest block mt-4">Lokasi</span> {{ $asset->location }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-200 p-10 flex flex-col items-center justify-center">
                    <div class="bg-slate-50 p-6 rounded-[2rem] border-2 border-slate-100 mb-8 shadow-inner">
                        {!! QrCode::size(140)->margin(1)->generate($asset->asset_code) !!}
                    </div>
                    <p class="text-[10px] font-black text-slate-300 uppercase tracking-[0.4em] mb-3 italic">Preview</p>
                </div>
            </div>
        </div>
    </div>

    {{-- AREA CETAK (Hanya Muncul di Preview Print - Sesuai Foto Bagus Anda) --}}
    <div id="print-label" class="hidden print:block">
        <div class="label-wrapper">
            <div class="left-section">
                <div class="content">
                    <span class="tag">CODE:</span>
                    <h1 class="asset-code">{{ $asset->asset_code }}</h1>
                    
                    <span class="tag">NAME:</span>
                    <h2 class="asset-name">{{ $asset->asset_name }}</h2>
                    
                    <p class="location text-uppercase">Loc: {{ $asset->location }}</p>
                </div>
            </div>
            <div class="right-section">
                <div class="qr-box">
                    {!! QrCode::size(120)->margin(0)->generate($asset->asset_code) !!}
                </div>
                <p class="footer-tag">IT-ASSET LOG</p>
            </div>
        </div>
    </div>

    <style>
        /* Sembunyikan area cetak di monitor */
        #print-label { display: none; }

        @media print {
            /* Matikan UI Layar Total */
            body * { visibility: hidden; }
            .print\:hidden { display: none !important; }

            /* Aktifkan Label Cetak */
            #print-label, #print-label * { 
                visibility: visible; 
            }

            #print-label {
                display: block !important;
                position: fixed;
                left: 0;
                top: 0;
                width: 100mm;
                height: 40mm; /* Sesuai layout landscape industrial */
                background: white;
            }

            .label-wrapper {
                width: 100mm;
                height: 40mm;
                display: flex !important;
                border: 2px solid #000;
                box-sizing: border-box;
            }

            .left-section {
                flex: 1;
                border-right: 2px solid #000;
                display: flex;
                align-items: center;
                padding: 0 5mm;
            }

            .tag { font-size: 8pt; font-weight: 900; color: #000; display: block; }
            .asset-code { font-size: 22pt; font-weight: 900; line-height: 1; margin: 2mm 0 4mm 0; }
            .asset-name { font-size: 14pt; font-weight: 800; margin-bottom: 2mm; }
            .location { font-size: 10pt; font-weight: 700; margin: 0; }

            .right-section {
                width: 35mm;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
            }

            .footer-tag { font-size: 8pt; font-weight: 900; margin-top: 2mm; }

            @page {
                size: 100mm 40mm;
                margin: 0;
            }
        }
    </style>
</x-app-layout>