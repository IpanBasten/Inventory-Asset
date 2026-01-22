<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-gray-800 italic uppercase">
            SO <span class="text-indigo-600">Operations System</span>
        </h2>
    </x-slot>

    <div class="max-w-2xl mx-auto mt-6 px-4 pb-12 space-y-4">

        {{-- CONTROL PANEL --}}
        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-200 space-y-4">
            <div class="flex gap-3 justify-center">
                <button id="startBtn" class="flex-1 px-6 py-3 bg-green-600 text-white font-black uppercase text-[11px] tracking-widest rounded-2xl hover:bg-green-700 transition-all shadow-lg shadow-green-100 disabled:opacity-50 disabled:cursor-not-allowed">
                    Mulai Sesi SO
                </button>

                <button id="finishBtn" class="flex-1 px-6 py-3 bg-red-600 text-white font-black uppercase text-[11px] tracking-widest rounded-2xl hover:bg-red-700 transition-all shadow-lg shadow-red-100 disabled:opacity-50 disabled:cursor-not-allowed">
                    Selesai Sesi
                </button>
            </div>

            {{-- DYNAMIC STATUS --}}
            <div id="status" class="py-3 text-center rounded-xl border border-dashed transition-all">
                {{-- Diisi oleh JavaScript --}}
            </div>
        </div>

        {{-- CAMERA SCAN SECTION --}}
        <div id="qr-reader-container" class="relative w-full border-4 border-white shadow-xl rounded-[2.5rem] overflow-hidden hidden bg-black">
            <div id="qr-reader" class="w-full h-[300px] sm:h-[400px]"></div>

            <div id="qr-overlay" class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[220px] h-[220px] border-2 border-green-500/50 rounded-3xl pointer-events-none hidden">
                <div class="absolute inset-0 border-4 border-green-500 rounded-3xl animate-pulse"></div>
                <div id="scanner-line" class="w-full h-1 bg-green-500 shadow-[0_0_15px_rgba(34,197,94,0.8)] absolute top-0 left-0"></div>
            </div>
        </div>

        {{-- INPUT MANUAL --}}
        <input type="text" id="qr-input" placeholder="Scan / ketik kode asset lalu Enter"
               class="w-full border-2 border-slate-200 rounded-2xl px-5 py-4 font-bold text-slate-700 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition-all italic uppercase">

        {{-- LOG HASIL SCAN --}}
{{-- Table Header --}}
<div class="flex justify-between items-center mb-4">
    <h3 class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em]">
        5 Recent Scanned Assets
    </h3>
    <span class="text-[10px] italic text-slate-400">Showing only latest updates</span>
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
    <table class="w-full text-left italic uppercase">
        <thead class="bg-slate-50 border-b border-slate-200">
            <tr>
                <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase">Asset Description</th>
                <th class="px-8 py-4 text-center text-[10px] font-black text-slate-400 uppercase">Result</th>
                <th class="px-8 py-4 text-right text-[10px] font-black text-slate-400 uppercase">Scan Time</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($assets as $asset)
            <tr class="hover:bg-slate-50 transition-all">
                <td class="px-8 py-4">
                    <span class="block text-sm font-black text-slate-800">{{ $asset->asset_code }}</span>
                    <span class="block text-[10px] text-slate-400 font-bold">{{ $asset->asset_name }}</span>
                </td>
                <td class="px-8 py-4 text-center">
                    <span class="px-3 py-1 text-[9px] font-black rounded-full {{ $asset->condition == 'baik' ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-600' }}">
                        {{ $asset->condition }}
                    </span>
                </td>
                {{-- Tambahan kolom waktu agar user tahu itu yang terbaru --}}
                <td class="px-8 py-4 text-right">
                    <span class="text-[10px] font-bold text-slate-400">
                        {{ $asset->updated_at->diffForHumans() }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

        {{-- MODAL KONDISI --}}
        <div id="conditionModal" class="fixed inset-0 flex items-center justify-center bg-slate-900/80 backdrop-blur-sm hidden z-50 p-4">
            <div class="bg-white p-8 rounded-[2.5rem] shadow-2xl w-full max-w-sm text-center space-y-6">
                <div>
                    <h3 id="modalAssetName" class="font-black text-xl text-slate-800 uppercase italic"></h3>
                    <p id="modalAssetCode" class="text-indigo-600 font-bold tracking-widest text-xs mt-1"></p>
                    <p id="modalAssetLocation" class="text-[10px] font-bold text-slate-400 uppercase mt-2"></p>
                </div>

                <div class="grid grid-cols-1 gap-3">
                    <button class="w-full py-4 bg-green-50 text-green-600 border border-green-100 font-black rounded-2xl uppercase text-[10px] tracking-widest hover:bg-green-600 hover:text-white transition-all shadow-sm" data-condition="baik">Kondisi Baik</button>
                    <button class="w-full py-4 bg-amber-50 text-amber-600 border border-amber-100 font-black rounded-2xl uppercase text-[10px] tracking-widest hover:bg-amber-600 hover:text-white transition-all shadow-sm" data-condition="perbaikan">Butuh Perbaikan</button>
                    <button class="w-full py-4 bg-red-50 text-red-600 border border-red-100 font-black rounded-2xl uppercase text-[10px] tracking-widest hover:bg-red-600 hover:text-white transition-all shadow-sm" data-condition="rusak">Kondisi Rusak</button>
                </div>

                <button id="closeModal" class="text-slate-400 font-bold text-[10px] uppercase tracking-widest">Batalkan</button>
            </div>
        </div>
    </div>

    <style>
        #scanner-line { animation: scanLine 2s linear infinite; }
        @keyframes scanLine { 0% { top: 0; } 50% { top: 100%; } 100% { top: 0; } }
    </style>

    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

    <script>
        // DATA STATUS DARI DATABASE
        let soStatus = "{{ $globalStatus }}"; 

        const statusText = document.getElementById('status');
        const startBtn = document.getElementById('startBtn');
        const finishBtn = document.getElementById('finishBtn');
        const qrInput = document.getElementById('qr-input');
        const resultList = document.getElementById('result');
        const qrReaderContainer = document.getElementById('qr-reader-container');
        const overlay = document.getElementById('qr-overlay');
        const modal = document.getElementById('conditionModal');

        let html5QrCode;
        let scanningPaused = false;

        /* --- SINKRONISASI UI SAAT DIBUKA --- */
        window.onload = () => {
            if (soStatus === 'active') {
                applyActiveUI();
                startCamera();
            } else {
                applyIdleUI();
            }
        };

        function applyActiveUI() {
            statusText.textContent = '● SO Sedang Berlangsung';
            statusText.className = 'py-3 text-center rounded-xl border border-green-200 bg-green-50 text-green-600 text-[10px] font-black uppercase tracking-widest animate-pulse';
            startBtn.disabled = true;
            finishBtn.disabled = false;
            qrReaderContainer.classList.remove('hidden');
            overlay.classList.remove('hidden');
            qrInput.disabled = false;
            qrInput.focus();
        }

        function applyIdleUI() {
            statusText.textContent = '○ SO Belum Dimulai';
            statusText.className = 'py-3 text-center rounded-xl border border-slate-200 bg-slate-50 text-slate-400 text-[10px] font-black uppercase tracking-widest';
            startBtn.disabled = false;
            finishBtn.disabled = true;
            qrReaderContainer.classList.add('hidden');
            overlay.classList.add('hidden');
            qrInput.disabled = true;
        }

        /* --- TOGGLE DATABASE STATUS --- */
        async function updateGlobalStatus(target) {
            if(!confirm(`Yakin ingin ${target === 'active' ? 'Memulai' : 'Mengakhiri'} sesi SO?`)) return;

            const res = await fetch("{{ route('so-asset.toggle') }}", {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ status: target })
            });
            if (res.ok) location.reload();
        }

        startBtn.onclick = () => updateGlobalStatus('active');
        finishBtn.onclick = () => updateGlobalStatus('idle');

        /* --- CAMERA SCAN --- */
        function startCamera() {
            html5QrCode = new Html5Qrcode("qr-reader");
            Html5Qrcode.getCameras().then(cameras => {
                if (cameras.length) {
                    html5QrCode.start(
                        { facingMode: "environment" },
                        { fps: 15, qrbox: 250 },
                        qr => { if (!scanningPaused) handleScanned(qr); }
                    );
                }
            });
        }

        /* --- CORE PROCESS --- */
        function handleScanned(qr) {
            scanningPaused = true;
            fetch("{{ route('so-asset.process') }}", {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ qr })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success' || data.status === 'warning') {
                    modal.classList.remove('hidden');
                    document.getElementById('modalAssetName').textContent = data.asset.asset_name;
                    document.getElementById('modalAssetCode').textContent = qr;
                    document.getElementById('modalAssetLocation').textContent = `Lokasi: ${data.asset.location}`;
                    
                    const buttons = modal.querySelectorAll('button[data-condition]');
                    buttons.forEach(btn => {
                        btn.onclick = () => {
                            saveCondition(qr, btn.dataset.condition);
                            modal.classList.add('hidden');
                        };
                    });
                } else {
                    showResult(data.message, 'red');
                    scanningPaused = false;
                }
            });
        }

        function saveCondition(assetCode, condition) {
            fetch("{{ route('so-asset.store') }}", {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ asset_code: assetCode, condition: condition })
            })
            .then(res => res.json())
            .then(data => {
                showResult(data.message, data.status === 'success' ? 'green' : 'red');
                scanningPaused = false;
                qrInput.focus();
            });
        }

        function showResult(msg, color) {
            const li = document.createElement('li');
            const colorClass = color === 'green' ? 'bg-green-50 text-green-700 border-green-100' : 'bg-red-50 text-red-700 border-red-100';
            li.className = `p-4 rounded-2xl border font-bold text-xs uppercase italic flex justify-between items-center ${colorClass}`;
            li.innerHTML = `<span>${msg}</span><span class="opacity-40 text-[9px]">${new Date().toLocaleTimeString()}</span>`;
            resultList.prepend(li);
            setTimeout(() => {
                li.style.opacity = '0';
                li.style.transition = '0.5s';
                setTimeout(() => li.remove(), 500);
            }, 6000);
        }

        qrInput.addEventListener('keydown', e => {
            if (e.key === 'Enter') {
                const val = qrInput.value.trim();
                if (val && soStatus === 'active') handleScanned(val);
                qrInput.value = '';
            }
        });

        document.getElementById('closeModal').onclick = () => {
            modal.classList.add('hidden');
            scanningPaused = false;
            qrInput.focus();
        };
    </script>
</x-app-layout>