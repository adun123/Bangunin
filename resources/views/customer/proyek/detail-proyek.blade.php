<x-customer-layout>
        <div class="max-w-7xl mx-auto px-4 py-10 space-y-10">
        {{-- Bagian Atas: Foto + Info Proyek --}}
        <div class="flex flex-col md:flex-row gap-6">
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
                    <div class="bg-blue-600 h-full rounded-full text-right pr-2 text-xs text-white" 
                        style="width: {{ $progressPercent }}%;">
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
        @if ($proyek->status === 'selesai')
            <div class="mt-6">
                <button onclick="openReviewModal()" 
                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded-lg shadow">
                    Beri Ulasan & Rating
                </button>
            </div>
        @endif

        <!-- Modal -->
        <div id="reviewModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden">
            <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md">
                <h2 class="text-xl font-bold mb-4">Beri Ulasan</h2>
                <form action="{{ route('customer.proyek.giveReview', $proyek->id) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Rating (1-5)</label>
                        <select name="penilaian" class="w-full border rounded p-2" required>
                            <option value="">Pilih Rating</option>
                            @for($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}">{{ $i }} ★</option>
                            @endfor
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Ulasan</label>
                        <textarea name="ulasan" rows="4" class="w-full border rounded p-2" required></textarea>
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="closeReviewModal()" class="px-4 py-2 bg-gray-300 rounded">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Kirim</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
        function openReviewModal() {
            document.getElementById('reviewModal').classList.remove('hidden');
        }
        function closeReviewModal() {
            document.getElementById('reviewModal').classList.add('hidden');
        }
        </script>


       
    </div>
    
</x-customer-layout>