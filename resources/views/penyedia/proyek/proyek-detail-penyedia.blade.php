<x-penyedia-layout>
        <div class="max-w-7xl mx-auto px-4 py-10 space-y-10">
        {{-- Bagian Atas: Foto + Info Proyek --}}
        <div class="flex flex-col md:flex-row gap-6">
            {{-- Foto Progress Terakhir --}}
           {{-- Foto Progress Terakhir --}}
            <div class="w-full md:w-1/2">
                @php
                    $lastProgress = $proyek->progress->last();
                @endphp
                <img src="{{ $lastProgress?->photo_progress 
                    ? asset('storage/'.$lastProgress->photo_progress) 
                    : 'https://via.placeholder.com/551x322' }}" 
                    alt="Foto Progress" 
                    class="rounded-lg object-cover w-[551px] h-[322px]">
            </div>

            {{-- Detail Proyek --}}
            <div class="w-full md:w-1/2 space-y-3">
                <h1 class="text-2xl font-bold text-gray-800">{{ $proyek->judul_proyek }}</h1>
                <div class="text-gray-700">
                    <span class="font-semibold">Progress:</span> 
                    {{ $lastProgress?->persentase_progress ?? 0 }}%
                </div>
                <div class="text-gray-700">
                    <span class="font-semibold">Update Terakhir:</span> 
                    {{ $lastProgress?->update_tgl ? \Carbon\Carbon::parse($lastProgress->update_tgl)->format('d M Y') : '-' }}
                </div>
                {{-- Progress Bar --}}
               <div class="w-full bg-gray-200 rounded-full h-4 overflow-hidden mt-1">
                    <div 
                        class="bg-blue-600 h-full rounded-full text-right pr-2 text-xs text-white transition-all duration-500" 
                        style="width: {{ $progressPercent }}%;"
                    >
                        {{ $progressPercent }}%
                    </div>
                </div>

            </div>

        </div>


        {{-- Bagian Bawah: Berkas dan Info --}}
        <div class="space-y-4">
            <div class="bg-white border rounded-lg p-4 flex items-center justify-between shadow">
                <div class="flex items-center gap-4">
                   
                    <div>
                        <p class="font-medium text-gray-800">Nomor Surat Kontrak</p>
                        <p class="text-sm text-gray-600">{{ $proyek->nomor_kontrak }}</p>
                    </div>
                </div>
                <a href="#" class="text-blue-600 hover:underline text-sm">Lihat Detail</a>
            </div>

            <div class="bg-white border rounded-lg p-4 flex items-center justify-between shadow">
                <div class="flex items-center gap-4">
                    
                    <div>
                        <p class="font-medium text-gray-800">Nilai Kontrak</p>
                        <p class="text-sm text-gray-600">Rp {{ number_format($proyek->nilai_kontrak, 0, ',', '.') }}</p>
                    </div>
                </div>
                <a href="#" class="text-blue-600 hover:underline text-sm">Lihat Detail</a>
            </div>

            <div class="bg-white border rounded-lg p-4 flex items-center justify-between shadow">
                <div class="flex items-center gap-4">
                    
                    <div>
                        <p class="font-medium text-gray-800">Mitra Proyek</p>
                        <p class="text-sm text-gray-600">{{ $proyek->mitra_nama }}</p>
                        <p class="text-sm text-gray-600">No. Telp: {{ $proyek->mitra_telp }}</p>
                    </div>
                </div>
                <a href="#" class="text-blue-600 hover:underline text-sm">Lihat Detail</a>
            </div>
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex justify-end gap-4 pt-6">
           <!-- Tombol Update Status -->
            <div class="flex justify-end gap-4 pt-6">
                <button 
                    onclick="document.getElementById('statusModal').classList.remove('hidden')" 
                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded shadow">
                    Update Status
                </button>
            </div>

            <!-- Modal Update Status -->
            <div id="statusModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 space-y-4 relative">

                    <!-- Tombol Close -->
                    <button 
                        onclick="document.getElementById('statusModal').classList.add('hidden')" 
                        class="absolute top-3 right-3 text-gray-400 hover:text-gray-600"
                    >
                        ✕
                    </button>

                    <h2 class="text-xl font-bold text-gray-800 mb-4">Update Status Proyek</h2>
                    
                    <form action="{{ route('penyedia.proyek.update-status', $proyek->id) }}" method="POST">
                        @csrf
                        <select name="status" class="w-full border rounded px-4 py-2 mb-4 focus:ring focus:border-blue-300">
                            <option value="pending" {{ $proyek->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="accepted" {{ $proyek->status == 'accepted' ? 'selected' : '' }}>Accepted</option>
                            <option value="rejected" {{ $proyek->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            <option value="berjalan" {{ $proyek->status == 'berjalan' ? 'selected' : '' }}>Berjalan</option>
                            <option value="selesai" {{ $proyek->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>

                        <div class="flex justify-end space-x-3">
                            <button 
                                type="button" 
                                onclick="document.getElementById('statusModal').classList.add('hidden')"
                                class="px-4 py-2 rounded bg-gray-200 hover:bg-gray-300 text-gray-800"
                            >
                                Batal
                            </button>
                            <button 
                                type="submit" 
                                class="px-4 py-2 rounded bg-yellow-500 hover:bg-yellow-600 text-white"
                            >
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>


            <a href="{{ route('penyedia.proyek.progress.index', $proyek->id ) }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
                Update Progress
            </a>
        </div>
    </div>
    
</x-penyedia-layout>