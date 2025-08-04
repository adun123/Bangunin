<x-penyedia-layout>
    <div class="max-w-4xl mx-auto mt-10 bg-white p-8 rounded-xl shadow">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Tambah Data Perusahaan</h2>

        @if (session('error'))
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

       <form action="{{ route('penyedia.perusahaan.store') }}" method="POST" enctype="multipart/form-data">

            @csrf

            <div class="mb-4">
                <label for="nama_pt" class="block text-gray-700">Nama Perusahaan</label>
                <input type="text" name="nama_pt" id="nama_pt" class="w-full border rounded-lg px-4 py-2 mt-1" required>
            </div>

            <div class="mb-4">
                <label for="bidang_jasa" class="block text-gray-700">Bidang Jasa</label>
                <input type="text" name="bidang_jasa" id="bidang_jasa" class="w-full border rounded-lg px-4 py-2 mt-1" required>
            </div>

            <div class="mb-4">
                <label for="lokasi" class="block text-gray-700">Lokasi</label>
                <input type="text" name="lokasi" id="lokasi" class="w-full border rounded-lg px-4 py-2 mt-1" required>
            </div>

            <div class="mb-4">
                <label for="tahun_berdiri" class="block text-gray-700">Tahun Berdiri</label>
                <input type="number" name="tahun_berdiri" id="tahun_berdiri" class="w-full border rounded-lg px-4 py-2 mt-1" min="1900" max="{{ date('Y') }}" required>
            </div>

            <div class="mb-4">
                <label for="deskripsi" class="block text-gray-700">Deskripsi Perusahaan</label>
                <textarea name="deskripsi" id="deskripsi" class="w-full border rounded-lg px-4 py-2 mt-1" rows="4" required></textarea>
            </div>
            
            <div class="mb-4">
                <label for="photo_perusahaan" class="block text-sm font-medium text-gray-700">Foto Perusahaan</label>
                <input type="file" name="photo_perusahaan" id="photo_perusahaan" class="mt-1 block w-full border border-gray-300 rounded-md">
            </div>

            <div class="mb-4">
                <label for="mengapa_memilih_kami" class="block text-gray-700">Mengapa Memilih Kami?</label>
                <textarea name="mengapa_memilih_kami" id="mengapa_memilih_kami" class="w-full border rounded-lg px-4 py-2 mt-1" rows="3"></textarea>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-[#1B263B] text-white px-6 py-2 rounded-lg hover:bg-blue-800 transition">
                    Simpan Perusahaan
                </button>
            </div>
        </form>
    </div>
</x-penyedia-layout>
