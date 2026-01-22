<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-black text-2xl text-gray-800 uppercase italic tracking-tighter">
                Asset <span class="text-indigo-600">Master Inventory</span>
            </h2>
            <div class="flex gap-3">
                {{-- Tombol Import --}}
                <button onclick="document.getElementById('importModal').classList.remove('hidden')"
                    class="bg-white border-2 border-slate-200 text-slate-600 px-6 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-sm hover:bg-slate-50 transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    Import Data
                </button>

                {{-- Tombol Add New --}}
                <a href="{{ route('assets.create') }}"
                    class="bg-indigo-600 text-white px-6 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition-all">
                    + Add New Asset
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            {{-- Alert Success --}}
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-xl shadow-sm">
                    <p class="text-xs font-black uppercase tracking-widest">{{ session('success') }}</p>
                </div>
            @endif

            {{-- Alert Error (Jika validasi import gagal) --}}
            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-xl shadow-sm">
                    <ul class="list-disc list-inside text-xs font-black uppercase tracking-widest">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Table Container --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200">
                                <th class="px-8 py-5 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Asset Code</th>
                                <th class="px-8 py-5 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Asset Name</th>
                                <th class="px-8 py-5 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Category</th>
                                <th class="px-8 py-5 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Location</th>
                                <th class="px-8 py-5 text-center text-[10px] font-black text-slate-400 uppercase tracking-widest">Status</th>
                                <th class="px-8 py-5 text-center text-[10px] font-black text-slate-400 uppercase tracking-widest">Last Condition</th>
                                <th class="px-8 py-5 text-right text-[10px] font-black text-slate-400 uppercase tracking-widest">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse($assets as $asset)
                                <tr class="hover:bg-slate-50/50 transition-all">
                                    <td class="px-8 py-6">
                                        <span class="text-sm font-black text-slate-800 uppercase tracking-tighter">{{ $asset->asset_code }}</span>
                                    </td>
                                    <td class="px-8 py-6">
                                        <span class="text-sm font-bold text-slate-600 uppercase">{{ $asset->asset_name }}</span>
                                    </td>
                                    <td class="px-8 py-6">
                                        <span class="text-xs font-bold text-slate-400 uppercase italic">{{ $asset->category }}</span>
                                    </td>
                                    <td class="px-8 py-6">
                                        <span class="text-xs font-bold text-slate-400 uppercase italic">{{ $asset->location }}</span>
                                    </td>
                                    <td class="px-8 py-6 text-center">
                                        <span class="inline-flex px-3 py-1 text-[9px] font-black uppercase rounded-full {{ $asset->status === 'active' ? 'bg-green-50 text-green-600' : 'bg-slate-100 text-slate-500' }}">
                                            {{ $asset->status ?? 'Inactive' }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-6 text-center">
                                        @if($asset->last_so_condition)
                                            <span class="inline-flex px-3 py-1 text-[9px] font-black uppercase rounded-full 
                                                {{ $asset->last_so_condition == 'baik' ? 'bg-green-50 text-green-600' : 
                                                    ($asset->last_so_condition == 'perbaikan' ? 'bg-amber-50 text-amber-600' : 'bg-red-50 text-red-600') }}">
                                                {{ $asset->last_so_condition }}
                                            </span>
                                            <div class="text-[8px] font-black text-slate-300 uppercase mt-1">Audit Result</div>
                                        @else
                                            <span class="text-[9px] font-black text-slate-300 uppercase italic tracking-widest">No Audit Data</span>
                                        @endif
                                    </td>
                                    <td class="px-8 py-6">
                                        <div class="flex justify-end items-center gap-2">
                                            <a href="{{ route('assets.show', $asset->id) }}" class="p-2 bg-indigo-50 text-indigo-600 rounded-lg hover:bg-indigo-600 hover:text-white transition-all shadow-sm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                                            </a>
                                            <a href="{{ route('assets.edit', $asset->id) }}" class="p-2 bg-amber-50 text-amber-600 rounded-lg hover:bg-amber-600 hover:text-white transition-all shadow-sm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </a>
                                            <form action="{{ route('assets.destroy', $asset->id) }}" method="POST" onsubmit="return confirm('Hapus aset ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-600 hover:text-white transition-all shadow-sm">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-8 py-20 text-center">
                                        <p class="text-[10px] font-black text-slate-300 uppercase tracking-[0.5em]">No Assets Found in Inventory</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL IMPORT --}}
    <div id="importModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="document.getElementById('importModal').classList.add('hidden')"></div>
            
            <div class="relative bg-white rounded-[2rem] shadow-2xl max-w-lg w-full overflow-hidden transform transition-all border border-slate-200">
                <form action="{{ route('assets.import') }}" method="POST" enctype="multipart/form-data" class="p-8">
                    @csrf
                    <div class="text-center mb-8">
                        <div class="w-16 h-16 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-4 font-black text-xl italic">
                            XLS
                        </div>
                        <h3 class="text-xl font-black text-slate-800 uppercase italic tracking-tighter">Import <span class="text-indigo-600">Assets</span></h3>
                        <p class="text-[10px] text-slate-400 font-black uppercase tracking-[0.2em] mt-1">Upload file Excel atau CSV</p>
                    </div>

                    <div class="bg-slate-50 border-2 border-dashed border-slate-200 rounded-2xl p-8 mb-6 text-center group hover:border-indigo-300 transition-colors cursor-pointer relative">
                        <input type="file" name="file" required class="absolute inset-0 opacity-0 cursor-pointer" onchange="document.getElementById('fileName').innerText = this.files[0].name">
                        <svg class="w-8 h-8 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                        <p id="fileName" class="text-[10px] font-black text-slate-500 uppercase tracking-widest leading-none">Pilih file atau drag & drop</p>
                    </div>

                    <div class="flex flex-col gap-3">
                        <button type="submit" class="w-full bg-indigo-600 text-white py-4 rounded-xl text-[11px] font-black uppercase tracking-widest shadow-lg shadow-indigo-100 hover:bg-slate-900 transition-all">
                            Process Import
                        </button>
                        <button type="button" onclick="document.getElementById('importModal').classList.add('hidden')" class="w-full py-2 text-[10px] font-black uppercase text-slate-400 hover:text-slate-600 transition-colors">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>