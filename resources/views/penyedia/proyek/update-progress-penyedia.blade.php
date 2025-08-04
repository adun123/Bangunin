<x-penyedia-layout>
<section class="bg-white py-12 px-4">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-2xl font-bold mb-8 border-l-4 border-blue-600 pl-4">
            Update Progress Proyek: {{ $proyek->judul_proyek }}
        </h2>

        <form action="{{ route('penyedia.proyek.progress.store', $proyek->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                {{-- Kiri: Foto Progress --}}
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700">Upload Foto Progress</label>
                    <div class="border border-gray-300 rounded-lg p-4 flex items-center justify-center bg-gray-50 h-64">
                        <span class="text-gray-400">Belum ada foto terupload , Maksimal 5 mb</span>
                    </div>
                    <input type="file" name="photo_progress" class="mt-4 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4
                        file:rounded-full file:border-0
                        file:text-sm file:font-semibold
                        file:bg-blue-50 file:text-blue-700
                        hover:file:bg-blue-100"/>
                </div>

                {{-- Kanan: Form Progress --}}
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Catatan Progress</label>
                        <textarea name="catatan" rows="4" class="w-full mt-1 p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Persentase Progress (%)</label>
                        <input type="number" name="persentase_progress" max="100" min="0" class="w-full mt-1 p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"/>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Rencana Selanjutnya</label>
                        <input type="text" name="rencana_selanjutnya" class="w-full mt-1 p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"/>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tanggal Update</label>
                        <input type="date" name="update_tgl" class="w-full mt-1 p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"/>
                    </div>
                </div>
            </div>

            {{-- Button Update --}}
            <div class="mt-10 text-center">
                <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition duration-200">
                    Simpan Progress
                </button>
            </div>
        </form>
    </div>
</section>
</x-penyedia-layout>
